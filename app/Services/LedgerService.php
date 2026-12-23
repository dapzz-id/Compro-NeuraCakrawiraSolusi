<?php

namespace App\Services;

use App\Models\Ledger;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LedgerService
{
    public function record($user, $type, $amount, $description)
    {
        return DB::transaction(function () use ($user, $type, $amount, $description) {
            // Pessimistic lock on the user record to serialize balance progression
            $userId = is_object($user) ? $user->id : $user;
            $lockedUser = User::where('id', $userId)->lockForUpdate()->firstOrFail();

            $lastLedger = Ledger::where('user_id', $lockedUser->id)
                ->where('type', $type)
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->lockForUpdate()
                ->first();

            $balanceBefore = 0;
            $previousHash = null;

            if ($lastLedger) {
                $balanceBefore = (float) $lastLedger->balance_after;
                $previousHash = $lastLedger->hash;
            } else {
                // If no ledger, get from user model (initial)
                $balanceBefore = (float) (($type === 'credit') ? $lockedUser->credit_balance : $lockedUser->commission_balance);
            }

            $balanceAfter = $balanceBefore + (float) $amount;

            // Blockchain Logic: Hash current transaction with previous hash + system secret
            $secret = env('LEDGER_SECRET', 'fallback_secret');
            $dataToHash = $lockedUser->id . $type . $amount . $balanceBefore . $balanceAfter . $description . $previousHash . $secret;
            $hash = hash('sha256', $dataToHash);

            $ledger = Ledger::create([
                'user_id' => $lockedUser->id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
                'previous_hash' => $previousHash,
                'hash' => $hash
            ]);

            // Sync user balance (Cached for performance, verified against Ledger)
            if ($type === 'credit') {
                $lockedUser->credit_balance = $balanceAfter;
            } else {
                $lockedUser->commission_balance = $balanceAfter;
            }
            $lockedUser->save();

            return $ledger;
        }, attempts: 5);
    }

    public function verifyChain($user, $type)
    {
        $userId = is_object($user) ? $user->id : $user;
        $ledgers = Ledger::where('user_id', $userId)
            ->where('type', $type)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $currentPreviousHash = null;
        $secret = env('LEDGER_SECRET', 'fallback_secret');

        foreach ($ledgers as $ledger) {
            // Re-calculate hash to verify tampering
            $dataToHash = $ledger->user_id . $ledger->type . $ledger->amount . $ledger->balance_before . $ledger->balance_after . $ledger->description . $ledger->previous_hash . $secret;
            $calculatedHash = hash('sha256', $dataToHash);

            if ($ledger->hash !== $calculatedHash || $ledger->previous_hash !== $currentPreviousHash) {
                return false; // Chain broken or data tampered!
            }
            $currentPreviousHash = $ledger->hash;
        }

        return true;
    }
}
