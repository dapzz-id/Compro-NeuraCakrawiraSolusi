<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CustomTransaction;
use App\Models\Transaction;
use App\Rules\TurnstileRule;
use App\Services\CustomPaymentService;
use App\Services\Payment\Drivers\FluxpayGateway;
use App\Services\Payment\PaymentGatewayManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomPaymentController extends Controller
{
    public function show(string $code)
    {
        $customTransaction = CustomTransaction::with('assignedUser')
            ->where('code', $code)
            ->firstOrFail();

        if (($customTransaction->requires_login || $customTransaction->assigned_user_id) && !auth()->check()) {
            session()->flash('status', __('Silakan login terlebih dahulu untuk mengakses halaman pembayaran ini.'));
            return redirect()->guest(route('login'));
        }

        $accessDenied = false;
        if ($customTransaction->assigned_user_id
            && auth()->id() !== $customTransaction->assigned_user_id
            && auth()->user()->role !== 'superadmin') {
            $accessDenied = true;
        }

        return view('public.custom-payment.show', compact('customTransaction', 'accessDenied'));
    }

    public function process(Request $request, string $code, CustomPaymentService $customPaymentService)
    {
        $customTransaction = CustomTransaction::where('code', $code)->firstOrFail();

        if (($customTransaction->requires_login || $customTransaction->assigned_user_id) && !auth()->check()) {
            return redirect()->guest(route('login'));
        }

        if ($customTransaction->assigned_user_id
            && auth()->id() !== $customTransaction->assigned_user_id
            && auth()->user()->role !== 'superadmin') {
            abort(403, __('Tagihan ini hanya diperuntukkan bagi akun klien yang ditunjuk.'));
        }

        $rules = [
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'customer_notes' => ['nullable', 'string', 'max:1000'],
        ];

        if (!auth()->check()) {
            $rules['customer_name'] = ['required', 'string', 'max:255'];
            $rules['customer_email'] = ['required', 'email', 'max:255'];
        } else {
            $rules['use_credit'] = ['nullable', 'boolean'];
        }

        $validated = $request->validate($rules);

        $turnstileToken = $request->input('cf-turnstile-response')
            ?? $request->input('cf_turnstile_response')
            ?? $request->input('turnstile_token');

        if ($turnstileToken !== null) {
            Validator::make(
                ['turnstile' => $turnstileToken],
                ['turnstile' => [new TurnstileRule()]]
            )->validate();
        }

        try {
            $result = $customPaymentService->initiatePayment($customTransaction, $validated, auth()->user());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $redirect = redirect()->route('custom-payment.checkout', $result['transaction']->public_access_token);

        if ($result['paidWithCredit']) {
            $redirect->with('success', __('Pembayaran berhasil diselesaikan menggunakan Saldo Kredit!'));
        }

        return $redirect;
    }

    public function checkout(Request $request, string $token)
    {
        $transaction = Transaction::with(['customTransaction', 'items', 'user'])
            ->where('public_access_token', $token)
            ->firstOrFail();

        $this->authorizeSessionAccess($transaction);

        $gateway = config('payment.default', 'duitku');
        $paymentUrl = $transaction->payment_url;

        if ($transaction->status === 'pending') {
            if ($gateway === 'duitku' && empty($paymentUrl) && $transaction->snap_token) {
                $isProd = (bool) config('payment.drivers.duitku.is_production', false);
                $baseUrl = $isProd ? 'https://passport.duitku.com' : 'https://app-sandbox.duitku.com';
                $paymentUrl = $baseUrl . '/redirect_checkout?reference=' . $transaction->snap_token;
            } elseif ($gateway === 'fluxpay') {
                $driver = app(PaymentGatewayManager::class)->driver('fluxpay');
                if ($driver instanceof FluxpayGateway) {
                    if ($request->filled('trx_id') || ($transaction->snap_token && !str_starts_with($transaction->snap_token, 'FLUXPAY-'))) {
                        $trxIdToCheck = (string) ($request->query('trx_id') ?: $transaction->snap_token);
                        $remote = $trxIdToCheck
                            ? $driver->getTransaction($trxIdToCheck)
                            : $driver->getTransactionByReference($transaction->order_id);

                        if (is_array($remote)
                            && ($remote['status'] ?? null) === 'paid'
                            && ($remote['reference_id'] ?? null) === $transaction->order_id) {
                            $driver->confirmPaidTransactionFromApi($transaction, $remote);
                            $transaction->refresh();
                        } elseif (is_array($remote)) {
                            $isStillUsable = ($remote['status'] ?? null) === 'pending' && !empty($remote['checkout_url']);
                            if ($isStillUsable && !empty($remote['expires_at'])) {
                                try {
                                    if (Carbon::parse($remote['expires_at'])->lte(now()->addMinutes(2))) {
                                        $isStillUsable = false;
                                        if (!empty($remote['id'])) {
                                            $driver->cancelTransaction((string) $remote['id']);
                                        }
                                    }
                                } catch (\Throwable) {
                                    // Keep current link if expires_at cannot be parsed
                                }
                            }

                            if ($isStillUsable) {
                                $paymentUrl = $remote['checkout_url'];
                                if (empty($transaction->snap_token) && !empty($remote['id'])) {
                                    $transaction->update([
                                        'snap_token' => $remote['id'],
                                        'payment_url' => $paymentUrl,
                                    ]);
                                }
                            } else {
                                try {
                                    $transaction->loadMissing('user');
                                    $freshIdempotencyKey = substr($transaction->order_id, 0, 48) . '-r' . time();
                                    $resp = $driver->createTransaction($transaction, [
                                        'idempotency_key' => $freshIdempotencyKey,
                                        'description' => ($transaction->customTransaction?->title ?? 'Custom Payment') . ' (' . $transaction->order_id . ')',
                                        'return_url' => route('custom-payment.checkout', $transaction->public_access_token),
                                        'cancel_url' => $transaction->customTransaction ? route('custom-payment.show', $transaction->customTransaction->code) : url('/'),
                                    ]);
                                    $transaction->update([
                                        'snap_token' => $resp->token,
                                        'payment_url' => $resp->paymentUrl,
                                    ]);
                                    $paymentUrl = $resp->paymentUrl;
                                } catch (\Throwable $e) {
                                    session()->flash('error', $e->getMessage());
                                }
                            }
                        }
                    } elseif ($transaction->snap_token && str_starts_with($transaction->snap_token, 'FLUXPAY-') && empty($paymentUrl)) {
                        $paymentUrl = 'https://fluxpay.id/pay/' . $transaction->snap_token;
                    }
                }
            }
        }

        return view('public.custom-payment.checkout', [
            'transaction' => $transaction,
            'snapToken' => $transaction->snap_token,
            'paymentUrl' => $paymentUrl,
            'gateway' => $gateway,
        ]);
    }

    public function receipt(string $token)
    {
        $transaction = Transaction::with(['customTransaction', 'items.service', 'items.servicePlan', 'user'])
            ->where('public_access_token', $token)
            ->firstOrFail();

        $this->authorizeSessionAccess($transaction);

        if ($transaction->status !== 'paid') {
            return redirect()->route('custom-payment.checkout', $token);
        }

        return view('client.receipt', compact('transaction'));
    }

    protected function authorizeSessionAccess(Transaction $transaction): void
    {
        $customTx = $transaction->customTransaction;

        if ($customTx && ($customTx->requires_login || $customTx->assigned_user_id)) {
            if (!auth()->check()) {
                abort(403);
            }

            if ($transaction->user_id && auth()->id() !== $transaction->user_id && auth()->user()->role !== 'superadmin') {
                abort(403);
            }
        }
    }
}
