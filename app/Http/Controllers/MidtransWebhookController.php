<?php

namespace App\Http\Controllers;

use App\Repositories\TransactionRepository;
use App\Services\PaymentService;
use App\Services\ProvisioningService;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    protected $transactionRepo;
    protected $paymentService;
    protected $provisioningService;
    protected $ledgerService;

    public function __construct(
        TransactionRepository $transactionRepo,
        PaymentService $paymentService,
        ProvisioningService $provisioningService,
        LedgerService $ledgerService
    ) {
        $this->transactionRepo = $transactionRepo;
        $this->paymentService = $paymentService;
        $this->provisioningService = $provisioningService;
        $this->ledgerService = $ledgerService;
    }

    public function handle(Request $request)
    {
        $notif = $this->paymentService->getNotification();

        if (!$notif) {
            return response()->json(['message' => 'Invalid Notification'], 400);
        }

        $transactionStatus = $notif->transaction_status;
        $orderId = $notif->order_id;
        $paymentType = $notif->payment_type;
        $fraudStatus = $notif->fraud_status;

        $transaction = $this->transactionRepo->findByOrderId($orderId);

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($transactionStatus == 'capture') {
            if ($paymentType == 'credit_card') {
                if ($fraudStatus == 'challenge') {
                    $this->transactionRepo->update($transaction, ['status' => 'challenge']);
                } else {
                    $this->markAsPaid($transaction, $paymentType);
                }
            }
        } elseif ($transactionStatus == 'settlement') {
            $this->markAsPaid($transaction, $paymentType);
        } elseif ($transactionStatus == 'pending') {
            $this->transactionRepo->update($transaction, ['status' => 'pending']);
        } elseif ($transactionStatus == 'deny') {
            $this->transactionRepo->update($transaction, ['status' => 'denied']);
        } elseif ($transactionStatus == 'expire') {
            $this->transactionRepo->update($transaction, ['status' => 'expired']);
        } elseif ($transactionStatus == 'cancel') {
            $this->transactionRepo->update($transaction, ['status' => 'cancelled']);
        }

        return response()->json(['message' => 'Webhook handled successfully']);
    }

    private function markAsPaid($transaction, $paymentType)
    {
        if ($transaction->status !== 'paid') {
            // Deduct credit used
            if ($transaction->credit_used > 0) {
                $this->ledgerService->record($transaction->user, 'credit', -$transaction->credit_used, 'Pembayaran Transaksi ' . $transaction->order_id);
            }

            $this->transactionRepo->update($transaction, [
                'status' => 'paid',
                'payment_type' => $paymentType
            ]);

            // Record promo code usage if applied
            if ($transaction->promo_code_id) {
                $promoCode = \App\Models\PromoCode::find($transaction->promo_code_id);
                if ($promoCode) {
                    $promoCode->increment('uses');
                    
                    \DB::table('user_promo_codes')->insert([
                        'user_id' => $transaction->user_id,
                        'promo_code_id' => $promoCode->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            if ($transaction->type === 'topup') {
                $this->ledgerService->record($transaction->user, 'credit', $transaction->total, 'Top-up Saldo via Midtrans (' . $transaction->order_id . ')');
            } elseif ($transaction->type === 'extension') {
                $this->extendService($transaction);
            } elseif ($transaction->type === 'custom') {
                if ($transaction->custom_transaction_id) {
                    $customTx = \App\Models\CustomTransaction::find($transaction->custom_transaction_id);
                    if ($customTx) {
                        $paidCount = \App\Models\Transaction::where('custom_transaction_id', $customTx->id)
                            ->where('status', 'paid')
                            ->count();
                        $customTx->update(['uses_count' => $paidCount]);
                    }
                }
            } else {
                $this->provisioningService->provision($transaction);
                // Commission for new service purchases is handled inside provision
                // via akun_services.affiliate_id, triggered at payment settlement
                $this->handleAffiliateCommissionForTransaction($transaction);
            }
        }
    }

    private function extendService($transaction)
    {
        $akunService = \App\Models\AkunService::find($transaction->akun_service_id);
        if ($akunService) {
            // Get duration from the plan in the transaction item
            $item = $transaction->items->first();
            $duration = $item->servicePlan->duration_months ?? 1;

            $currentExpiry = \Carbon\Carbon::parse($akunService->active_until);
            $newExpiry = $currentExpiry->addMonths((int) $duration);

            $akunService->update([
                'active_until' => $newExpiry,
                'status' => 'active',
            ]);

            // Grant affiliate commission on renewal/extension (same service, same affiliate)
            $this->handleAffiliateCommissionForService($akunService, $transaction);

            // Create notification
            \App\Models\Notification::create([
                'id'      => \Illuminate\Support\Str::uuid(),
                'user_id' => $transaction->user_id,
                'title'   => __('Service Extended'),
                'message' => __('Your service has been extended until :date.', ['date' => $newExpiry->format('d M Y')]),
                'type'    => 'success',
                'read'    => false,
            ]);
        }
    }

    /**
     * Grant affiliate commission for a newly purchased service transaction.
     * Reads affiliate_id from the provisioned AkunService records.
     */
    private function handleAffiliateCommissionForTransaction($transaction)
    {
        $transaction->load('items');
        foreach ($transaction->items as $item) {
            // Find the AkunService just provisioned for this transaction item
            $akunService = \App\Models\AkunService::where('transaction_id', $transaction->id)
                ->where('service_id', $item->service_id)
                ->first();

            if ($akunService) {
                $this->handleAffiliateCommissionForService($akunService, $transaction);
            }
        }
    }

    /**
     * Grant affiliate commission for a specific AkunService.
     * Works for both new purchases and renewals/extensions.
     */
    private function handleAffiliateCommissionForService(\App\Models\AkunService $akunService, $transaction)
    {
        if (!$akunService->affiliate_id) {
            return;
        }

        $affiliate = \App\Models\User::find($akunService->affiliate_id);
        if (!$affiliate) {
            return;
        }

        $commission = $transaction->total * 0.10;
        $this->ledgerService->record(
            $affiliate,
            'commission',
            $commission,
            'Komisi Affiliate dari Transaksi ' . $transaction->order_id . ' (Oleh ' . $transaction->user->name . ')'
        );
    }
}
