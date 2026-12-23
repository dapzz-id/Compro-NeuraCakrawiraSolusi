<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AkunService;
use App\Models\Ledger;
use App\Services\AffiliateService;
use App\Repositories\ReferralRepository;
use App\Http\Requests\Client\WithdrawCommissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffiliateController extends Controller
{
    protected $affiliateService;
    protected $referralRepo;

    public function __construct(AffiliateService $affiliateService, ReferralRepository $referralRepo)
    {
        $this->affiliateService = $affiliateService;
        $this->referralRepo = $referralRepo;
    }

    public function index()
    {
        $user = auth()->user();

        // Paginated commission ledger history
        $ledgers = Ledger::where('user_id', $user->id)
            ->where('type', 'commission')
            ->latest()
            ->paginate(10, ['*'], 'ledger_page')
            ->withQueryString();

        // All AkunServices where this user is the affiliate (with buyer & service info)
        $referralServices = AkunService::where('affiliate_id', $user->id)
            ->with(['user', 'service', 'servicePlan', 'transactions' => fn($q) => $q->latest()])
            ->latest()
            ->paginate(10, ['*'], 'service_page')
            ->withQueryString();

        // Original referral registrations count
        $referrals = $this->referralRepo->getUserReferrals($user->id);

        return view('client.affiliate.index', compact('user', 'referrals', 'ledgers', 'referralServices'));
    }

    public function convert(Request $request)
    {
        try {
            $this->affiliateService->convertCommission(auth()->user());
            return back()->with('success', __('Commission successfully converted to account balance.'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function withdraw(WithdrawCommissionRequest $request)
    {
        try {
            $this->affiliateService->withdrawCommission(auth()->user(), $request->validated());
            return back()->with('success', __('Withdrawal request is being processed.'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
