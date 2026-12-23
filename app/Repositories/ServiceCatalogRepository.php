<?php

namespace App\Repositories;

use App\Models\Service;

class ServiceCatalogRepository
{
    public function getAllWithPlans()
    {
        return Service::with('plans')->get();
    }

    public function loadServicePlans(Service $service)
    {
        $service->load('plans');
        return $service;
    }
}
