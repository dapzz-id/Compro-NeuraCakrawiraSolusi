<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $user = auth()->user();
        $summary = $this->dashboardService->getSummary($user);

        return view('client.dashboard', [
            'user' => $user,
            'activeServicesCount' => $summary['activeServicesCount'],
            'latestTransaction' => $summary['latestTransaction'],
            'latestTicket' => $summary['latestTicket'],
            'recentTransactions' => $summary['recentTransactions']
        ]);
    }
}
