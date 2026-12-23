<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\AkunService;
use App\Models\Ticket;
use App\Models\JobApplication;
use App\Models\Service;
use App\Support\DatabaseHelper;
use Illuminate\Support\Facades\DB;

class SuperadminController extends Controller
{
    public function index()
    {
        // Stats
        $totalClients   = User::where('role', 'client')->count();
        $totalRevenue   = Transaction::where('status', 'paid')->sum('total');
        $activeServices = AkunService::where('status', 'active')->count();
        $openTickets    = Ticket::where('status', 'open')->count();
        $pendingApps    = JobApplication::where('status', 'pending')->count();
        $totalServices  = Service::count();

        $monthExpr = DatabaseHelper::formatYearMonth('created_at');

        // Revenue last 12 months (for chart)
        $revenueChart = Transaction::select(
                DB::raw("{$monthExpr} as month"),
                DB::raw("SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END) as revenue"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // User growth last 12 months
        $userGrowth = User::select(
                DB::raw("{$monthExpr} as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->where('role', 'client')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        // Build full 12-month labels
        $months = [];
        $revenueData = [];
        $userData = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $months[] = now()->subMonths($i)->format('M Y');
            $revenueData[] = $revenueChart[$key]->revenue ?? 0;
            $userData[] = $userGrowth[$key]->count ?? 0;
        }

        // Transaction status breakdown
        $txByStatus = Transaction::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')->get()->pluck('count', 'status');

        // Recent transactions
        $recentTx = Transaction::with('user')->latest()->limit(7)->get();

        // Recent tickets
        $recentTickets = Ticket::with('user')->latest()->limit(5)->get();

        // Top services
        $topServices = DB::table('transaction_items')
            ->join('services', 'transaction_items.service_id', '=', 'services.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'paid')
            ->select('services.name', DB::raw('COUNT(*) as sales'), DB::raw('SUM(transaction_items.price) as revenue'))
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalClients', 'totalRevenue', 'activeServices', 'openTickets',
            'pendingApps', 'totalServices',
            'months', 'revenueData', 'userData',
            'txByStatus', 'recentTx', 'recentTickets', 'topServices'
        ));
    }
}
