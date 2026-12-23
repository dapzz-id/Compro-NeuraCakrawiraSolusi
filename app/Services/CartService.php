<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AkunServiceRepository;
use App\Repositories\CartRepository;

class CartService
{
    protected $cartRepo;
    protected $akunServiceRepo;

    public function __construct(CartRepository $cartRepo, AkunServiceRepository $akunServiceRepo)
    {
        $this->cartRepo = $cartRepo;
        $this->akunServiceRepo = $akunServiceRepo;
    }

    public function addToCart(User $user, int|string $serviceId, int|string $servicePlanId)
    {
        $existingService = $this->akunServiceRepo->findActiveService($user->id, $serviceId);

        if ($existingService) {
            $daysLeft = ceil(now()->floatDiffInDays($existingService->active_until));
            
            if ($daysLeft > 5) {
                throw new \Exception(__('You already have an active subscription for this service. You can only renew it 5 days before it expires (Currently :days days left).', ['days' => $daysLeft]));
            }
        }

        return $this->cartRepo->add([
            'user_id' => $user->id,
            'service_id' => $serviceId,
            'service_plan_id' => $servicePlanId,
        ]);
    }
}
