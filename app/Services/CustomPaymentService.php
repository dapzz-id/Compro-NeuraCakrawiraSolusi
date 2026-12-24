<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\CustomTransaction;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomPaymentService
{
    public function __construct(
        protected TransactionRepository $transactionRepo,
        protected PaymentGatewayInterface $paymentGateway,
        protected LedgerService $ledgerService
    ) {
    }

    /**
     * Initiate a payment session for a CustomTransaction (guest or authenticated user).
     *
     * @throws \RuntimeException
     */
    public function initiatePayment(CustomTransaction $customTx, array $data, ?User $user = null): array
    {
        if (!$customTx->isPayable()) {
            throw new \RuntimeException($this->unavailableReason($customTx));
        }

        if ($customTx->requires_login && !$user) {
            throw new \RuntimeException(__('Silakan login terlebih dahulu untuk melakukan pembayaran.'));
        }

        if ($customTx->assigned_user_id && (!$user || ($user->id !== $customTx->assigned_user_id && $user->role !== 'superadmin'))) {
            throw new \RuntimeException(__('Tagihan ini hanya diperuntukkan bagi akun klien yang ditunjuk.'));
        }

        $subtotal = (float) $customTx->amount;
        $ppn = $customTx->ppnAmount();
        $total = $customTx->totalAmount();

        $useCredit = $user && $customTx->allow_credit_balance && !empty($data['use_credit']);
        $creditUsed = ($useCredit && (float) $user->credit_balance > 0)
            ? min((float) $user->credit_balance, $total)
            : 0.0;

        $finalAmount = max(0.0, round($total - $creditUsed, 2));
        $orderId = 'CST-' . time() . '-' . Str::upper(Str::random(6));
        $publicToken = Str::random(48);

        $customerName = $user ? $user->name : trim((string) ($data['customer_name'] ?? 'Customer'));
        $customerEmail = $user ? $user->email : trim((string) ($data['customer_email'] ?? ''));
        $customerPhone = $data['customer_phone'] ?? ($user?->phone ?? null);
        $customerNotes = $customTx->collect_customer_notes ? ($data['customer_notes'] ?? null) : null;

        $itemDetails = $this->buildItemDetails($customTx, $ppn, $creditUsed);

        $snapToken = null;
        $paymentUrl = null;

        // 1. External Network I/O performed strictly outside DB transaction
        if ($finalAmount > 0) {
            $tempTransaction = new Transaction([
                'order_id' => $orderId,
                'user_id' => $user?->id,
                'type' => 'custom',
                'final_amount' => $finalAmount,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
            ]);
            if ($user) {
                $tempTransaction->setRelation('user', $user);
            }

            $paymentResponse = $this->paymentGateway->createTransaction($tempTransaction, [
                'item_details' => $itemDetails,
                'description' => $customTx->title . ' (' . $orderId . ')',
                'phone' => $customerPhone,
                'return_url' => route('custom-payment.checkout', $publicToken),
                'cancel_url' => route('custom-payment.show', $customTx->code),
            ]);

            $snapToken = $paymentResponse->token;
            $paymentUrl = $paymentResponse->paymentUrl;
        }

        // 2. Atomic DB transaction under global lock hierarchy: User -> Ledger -> Transaction -> TransactionItem
        return DB::transaction(function () use (
            $user,
            $customTx,
            $orderId,
            $publicToken,
            $subtotal,
            $ppn,
            $total,
            $creditUsed,
            $finalAmount,
            $snapToken,
            $paymentUrl,
            $customerName,
            $customerEmail,
            $customerPhone,
            $customerNotes
        ) {
            $lockedUser = null;
            if ($user) {
                $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
                if ($creditUsed > 0 && (float) $lockedUser->credit_balance < $creditUsed) {
                    throw new \RuntimeException(__('Saldo kredit tidak mencukupi.'));
                }
            }

            $lockedCustomTx = CustomTransaction::where('id', $customTx->id)->lockForUpdate()->firstOrFail();
            if (!$lockedCustomTx->isPayable()) {
                throw new \RuntimeException($this->unavailableReason($lockedCustomTx));
            }

            $isPaidImmediately = $finalAmount <= 0;

            $transaction = $this->transactionRepo->create([
                'order_id' => $orderId,
                'user_id' => $lockedUser?->id,
                'type' => 'custom',
                'custom_transaction_id' => $lockedCustomTx->id,
                'public_access_token' => $publicToken,
                'payment_url' => $paymentUrl,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'customer_notes' => $customerNotes,
                'subtotal' => $subtotal,
                'ppn' => $ppn,
                'total' => $total,
                'credit_used' => $creditUsed,
                'final_amount' => $finalAmount,
                'status' => $isPaidImmediately ? 'paid' : 'pending',
                'payment_type' => $isPaidImmediately ? 'credit_balance' : null,
                'snap_token' => $snapToken,
            ]);

            $this->createTransactionItems($transaction, $lockedCustomTx);

            if ($isPaidImmediately && $lockedUser) {
                if ($creditUsed > 0) {
                    $this->ledgerService->record(
                        $lockedUser,
                        'credit',
                        -$creditUsed,
                        'Pembayaran Transaksi ' . $transaction->order_id
                    );
                }

                $paidCount = Transaction::where('custom_transaction_id', $lockedCustomTx->id)
                    ->where('status', 'paid')
                    ->count();
                $lockedCustomTx->update(['uses_count' => $paidCount]);

                ProcessSuccessfulPaymentJob::dispatch($transaction->id);
            }

            return [
                'transaction' => $transaction,
                'snapToken' => $snapToken,
                'paymentUrl' => $paymentUrl,
                'paidWithCredit' => $isPaidImmediately,
            ];
        }, attempts: 5);
    }

    protected function buildItemDetails(CustomTransaction $customTx, float $ppn, float $creditUsed): array
    {
        $itemDetails = [];
        $lineItems = is_array($customTx->line_items) ? $customTx->line_items : [];

        if (!empty($lineItems)) {
            foreach ($lineItems as $idx => $item) {
                $itemDetails[] = [
                    'id' => 'CUSTOM-' . ($idx + 1),
                    'price' => (int) round((float) ($item['price'] ?? 0)),
                    'quantity' => (int) ($item['qty'] ?? 1),
                    'name' => mb_substr((string) ($item['name'] ?? $customTx->title), 0, 50),
                ];
            }
        } else {
            $itemDetails[] = [
                'id' => 'CUSTOM-1',
                'price' => (int) round((float) $customTx->amount),
                'quantity' => 1,
                'name' => mb_substr($customTx->title, 0, 50),
            ];
        }

        if ($ppn > 0) {
            $itemDetails[] = [
                'id' => 'PPN11',
                'price' => (int) round($ppn),
                'quantity' => 1,
                'name' => 'PPN 11%',
            ];
        }

        if ($creditUsed > 0) {
            $itemDetails[] = [
                'id' => 'CREDIT_USAGE',
                'price' => -(int) round($creditUsed),
                'quantity' => 1,
                'name' => 'Credit Balance Usage',
            ];
        }

        return $itemDetails;
    }

    protected function createTransactionItems(Transaction $transaction, CustomTransaction $customTx): void
    {
        $lineItems = is_array($customTx->line_items) ? $customTx->line_items : [];

        if (!empty($lineItems)) {
            foreach ($lineItems as $item) {
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $unitPrice = (float) ($item['price'] ?? 0);
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => null,
                    'service_plan_id' => null,
                    'custom_name' => (string) ($item['name'] ?? $customTx->title),
                    'custom_description' => $customTx->categoryLabel(),
                    'quantity' => $qty,
                    'price' => round($unitPrice * $qty, 2),
                ]);
            }
            return;
        }

        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'service_id' => null,
            'service_plan_id' => null,
            'custom_name' => $customTx->title,
            'custom_description' => $customTx->description ? Str::limit($customTx->description, 150) : $customTx->categoryLabel(),
            'quantity' => 1,
            'price' => (float) $customTx->amount,
        ]);
    }

    protected function unavailableReason(CustomTransaction $customTx): string
    {
        if (!$customTx->is_active) {
            return __('Tautan pembayaran ini sedang dinonaktifkan.');
        }

        if ($customTx->isExpired()) {
            return __('Tautan pembayaran ini sudah melewati batas waktu (kedaluwarsa).');
        }

        if ($customTx->isQuotaReached()) {
            return __('Tagihan ini sudah dibayar atau kuota penggunaannya telah terpenuhi.');
        }

        return __('Tautan pembayaran tidak tersedia.');
    }
}
