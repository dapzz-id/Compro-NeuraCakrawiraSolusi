<?php

namespace App\Jobs;

use App\Models\AkunService;
use App\Models\CustomTransaction;
use App\Models\Notification;
use App\Models\PromoCode;
use App\Models\Transaction;
use App\Models\User;
use App\Services\LedgerService;
use App\Services\ProvisioningService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessSuccessfulPaymentJob implements ShouldQueue, ShouldQueueAfterCommit
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 5;

    /**
     * The number of seconds to wait before retrying the job (exponential backoff).
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [10, 30, 60, 300];
    }

    public string $transactionId;

    public function __construct(string $transactionId)
    {
        $this->transactionId = $transactionId;
        $this->onQueue('payment-processing');
        $this->afterCommit();
    }

    public function handle(LedgerService $ledgerService, ProvisioningService $provisioningService): void
    {
        // 1. Atomic Distributed Lock (60s lease) to prevent concurrent duplicate worker execution
        $lockKey = "job_lock_payment_{$this->transactionId}";
        $lock = Cache::lock($lockKey, 60);

        if (!$lock->get()) {
            Log::info("ProcessSuccessfulPaymentJob: Job for transaction {$this->transactionId} is currently being processed by another worker.");
            return;
        }

        try {
            DB::transaction(function () use ($ledgerService, $provisioningService) {
                // Find initial transaction to get user_id
                $initialTransaction = Transaction::with(['items.servicePlan', 'items.service'])->find($this->transactionId);

                if (!$initialTransaction) {
                    Log::error("ProcessSuccessfulPaymentJob: Transaction {$this->transactionId} not found.");
                    return;
                }

                // Automated user provisioning for guest / newly registered buyers
                if (empty($initialTransaction->user_id) || !User::where('id', $initialTransaction->user_id)->exists()) {
                    $customerEmail = $initialTransaction->customer_email ?? ('buyer_' . $initialTransaction->order_id . '@auto.local');
                    $customerName = $initialTransaction->customer_name ?? ('Pelanggan ' . $initialTransaction->order_id);
                    $randomPassword = \Illuminate\Support\Str::random(12);

                    $newUser = User::firstOrCreate(
                        ['email' => $customerEmail],
                        [
                            'name'              => $customerName,
                            'phone'             => $initialTransaction->customer_phone,
                            'password'          => \Illuminate\Support\Facades\Hash::make($randomPassword),
                            'role'              => 'client',
                            'email_verified_at' => now(),
                            'is_active'         => true,
                        ]
                    );

                    $initialTransaction->update(['user_id' => $newUser->id]);
                    $initialTransaction->user_id = $newUser->id;
                }

                // Global Lock Hierarchy: User -> Ledger -> Transaction
                $lockedUser = User::where('id', $initialTransaction->user_id)->lockForUpdate()->first();
                $transaction = Transaction::where('id', $initialTransaction->id)->lockForUpdate()->first();
                $transaction->setRelation('user', $lockedUser);
                if (!$transaction || !$lockedUser) {
                    Log::error("ProcessSuccessfulPaymentJob: Transaction or User {$this->transactionId} not found.");
                    return;
                }

            // Verify transaction is marked as paid
            if ($transaction->status !== 'paid') {
                $transaction->update(['status' => 'paid']);
            }

            // Deduct credit used if any
            if ($transaction->credit_used > 0) {
                // Ensure credit deduction isn't duplicated
                $existingDeduction = DB::table('ledgers')
                    ->where('user_id', $transaction->user_id)
                    ->where('type', 'credit')
                    ->where('description', 'Pembayaran Transaksi ' . $transaction->order_id)
                    ->exists();

                if (!$existingDeduction) {
                    $ledgerService->record(
                        $transaction->user,
                        'credit',
                        -$transaction->credit_used,
                        'Pembayaran Transaksi ' . $transaction->order_id
                    );
                }
            }

            // Record promo code usage if applied
            if ($transaction->promo_code_id) {
                $alreadyUsed = DB::table('user_promo_codes')
                    ->where('user_id', $transaction->user_id)
                    ->where('promo_code_id', $transaction->promo_code_id)
                    ->exists();

                if (!$alreadyUsed) {
                    $promoCode = PromoCode::find($transaction->promo_code_id);
                    if ($promoCode) {
                        $promoCode->increment('uses');
                        DB::table('user_promo_codes')->insert([
                            'user_id' => $transaction->user_id,
                            'promo_code_id' => $promoCode->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // Handle based on transaction type
            if ($transaction->type === 'topup') {
                $alreadyCredited = DB::table('ledgers')
                    ->where('user_id', $transaction->user_id)
                    ->where('type', 'credit')
                    ->where('description', 'Top-up Saldo via Payment Gateway (' . $transaction->order_id . ')')
                    ->exists();

                if (!$alreadyCredited) {
                    $ledgerService->record(
                        $transaction->user,
                        'credit',
                        $transaction->total,
                        'Top-up Saldo via Payment Gateway (' . $transaction->order_id . ')'
                    );
                }
            } elseif ($transaction->type === 'extension') {
                $this->extendService($transaction, $ledgerService);
            } elseif ($transaction->type === 'custom') {
                $this->fulfillCustomTransaction($transaction);
            } else {
                // Provision services
                $provisioningService->provision($transaction);
                $this->handleAffiliateCommissionForTransaction($transaction, $ledgerService);
            }

            // Customer notification
                $actionUrl = ($transaction->type === 'custom' && $transaction->public_access_token)
                    ? route('custom-payment.checkout', $transaction->public_access_token)
                    : route('client.transactions.index');

                Notification::create([
                    'user_id'    => $transaction->user_id,
                    'title'      => __('Pembayaran Berhasil'),
                    'message'    => __('Pembayaran untuk pesanan :order berhasil diproses.', ['order' => $transaction->order_id]),
                    'type'       => 'success',
                    'action_url' => $actionUrl,
                    'read'       => false,
                ]);
            }, attempts: 5);
        } finally {
            optional($lock)->release();
        }
    }

    protected function fulfillCustomTransaction(Transaction $transaction): void
    {
        if (!$transaction->custom_transaction_id) {
            return;
        }

        $customTx = CustomTransaction::where('id', $transaction->custom_transaction_id)
            ->lockForUpdate()
            ->first();

        if (!$customTx) {
            return;
        }

        $paidCount = Transaction::where('custom_transaction_id', $customTx->id)
            ->where('status', 'paid')
            ->count();

        $customTx->update(['uses_count' => $paidCount]);

        $adminIds = $customTx->created_by
            ? [$customTx->created_by]
            : User::where('role', 'superadmin')->pluck('id')->all();

        $adminActionUrl = route('admin.transactions.show', $transaction->id);

        foreach ($adminIds as $adminId) {
            $alreadyNotified = Notification::where('user_id', $adminId)
                ->where('action_url', $adminActionUrl)
                ->exists();

            if (!$alreadyNotified) {
                Notification::create([
                    'user_id'    => $adminId,
                    'title'      => __('Pembayaran Custom Transaksi Diterima'),
                    'message'    => __('Tagihan ":title" (:order) sebesar Rp :amount telah dibayar.', [
                        'title'  => $customTx->title,
                        'order'  => $transaction->order_id,
                        'amount' => number_format((float) $transaction->total, 0, ',', '.'),
                    ]),
                    'type'       => 'success',
                    'action_url' => $adminActionUrl,
                    'read'       => false,
                ]);
            }
        }
    }

    protected function extendService(Transaction $transaction, LedgerService $ledgerService): void
    {
        $akunService = AkunService::find($transaction->akun_service_id);
        if ($akunService) {
            $item = $transaction->items->first();
            $duration = (int) ($item?->servicePlan?->duration_months ?? 1);

            $currentExpiry = Carbon::parse($akunService->active_until);
            $newExpiry = $currentExpiry->addMonths($duration);

            $akunService->update([
                'active_until' => $newExpiry,
                'status' => 'active',
            ]);

            // Extend UserSubscription entity
            $akunService->loadMissing('service');
            $serviceSlug = \Illuminate\Support\Str::slug($akunService->service->name);
            $subscription = \App\Models\UserSubscription::where('user_id', $transaction->user_id)
                ->where('service_slug', $serviceSlug)
                ->first();

            if ($subscription) {
                $baseDate = ($subscription->expires_at && $subscription->expires_at->isFuture())
                    ? $subscription->expires_at
                    : now();
                $subscription->update([
                    'expires_at'     => $baseDate->copy()->addMonths($duration),
                    'status'         => 'active',
                    'transaction_id' => $transaction->id,
                ]);
            } else {
                \App\Models\UserSubscription::create([
                    'user_id'         => $transaction->user_id,
                    'service_plan_id' => $item?->service_plan_id,
                    'service_slug'    => $serviceSlug,
                    'starts_at'       => now(),
                    'expires_at'      => now()->addMonths($duration),
                    'status'          => 'active',
                    'transaction_id'  => $transaction->id,
                ]);
            }

            $this->handleAffiliateCommissionForService($akunService, $transaction, $ledgerService);

            Notification::create([
                'user_id'    => $transaction->user_id,
                'title'      => __('Service Extended'),
                'message'    => __('Your service has been extended until :date.', ['date' => $newExpiry->format('d M Y')]),
                'type'       => 'success',
                'action_url' => route('client.services.index'),
                'read'       => false,
            ]);
        }
    }

    protected function handleAffiliateCommissionForTransaction(Transaction $transaction, LedgerService $ledgerService): void
    {
        $transaction->loadMissing('items');
        foreach ($transaction->items as $item) {
            $akunService = AkunService::where('transaction_id', $transaction->id)
                ->where('service_id', $item->service_id)
                ->first();

            if ($akunService) {
                $this->handleAffiliateCommissionForService($akunService, $transaction, $ledgerService);
            }
        }
    }

    protected function handleAffiliateCommissionForService(AkunService $akunService, Transaction $transaction, LedgerService $ledgerService): void
    {
        if (!$akunService->affiliate_id) {
            return;
        }

        $affiliate = User::find($akunService->affiliate_id);
        if (!$affiliate) {
            return;
        }

        // Prevent double commission credit
        $commissionDesc = 'Komisi Affiliate dari Transaksi ' . $transaction->order_id;
        $alreadyRecorded = DB::table('ledgers')
            ->where('user_id', $affiliate->id)
            ->where('type', 'commission')
            ->where('description', 'like', $commissionDesc . '%')
            ->exists();

        if (!$alreadyRecorded) {
            $commission = $transaction->total * 0.10;
            $ledgerService->record(
                $affiliate,
                'commission',
                $commission,
                $commissionDesc . ' (Oleh ' . ($transaction->user?->name ?? 'Pelanggan') . ')'
            );
        }
    }

    /**
     * Handle job permanent failure (Dead-Letter Queue audit logging).
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical("ProcessSuccessfulPaymentJob DEAD-LETTER-QUEUE: Transaction {$this->transactionId} failed permanently.", [
            'transaction_id' => $this->transactionId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
