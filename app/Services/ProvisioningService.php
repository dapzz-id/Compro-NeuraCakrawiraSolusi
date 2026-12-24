<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\AkunService;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

use App\Models\UserSubscription;
use Carbon\Carbon;

class ProvisioningService
{
    public function provision(Transaction $transaction)
    {
        // Resolve affiliate from cookie at the time of purchase
        $affiliateId = null;
        $affiliateCode = Cookie::get('affiliate_code');
        if ($affiliateCode) {
            $affiliate = User::where('referral_code', $affiliateCode)->first();
            // Affiliate cannot be the buyer themselves
            if ($affiliate && $affiliate->id !== $transaction->user_id) {
                $affiliateId = $affiliate->id;
            }
        }

        $transaction->loadMissing('items.servicePlan', 'items.service');

        foreach ($transaction->items as $item) {
            if (!$item->service_id || !$item->service) {
                continue;
            }
            $randomPassword = Str::random(8);
            $durationMonths = (int) ($item->servicePlan->duration_months ?? 1);
            $serviceSlug = Str::slug($item->service->name);

            // 1. Provision legacy AkunService credential record
            AkunService::create([
                'user_id'         => $transaction->user_id,
                'transaction_id'  => $transaction->id,
                'service_id'      => $item->service_id,
                'service_plan_id' => $item->service_plan_id,
                'username'        => 'admin_' . Str::random(5),
                'password'        => $randomPassword,
                'active_until'    => now()->addMonths($durationMonths),
                'status'          => 'active',
                'affiliate_id'    => $affiliateId,
            ]);

            // 2. Provision or extend UserSubscription for multi-tenant SaaS licensing authority
            $existingSubscription = UserSubscription::where('user_id', $transaction->user_id)
                ->where('service_slug', $serviceSlug)
                ->where('status', 'active')
                ->first();

            if ($existingSubscription) {
                $baseDate = ($existingSubscription->expires_at && $existingSubscription->expires_at->isFuture())
                    ? $existingSubscription->expires_at
                    : now();
                $newExpiry = $baseDate->copy()->addMonths($durationMonths);

                $existingSubscription->update([
                    'service_plan_id' => $item->service_plan_id,
                    'expires_at'      => $newExpiry,
                    'status'          => 'active',
                    'transaction_id'  => $transaction->id,
                ]);
            } else {
                UserSubscription::create([
                    'user_id'         => $transaction->user_id,
                    'service_plan_id' => $item->service_plan_id,
                    'service_slug'    => $serviceSlug,
                    'starts_at'       => now(),
                    'expires_at'      => now()->addMonths($durationMonths),
                    'status'          => 'active',
                    'transaction_id'  => $transaction->id,
                ]);
            }
        }
    }
}
