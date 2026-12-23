<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository
{
    public function findByOrderId(string $orderId): ?Transaction
    {
        return Transaction::with(['items.servicePlan', 'items.service', 'user', 'promoCode'])
            ->where('order_id', $orderId)
            ->first();
    }

    /**
     * Find transaction by order ID with pessimistic row lock (SELECT ... FOR UPDATE).
     */
    public function findByOrderIdWithLock(string $orderId): ?Transaction
    {
        return Transaction::with(['items.servicePlan', 'items.service', 'user', 'promoCode'])
            ->where('order_id', $orderId)
            ->lockForUpdate()
            ->first();
    }

    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function update(Transaction $transaction, array $data): bool
    {
        return $transaction->update($data);
    }

    public function getUserTransactions(int|string $userId)
    {
        return Transaction::with(['items.servicePlan', 'items.service'])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function getLatestUserTransaction(int|string $userId): ?Transaction
    {
        return Transaction::with(['items.servicePlan', 'items.service'])
            ->where('user_id', $userId)
            ->latest()
            ->first();
    }

    public function getRecentTransactions(int|string $userId, int $limit)
    {
        return Transaction::with(['items.servicePlan', 'items.service'])
            ->where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function expireStaleTransactions(int $hours = 24): int
    {
        return Transaction::where('status', 'pending')
            ->where('created_at', '<', now()->subHours($hours))
            ->update(['status' => 'expired']);
    }
}
