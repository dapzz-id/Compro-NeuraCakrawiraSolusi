<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Repositories\TransactionRepository;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionRepo;

    public function __construct(TransactionRepository $transactionRepo)
    {
        $this->transactionRepo = $transactionRepo;
    }

    public function index(Request $request)
    {
        if ($request->filled('trx_id')) {
            $trxId = (string) $request->query('trx_id');
            $referenceId = (string) $request->query('reference_id', '');

            $pendingTx = \App\Models\Transaction::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->where(function ($sub) use ($trxId, $referenceId) {
                    if ($referenceId !== '') {
                        $sub->where('order_id', $referenceId)
                            ->orWhere('snap_token', $trxId);
                    } else {
                        $sub->where('snap_token', $trxId);
                    }
                })
                ->first();

            if ($pendingTx) {
                $driver = app(\App\Services\Payment\PaymentGatewayManager::class)->driver('fluxpay');
                if ($driver instanceof \App\Services\Payment\Drivers\FluxpayGateway) {
                    $remote = $driver->getTransaction($trxId);
                    if (is_array($remote)) {
                        $driver->confirmPaidTransactionFromApi($pendingTx, $remote);
                    }
                }
            }
        }

        $q = $request->query('q');
        $query = \App\Models\Transaction::where('user_id', auth()->id())->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_id', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%");
            });
        }
        $myTransactions = $query->paginate(10)->withQueryString();
        return view('client.transactions.index', compact('myTransactions', 'q'));
    }
}
