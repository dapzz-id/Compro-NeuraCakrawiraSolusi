<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }

    public function process(Request $request)
    {
        try {
            $user = auth()->user();

            // Handle inline profile complete and update database
            if ($request->hasAny(['address', 'nik', 'nib', 'npwp'])) {
                $rules = [];
                if ($request->has('address') || empty($user->address)) {
                    $rules['address'] = ['required', 'string', 'max:1000'];
                }
                if ($request->has('nik')) {
                    $rules['nik'] = ['required', 'string', 'max:50'];
                }
                if ($request->has('nib')) {
                    $rules['nib'] = ['nullable', 'string', 'max:50'];
                }
                if ($request->has('npwp')) {
                    $rules['npwp'] = ['nullable', 'string', 'max:50'];
                }
                
                $validated = $request->validate($rules);
                $user->update($validated);
            }

            $cartItems = \App\Models\Cart::where('user_id', $user->id)->get();
            $requiredDocs = [];
            foreach ($cartItems as $item) {
                if ($item->service && $item->service->required_documents) {
                    $requiredDocs = array_merge($requiredDocs, $item->service->required_documents);
                }
            }
            $requiredDocs = array_unique($requiredDocs);
            
            $missingDocs = [];
            foreach ($requiredDocs as $doc) {
                $docLower = strtolower($doc);
                if ($docLower === 'ktp' && empty($user->nik)) {
                    $missingDocs[] = 'KTP';
                } elseif ($docLower === 'nib' && empty($user->nib)) {
                    $missingDocs[] = 'NIB';
                } elseif ($docLower === 'npwp' && empty($user->npwp)) {
                    $missingDocs[] = 'NPWP';
                }
            }

            if (!empty($missingDocs)) {
                return redirect()->route('client.cart.index')->with('error', __('Please complete your required profile documents first: ') . implode(', ', $missingDocs));
            }

            $turnstileToken = $request->input('cf-turnstile-response')
                ?? $request->input('cf_turnstile_response')
                ?? $request->input('turnstile_token');

            if ($turnstileToken !== null) {
                \Illuminate\Support\Facades\Validator::make(
                    ['turnstile' => $turnstileToken],
                    ['turnstile' => [new \App\Rules\TurnstileRule()]]
                )->validate();
            }

            $result = $this->checkoutService->process($user);
            
            if ($result['transaction']->status === 'paid') {
                return redirect()->route('client.transactions.index')->with('success', __('Payment successful via Credit Balance!'));
            }

            return view('client.checkout', [
                'snapToken' => $result['snapToken'],
                'paymentUrl' => $result['paymentUrl'] ?? null,
                'gateway' => config('payment.default', 'duitku'),
                'transaction' => $result['transaction']
            ]);
        } catch (\Exception $e) {
            return redirect()->route('client.cart.index')->with('error', $e->getMessage());
        }
    }

    public function repay(\App\Models\Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id() || $transaction->status !== 'pending') {
            abort(403);
        }

        $gateway = config('payment.default', 'duitku');
        $paymentUrl = null;
        if ($gateway === 'duitku' && $transaction->snap_token) {
            $isProd = config('payment.drivers.duitku.env') === 'production';
            $baseUrl = $isProd ? 'https://passport.duitku.com' : 'https://app-sandbox.duitku.com';
            $paymentUrl = $baseUrl . '/redirect_checkout?reference=' . $transaction->snap_token;
        } elseif ($gateway === 'fluxpay') {
            $driver = app(\App\Services\Payment\PaymentGatewayManager::class)->driver('fluxpay');
            if ($driver instanceof \App\Services\Payment\Drivers\FluxpayGateway) {
                if ($transaction->snap_token && str_starts_with($transaction->snap_token, 'FLUXPAY-')) {
                    $paymentUrl = 'https://fluxpay.id/pay/' . $transaction->snap_token;
                } else {
                    $remote = $transaction->snap_token
                        ? $driver->getTransaction($transaction->snap_token)
                        : $driver->getTransactionByReference($transaction->order_id);

                    if (is_array($remote)
                        && ($remote['status'] ?? null) === 'paid'
                        && ($remote['reference_id'] ?? null) === $transaction->order_id) {
                        $driver->confirmPaidTransactionFromApi($transaction, $remote);

                        return redirect()->route('client.transactions.index')
                            ->with('success', __('Pembayaran Anda telah berhasil dikonfirmasi!'));
                    }

                    $isStillUsable = is_array($remote)
                        && ($remote['status'] ?? null) === 'pending'
                        && !empty($remote['checkout_url']);

                    if ($isStillUsable && !empty($remote['expires_at'])) {
                        try {
                            if (\Carbon\Carbon::parse($remote['expires_at'])->lte(now()->addMinutes(2))) {
                                $isStillUsable = false;
                                if (!empty($remote['id'])) {
                                    $driver->cancelTransaction((string) $remote['id']);
                                }
                            }
                        } catch (\Throwable) {
                            // Ignore unparseable expires_at and continue using pending link
                        }
                    }

                    if ($isStillUsable) {
                        if (empty($transaction->snap_token) && !empty($remote['id'])) {
                            $transaction->update(['snap_token' => $remote['id']]);
                        }
                        $paymentUrl = $remote['checkout_url'];
                    } else {
                        try {
                            $transaction->loadMissing('user');
                            $freshIdempotencyKey = substr($transaction->order_id, 0, 48) . '-r' . time();
                            $resp = $driver->createTransaction($transaction, [
                                'idempotency_key' => $freshIdempotencyKey,
                            ]);
                            $transaction->update(['snap_token' => $resp->token]);
                            $paymentUrl = $resp->paymentUrl;
                        } catch (\Throwable $e) {
                            return redirect()->route('client.transactions.index')
                                ->with('error', $e->getMessage());
                        }
                    }
                }
            }
        }

        return view('client.checkout', [
            'snapToken' => $transaction->snap_token,
            'paymentUrl' => $paymentUrl,
            'gateway' => $gateway,
            'transaction' => $transaction
        ]);
    }

    public function receipt(\App\Models\Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id() || $transaction->status !== 'paid') {
            abort(403);
        }

        $transaction->load('items.service', 'items.servicePlan', 'user');

        return view('client.receipt', compact('transaction'));
    }
}
