<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomTransaction;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomTransactionController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $access = $request->query('access');
        $status = $request->query('status');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = CustomTransaction::with('assignedUser')
                ->when($term, function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%")
                        ->orWhereHas('assignedUser', function ($uq) use ($term) {
                            $uq->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%");
                        });
                })
                ->latest()
                ->limit(8)
                ->get()
                ->map(fn ($ct) => [
                    'label' => $ct->title,
                    'sub'   => $ct->code . ' • Rp ' . number_format($ct->totalAmount(), 0, ',', '.'),
                    'value' => $ct->code,
                ]);

            return response()->json($results);
        }

        $query = CustomTransaction::with(['creator', 'assignedUser'])
            ->latest();

        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('assignedUser', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        if ($access === 'public') {
            $query->where('requires_login', false);
        } elseif ($access === 'login') {
            $query->where('requires_login', true);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $customTransactions = $query->paginate(10)->withQueryString();

        $totalLinks = CustomTransaction::count();
        $activeLinks = CustomTransaction::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->whereNull('max_uses')->orWhereColumn('uses_count', '<', 'max_uses');
            })
            ->count();
        $paidCustomCount = Transaction::where('type', 'custom')->where('status', 'paid')->count();
        $paidCustomRevenue = (float) Transaction::where('type', 'custom')->where('status', 'paid')->sum('total');

        $clients = User::where('role', 'client')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.custom_transactions.index', compact(
            'customTransactions',
            'q',
            'access',
            'status',
            'totalLinks',
            'activeLinks',
            'paidCustomCount',
            'paidCustomRevenue',
            'clients'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);

        $code = !empty($validated['code'])
            ? $validated['code']
            : $this->generateUniqueCode();

        $customTx = CustomTransaction::create([
            'code' => $code,
            'created_by' => auth()->id(),
            'assigned_user_id' => $validated['assigned_user_id'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'line_items' => $validated['line_items'],
            'amount' => $validated['amount'],
            'include_ppn' => $validated['include_ppn'],
            'requires_login' => $validated['requires_login'],
            'allow_credit_balance' => $validated['allow_credit_balance'],
            'collect_customer_notes' => $validated['collect_customer_notes'],
            'max_uses' => $validated['max_uses'],
            'is_active' => $validated['is_active'],
            'expires_at' => $validated['expires_at'],
        ]);

        if ($customTx->assigned_user_id && $customTx->is_active) {
            $this->notifyAssignedClient($customTx);
        }

        return redirect()
            ->route('admin.custom-transactions.show', $customTx)
            ->with('success', __('Custom transaksi berhasil dibuat dan tautan pembayaran siap dibagikan.'));
    }

    public function show(CustomTransaction $customTransaction)
    {
        $customTransaction->load(['creator', 'assignedUser']);
        $transactions = $customTransaction->transactions()
            ->with('user')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $clients = User::where('role', 'client')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.custom_transactions.show', compact('customTransaction', 'transactions', 'clients'));
    }

    public function update(Request $request, CustomTransaction $customTransaction)
    {
        $validated = $this->validatePayload($request, $customTransaction);
        $previousAssignedUserId = $customTransaction->assigned_user_id;

        $customTransaction->update([
            'code' => !empty($validated['code']) ? $validated['code'] : $customTransaction->code,
            'assigned_user_id' => $validated['assigned_user_id'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'line_items' => $validated['line_items'],
            'amount' => $validated['amount'],
            'include_ppn' => $validated['include_ppn'],
            'requires_login' => $validated['requires_login'],
            'allow_credit_balance' => $validated['allow_credit_balance'],
            'collect_customer_notes' => $validated['collect_customer_notes'],
            'max_uses' => $validated['max_uses'],
            'is_active' => $validated['is_active'],
            'expires_at' => $validated['expires_at'],
        ]);

        if ($customTransaction->assigned_user_id
            && $customTransaction->is_active
            && $customTransaction->assigned_user_id !== $previousAssignedUserId) {
            $this->notifyAssignedClient($customTransaction);
        }

        return back()->with('success', __('Custom transaksi berhasil diperbarui.'));
    }

    public function toggle(CustomTransaction $customTransaction)
    {
        $customTransaction->update([
            'is_active' => !$customTransaction->is_active,
        ]);

        return back()->with('success', $customTransaction->is_active
            ? __('Tautan pembayaran diaktifkan kembali.')
            : __('Tautan pembayaran dinonaktifkan.'));
    }

    public function destroy(CustomTransaction $customTransaction)
    {
        $customTransaction->delete();

        return redirect()
            ->route('admin.custom-transactions.index')
            ->with('success', __('Custom transaksi berhasil dihapus.'));
    }

    protected function validatePayload(Request $request, ?CustomTransaction $existing = null): array
    {
        $codeRule = Rule::unique('custom_transactions', 'code');
        if ($existing) {
            $codeRule->ignore($existing->id);
        }

        $expiresRules = ['nullable', 'date', function (string $attribute, mixed $value, \Closure $fail) use ($existing) {
            if (empty($value)) {
                return;
            }
            try {
                $expiresAt = Carbon::parse($value);
            } catch (\Throwable) {
                return;
            }

            if ($existing && $existing->expires_at && $existing->expires_at->format('Y-m-d H:i') === $expiresAt->format('Y-m-d H:i')) {
                return;
            }

            if ($expiresAt->lte(now()->addHours(3))) {
                $fail(__('Batas waktu kedaluwarsa harus lebih dari 3 jam dari sekarang.'));
            }
        }];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'alpha_dash', 'min:4', 'max:64', $codeRule],
            'category' => ['required', 'in:service,consultation,development,maintenance,other'],
            'description' => ['nullable', 'string', 'max:5000'],
            'pricing_mode' => ['nullable', 'in:direct,items'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'line_items' => ['nullable', 'array', 'max:30'],
            'line_items.*.name' => ['nullable', 'string', 'max:255'],
            'line_items.*.qty' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'line_items.*.price' => ['nullable', 'numeric', 'min:0'],
            'include_ppn' => ['nullable', 'boolean'],
            'requires_login' => ['nullable', 'boolean'],
            'allow_credit_balance' => ['nullable', 'boolean'],
            'collect_customer_notes' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'unlimited_uses' => ['nullable', 'boolean'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'expires_at' => $expiresRules,
        ]);

        $pricingMode = $validated['pricing_mode'] ?? 'direct';
        $normalizedItems = [];
        $useItemsMode = $request->filled('pricing_mode')
            ? ($pricingMode === 'items')
            : !empty($validated['line_items']);

        if ($useItemsMode) {
            foreach ($validated['line_items'] ?? [] as $item) {
                $name = trim((string) ($item['name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $price = round(max(0, (float) ($item['price'] ?? 0)), 2);
                $normalizedItems[] = [
                    'name' => $name,
                    'qty' => $qty,
                    'price' => $price,
                ];
            }
        }

        if ($pricingMode === 'items' && empty($normalizedItems)) {
            throw ValidationException::withMessages([
                'line_items' => __('Tambahkan minimal satu item rincian pembayaran.'),
            ]);
        }

        if (!empty($normalizedItems)) {
            $amount = round(collect($normalizedItems)->sum(fn ($item) => $item['qty'] * $item['price']), 2);
        } else {
            $amount = round((float) ($validated['amount'] ?? 0), 2);
        }

        if ($amount < 1000) {
            throw ValidationException::withMessages([
                'amount' => __('Nominal tagihan minimal Rp 1.000.'),
            ]);
        }

        $unlimitedUses = $request->boolean('unlimited_uses');
        $maxUses = $unlimitedUses ? null : ($validated['max_uses'] ?? 1);

        $assignedUserId = !empty($validated['assigned_user_id']) ? $validated['assigned_user_id'] : null;

        return [
            'title' => trim($validated['title']),
            'code' => !empty($validated['code']) ? trim($validated['code']) : null,
            'category' => $validated['category'],
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
            'line_items' => !empty($normalizedItems) ? $normalizedItems : null,
            'amount' => $amount,
            'include_ppn' => $request->boolean('include_ppn'),
            'requires_login' => $assignedUserId ? true : $request->boolean('requires_login'),
            'allow_credit_balance' => $request->boolean('allow_credit_balance'),
            'collect_customer_notes' => $request->boolean('collect_customer_notes'),
            'is_active' => $existing ? $request->boolean('is_active') : $request->boolean('is_active', true),
            'max_uses' => $maxUses,
            'assigned_user_id' => $assignedUserId,
            'expires_at' => !empty($validated['expires_at']) ? $validated['expires_at'] : null,
        ];
    }

    protected function generateUniqueCode(): string
    {
        do {
            $code = 'PAY-' . Str::upper(Str::random(8));
        } while (CustomTransaction::where('code', $code)->exists());

        return $code;
    }

    protected function notifyAssignedClient(CustomTransaction $customTx): void
    {
        Notification::create([
            'user_id' => $customTx->assigned_user_id,
            'title' => __('Tagihan Pembayaran Baru'),
            'message' => __('Admin telah membuat tagihan ":title" sebesar Rp :amount untuk akun Anda.', [
                'title' => $customTx->title,
                'amount' => number_format($customTx->totalAmount(), 0, ',', '.'),
            ]),
            'type' => 'info',
            'action_url' => route('custom-payment.show', $customTx->code),
            'read' => false,
        ]);
    }
}
