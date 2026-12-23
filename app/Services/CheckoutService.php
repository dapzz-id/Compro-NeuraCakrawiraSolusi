<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\PromoCode;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Repositories\CartRepository;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    protected CartRepository $cartRepo;
    protected TransactionRepository $transactionRepo;
    protected PaymentGatewayInterface $paymentGateway;
    protected LedgerService $ledgerService;

    public function __construct(
        CartRepository $cartRepo, 
        TransactionRepository $transactionRepo,
        PaymentGatewayInterface $paymentGateway,
        LedgerService $ledgerService
    ) {
        $this->cartRepo = $cartRepo;
        $this->transactionRepo = $transactionRepo;
        $this->paymentGateway = $paymentGateway;
        $this->ledgerService = $ledgerService;
    }

    public function process($user): array
    {
        $cartItems = $this->cartRepo->getByUserId($user->id);

        if ($cartItems->isEmpty()) {
            throw new \Exception('Cart is empty!');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->servicePlan->price_in_idr;
        });

        $promoCodeId = session('applied_promo_code_id');
        $discount = 0;
        $promoCode = null;

        if ($promoCodeId) {
            $promoCode = PromoCode::find($promoCodeId);
            if ($promoCode && $promoCode->isValid($cartItems)) {
                $discountableAmount = $subtotal;
                if ($promoCode->service_id) {
                    $discountableAmount = $cartItems->filter(function ($item) use ($promoCode) {
                        return $item->servicePlan->service_id == $promoCode->service_id;
                    })->sum(function ($item) {
                        return $item->servicePlan->price_in_idr;
                    });
                }

                if ($promoCode->discount_amount) {
                    $discount = min($promoCode->discount_amount, $discountableAmount);
                } elseif ($promoCode->discount_percent) {
                    $discount = $discountableAmount * ($promoCode->discount_percent / 100);
                }
            }
        }

        $taxableAmount = max(0, $subtotal - $discount);
        $ppn = $taxableAmount * 0.11;
        $total = $taxableAmount + $ppn;

        // Apply Credit Balance automatically if available
        $creditUsed = 0;
        if ($user->credit_balance > 0) {
            $creditUsed = min($user->credit_balance, $total);
        }
        
        $finalAmount = max(0, $total - $creditUsed);
        $orderId = 'NCS-' . time() . '-' . Str::random(8);

        $itemDetails = [];
        foreach ($cartItems as $cart) {
            $itemDetails[] = [
                'id' => (string) $cart->service_id,
                'price' => (int) $cart->servicePlan->price_in_idr,
                'quantity' => 1,
                'name' => $cart->service->name . ' - ' . $cart->servicePlan->name,
            ];
        }

        if ($discount > 0 && $promoCode) {
            $itemDetails[] = [
                'id' => 'PROMO_DISCOUNT',
                'price' => -(int) $discount,
                'quantity' => 1,
                'name' => 'Promo Discount (' . $promoCode->code . ')',
            ];
        }

        if ($ppn > 0) {
            $itemDetails[] = [
                'id' => 'PPN11',
                'price' => (int) $ppn,
                'quantity' => 1,
                'name' => 'PPN 11%',
            ];
        }

        if ($creditUsed > 0) {
            $itemDetails[] = [
                'id' => 'CREDIT_USAGE',
                'price' => -(int) $creditUsed,
                'quantity' => 1,
                'name' => 'Credit Balance Usage',
            ];
        }

        $snapToken = null;
        $paymentUrl = null;

        // 1. External Network I/O is performed STRICTLY OUTSIDE database transaction
        if ($finalAmount > 0) {
            $tempTransaction = new Transaction([
                'order_id' => $orderId,
                'user_id' => $user->id,
                'type' => 'purchase',
                'final_amount' => $finalAmount,
            ]);
            $tempTransaction->setRelation('user', $user);

            $paymentResponse = $this->paymentGateway->createTransaction($tempTransaction, [
                'item_details' => $itemDetails,
            ]);

            $snapToken = $paymentResponse->token;
            $paymentUrl = $paymentResponse->paymentUrl;
        }

        // 2. High-speed atomic database transaction under global lock hierarchy with deadlock auto-retry
        return DB::transaction(function () use ($user, $orderId, $subtotal, $ppn, $total, $creditUsed, $finalAmount, $promoCode, $cartItems, $snapToken, $paymentUrl) {
            // Global lock order: User -> Ledger -> Transaction -> TransactionItem
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            $transaction = $this->transactionRepo->create([
                'order_id' => $orderId,
                'user_id' => $lockedUser->id,
                'type' => 'purchase',
                'subtotal' => $subtotal,
                'ppn' => $ppn,
                'total' => $total,
                'credit_used' => $creditUsed,
                'final_amount' => $finalAmount,
                'status' => ($finalAmount <= 0) ? 'paid' : 'pending',
                'snap_token' => $snapToken,
                'promo_code_id' => $promoCode ? $promoCode->id : null,
            ]);

            foreach ($cartItems as $cart) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $cart->service_id,
                    'service_plan_id' => $cart->service_plan_id,
                    'price' => $cart->servicePlan->price_in_idr,
                ]);
            }

            if ($finalAmount <= 0) {
                // Deduct credit from user via Ledger (preserves lock hierarchy: lockedUser locked first)
                $this->ledgerService->record($lockedUser, 'credit', -$creditUsed, 'Pembayaran Layanan (Full Credit) - ' . $transaction->order_id);
                
                // Dispatch asynchronous post-payment processing (afterCommit guaranteed)
                ProcessSuccessfulPaymentJob::dispatch($transaction->id);
            }
            
            $this->cartRepo->clearByUserId($lockedUser->id);

            return [
                'snapToken' => $snapToken,
                'paymentUrl' => $paymentUrl,
                'transaction' => $transaction,
                'paidWithCredit' => $finalAmount <= 0
            ];
        }, attempts: 5);
    }
}
