<?php

namespace App\Repositories;

use App\Models\User;

class ReferralRepository
{
    public function getUserReferrals(int|string $userId)
    {
        $user = User::findOrFail($userId);
        return $user->referrals()->with('referred')->latest()->get();
    }
}
