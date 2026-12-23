<?php

namespace App\Repositories;

use App\Models\AkunService;

class AkunServiceRepository
{
    public function getActiveServicesCount(int|string $userId): int
    {
        return AkunService::where('user_id', $userId)->where('status', 'active')->count();
    }

    public function getUserServices(int|string $userId)
    {
        return AkunService::with(['service', 'servicePlan'])
            ->where('user_id', $userId)
            ->get();
    }

    public function findActiveService(int|string $userId, int|string $serviceId)
    {
        return AkunService::where('user_id', $userId)
            ->where('service_id', $serviceId)
            ->where('status', 'active')
            ->with('servicePlan')
            ->first();
    }
}
