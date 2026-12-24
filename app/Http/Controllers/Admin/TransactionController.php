<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = Transaction::with(['user', 'customTransaction'])
                ->when($term, function ($query) use ($term) {
                    $query->where('order_id', 'like', "%{$term}%")
                          ->orWhere('customer_name', 'like', "%{$term}%")
                          ->orWhere('customer_email', 'like', "%{$term}%")
                          ->orWhereHas('user', function ($uq) use ($term) {
                              $uq->where('name', 'like', "%{$term}%")
                                 ->orWhere('email', 'like', "%{$term}%");
                          });
                })
                ->limit(8)
                ->get()
                ->map(fn($t) => [
                    'label' => $t->order_id,
                    'sub'   => $t->payerName() . ' • Rp ' . number_format($t->total, 0, ',', '.'),
                    'value' => $t->order_id,
                ]);
            return response()->json($results);
        }

        $query = Transaction::with(['user', 'customTransaction'])->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_id', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_email', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%")
                           ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }
        $transactions = $query->paginate(10)->withQueryString();

        return view('admin.transactions.index', compact('transactions', 'q'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'customTransaction', 'items.service']);
        return view('admin.transactions.show', compact('transaction'));
    }
}
