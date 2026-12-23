<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\TopupService;
use App\Http\Requests\Client\TopupRequest;

class BalanceController extends Controller
{
    protected $topupService;

    public function __construct(TopupService $topupService)
    {
        $this->topupService = $topupService;
    }

    public function index()
    {
        $ledgers = \App\Models\Ledger::where('user_id', auth()->id())
            ->where('type', 'credit')
            ->latest()
            ->paginate(10, ['*'], 'ledger_page')
            ->withQueryString();

        return view('client.balance.index', compact('ledgers'));
    }

    public function store(TopupRequest $request)
    {
        try {
            $result = $this->topupService->createTopup(auth()->user(), $request->amount);
            return view('client.checkout', [
                'snapToken' => $result['snapToken'],
                'paymentUrl' => $result['paymentUrl'] ?? null,
                'gateway' => config('payment.default', 'duitku'),
                'transaction' => $result['transaction']
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
