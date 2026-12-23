<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Repositories\ServiceCatalogRepository;
use App\Repositories\AkunServiceRepository;

class ServiceController extends Controller
{
    protected $serviceCatalogRepo;
    protected $akunServiceRepo;

    public function __construct(ServiceCatalogRepository $serviceCatalogRepo, AkunServiceRepository $akunServiceRepo)
    {
        $this->serviceCatalogRepo = $serviceCatalogRepo;
        $this->akunServiceRepo = $akunServiceRepo;
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $q = $request->query('q');
        $query = \App\Models\AkunService::with(['service', 'servicePlan'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('username', 'like', "%{$q}%")
                    ->orWhereHas('service', fn($sq) => $sq->where('name', 'like', "%{$q}%"));
            });
        }
        $myAccounts = $query->paginate(10)->withQueryString();
        return view('client.services.index', compact('myAccounts', 'q'));
    }

    public function browse()
    {
        $services = $this->serviceCatalogRepo->getAllWithPlans();
        return view('client.services.browse', compact('services'));
    }

    public function show(Service $service)
    {
        $service = $this->serviceCatalogRepo->loadServicePlans($service);
        
        $activeAccount = $this->akunServiceRepo->findActiveService(auth()->id(), $service->id);

        return view('client.services.show', compact('service', 'activeAccount'));
    }
}
