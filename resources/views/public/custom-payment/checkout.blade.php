@extends('layouts.public')

@section('title', __('Pembayaran') . ' ' . $transaction->order_id . ' - Neura Cakrawira Solusi')

@section('content')
@php
    $activeGateway = strtolower($gateway ?? config('payment.default', 'duitku'));
    $isDuitku = ($activeGateway === 'duitku');
    $isFluxpay = in_array($activeGateway, ['fluxpay', 'flupay'], true);
    $isDuitkuProd = (bool) config('payment.drivers.duitku.is_production', false);
    $duitkuJsUrl = $isDuitkuProd ? 'https://passport.duitku.com/lib/js/duitku.js' : 'https://app-sandbox.duitku.com/lib/js/duitku.js';

    $isMidtransProd = (bool) config('payment.drivers.midtrans.is_production', false);
    $midtransJsUrl = $isMidtransProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey = config('payment.drivers.midtrans.client_key', '');

    $isFluxpayProd = (bool) config('payment.drivers.fluxpay.is_production', false);
    $isActiveProd = $isDuitku ? $isDuitkuProd : ($isFluxpay ? $isFluxpayProd : $isMidtransProd);
    $gatewayLabel = $isDuitku
        ? ($isDuitkuProd ? 'Duitku (Production)' : 'Duitku (Sandbox)')
        : ($isFluxpay
            ? ($isFluxpayProd ? 'FluxPay (Production)' : 'FluxPay (Sandbox)')
            : ($isMidtransProd ? 'Midtrans (Production)' : 'Midtrans (Sandbox)'));
    $checkoutReturnUrl = route('custom-payment.checkout', $transaction->public_access_token);
@endphp

<div class="min-h-[calc(100vh-10rem)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        <div class="premium-card bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden border border-slate-200 dark:border-slate-800 shadow-2xl">
            @if($transaction->status === 'paid')
                <div class="bg-emerald-600 p-10 text-center text-white">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-black">{{ __('Pembayaran Berhasil') }}</h1>
                    <p class="text-emerald-100 text-sm mt-2">{{ __('Terima kasih, pembayaran Anda telah terverifikasi.') }}</p>
                </div>

                <div class="p-8 md:p-10 space-y-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">{{ __('Order ID') }}</span>
                            <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $transaction->order_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">{{ __('Pembayar') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $transaction->payerName() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">{{ __('Keperluan') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white text-right">{{ $transaction->customTransaction?->title ?? ($transaction->items->first()?->custom_name ?? 'Custom Payment') }}</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-slate-100 dark:border-slate-800 text-lg font-black">
                            <span>{{ __('Total Dibayar') }}</span>
                            <span class="text-emerald-600 dark:text-emerald-400">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="{{ route('custom-payment.receipt', $transaction->public_access_token) }}" target="_blank" class="flex-1 py-4 bg-slate-900 dark:bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl text-center text-sm transition-all">
                            {{ __('Lihat & Cetak Struk (Receipt)') }}
                        </a>
                        @auth
                            <a href="{{ route('client.transactions.index') }}" class="px-6 py-4 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold rounded-2xl text-center text-sm">
                                {{ __('Riwayat Transaksi') }}
                            </a>
                        @endauth
                    </div>
                </div>
            @else
                <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/10 border border-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6 text-white">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h1 class="text-2xl md:text-3xl font-extrabold text-white mb-2">{{ __('Menunggu Pembayaran') }}</h1>
                        <p class="text-slate-400 text-sm font-medium">{{ $transaction->customTransaction?->title ?? __('Selesaikan pembayaran untuk memproses transaksi Anda.') }}</p>
                        <div class="mt-4 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/10 text-[11px] font-bold text-slate-300">
                            <span class="w-2 h-2 rounded-full {{ $isActiveProd ? 'bg-emerald-400' : 'bg-amber-400' }} animate-pulse"></span>
                            <span>Gateway: {{ $gatewayLabel }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-10 space-y-6">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pb-6 border-b border-slate-100 dark:border-slate-800">
                        <div class="text-center sm:text-left">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">{{ __('Order ID') }}</span>
                            <span class="text-base font-mono font-bold text-slate-900 dark:text-white">{{ $transaction->order_id }}</span>
                        </div>
                        <div class="text-center sm:text-right">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">{{ __('Total Tagihan') }}</span>
                            <span class="text-2xl font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($transaction->final_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button id="pay-button" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 text-base cursor-pointer">
                        <span>{{ __('Bayar Sekarang') }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>

                    @if(!empty($paymentUrl))
                        <div class="text-center">
                            <a href="{{ $paymentUrl }}" target="_blank" rel="noopener noreferrer" class="text-xs text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                                {{ __('Buka halaman pembayaran di tab baru jika popup tidak muncul') }} &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@if($transaction->status === 'pending')
@section('scripts')
    @if($isDuitku)
        <script src="{{ $duitkuJsUrl }}"></script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const token = @json($snapToken);
                const paymentUrl = @json($paymentUrl ?? '');
                const returnUrl = @json($checkoutReturnUrl);

                function triggerDuitkuPayment() {
                    if (typeof checkout !== 'undefined' && typeof checkout.process === 'function') {
                        checkout.process(token, {
                            successEvent: function() { window.location.href = returnUrl; },
                            pendingEvent: function() { window.location.href = returnUrl; },
                            errorEvent: function() {
                                if (typeof window.Swal !== 'undefined') {
                                    window.Swal.fire({ icon: 'error', title: @json(__('Pembayaran Gagal')), text: @json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')) });
                                }
                            },
                            closeEvent: function() {}
                        });
                    } else if (paymentUrl) {
                        window.location.href = paymentUrl;
                    }
                }

                if (payBtn) payBtn.onclick = function(e) { e.preventDefault(); triggerDuitkuPayment(); };
            });
        </script>
    @elseif($isFluxpay)
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const paymentUrl = @json($paymentUrl ?? '');
                if (payBtn) {
                    payBtn.onclick = function(e) {
                        e.preventDefault();
                        if (paymentUrl) window.location.href = paymentUrl;
                    };
                }
            });
        </script>
    @else
        <script src="{{ $midtransJsUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const token = @json($snapToken);
                const returnUrl = @json($checkoutReturnUrl);

                function triggerMidtransPayment() {
                    if (typeof snap !== 'undefined' && typeof snap.pay === 'function') {
                        snap.pay(token, {
                            onSuccess: function() { window.location.href = returnUrl; },
                            onPending: function() { window.location.href = returnUrl; },
                            onError: function() {
                                if (typeof window.Swal !== 'undefined') {
                                    window.Swal.fire({ icon: 'error', title: @json(__('Pembayaran Gagal')), text: @json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')) });
                                }
                            }
                        });
                    }
                }

                if (payBtn) payBtn.onclick = function(e) { e.preventDefault(); triggerMidtransPayment(); };
            });
        </script>
    @endif
@endsection
@endif
