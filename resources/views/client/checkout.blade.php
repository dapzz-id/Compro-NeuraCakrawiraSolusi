<x-app-layout>
    <x-slot name="header">
        {{ __('Finalisasi Pembayaran') }}
    </x-slot>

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
    @endphp

    <div class="max-w-2xl mx-auto">
        <div class="premium-card bg-white dark:bg-slate-800 rounded-[2.5rem] overflow-hidden shadow-2xl shadow-blue-900/5">
            <div class="bg-slate-900 p-10 text-center relative overflow-hidden">
                <!-- Abstract backgrounds -->
                <div class="absolute top-0 left-0 w-full h-full opacity-20">
                    <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-blue-500 rounded-full blur-[80px]"></div>
                    <div class="absolute bottom-[-10%] left-[-10%] w-64 h-64 bg-indigo-500 rounded-full blur-[80px]"></div>
                </div>

                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl flex items-center justify-center mx-auto mb-8 shadow-2xl">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-2 tracking-tight">{{ __('Menunggu Pembayaran') }}</h3>
                    <p class="text-slate-400 text-sm font-medium">{{ __('Lengkapi pembayaran Anda untuk mengaktifkan infrastruktur.') }}</p>
                    
                    <div class="mt-4 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-[11px] font-bold text-slate-300">
                        <span class="w-2 h-2 rounded-full {{ $isActiveProd ? 'bg-emerald-400' : 'bg-amber-400' }} animate-pulse"></span>
                        <span>Gateway: {{ $gatewayLabel }}</span>
                    </div>
                </div>
            </div>

            <div class="p-10 bg-white dark:bg-slate-800">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-10 pb-10 border-b border-slate-100 dark:border-slate-700/60">
                    <div class="text-center md:text-left">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-1">{{ __('Order ID') }}</span>
                        <span class="text-lg font-mono font-bold text-slate-900 dark:text-white">{{ $transaction->order_id }}</span>
                    </div>
                    <div class="text-center md:text-right">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 block mb-1">{{ __('Total Tagihan') }}</span>
                        <span class="text-3xl font-black text-blue-600 dark:text-blue-400 tracking-tighter">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-6">
                    <button id="pay-button" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 text-lg group cursor-pointer">
                        <span>{{ __('Bayar Sekarang') }}</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>

                    @if(!empty($paymentUrl))
                        <div class="text-center">
                            <a href="{{ $paymentUrl }}" target="_blank" rel="noopener noreferrer" class="text-xs text-blue-600 dark:text-blue-400 font-semibold hover:underline inline-flex items-center gap-1">
                                <span>{{ __('Buka halaman pembayaran di tab baru jika popup tidak muncul') }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                            </a>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 dark:bg-slate-700/40 rounded-2xl border border-slate-100 dark:border-slate-700 flex flex-col items-center text-center">
                            <div class="w-8 h-8 bg-white dark:bg-slate-800 rounded-lg flex items-center justify-center mb-2 shadow-sm">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                            </div>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-400">{{ __('Secure Payment') }}</span>
                        </div>
                        <div class="p-4 bg-slate-50 dark:bg-slate-700/40 rounded-2xl border border-slate-100 dark:border-slate-700 flex flex-col items-center text-center">
                            <div class="w-8 h-8 bg-white dark:bg-slate-800 rounded-lg flex items-center justify-center mb-2 shadow-sm">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-400">{{ __('Instant Activation') }}</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-400 dark:text-slate-400 text-center leading-relaxed px-6">
                        {{ __('Jika Anda sudah membayar, halaman ini dapat ditutup. Sistem akan melakukan konfirmasi otomatis dan status transaksi dapat dipantau di') }} <a href="{{ route('client.transactions.index') }}" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">{{ __('Riwayat Transaksi') }}</a>.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-8 text-center">
            <a href="{{ route('client.dashboard') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                {{ __('Kembali ke Dashboard') }}
            </a>
        </div>
    </div>

    @if($isDuitku)
        <!-- Duitku Pop JS -->
        <script src="{{ $duitkuJsUrl }}"></script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const token = @json($snapToken);
                const paymentUrl = @json($paymentUrl ?? '');

                function triggerDuitkuPayment() {
                    if (typeof checkout !== 'undefined' && typeof checkout.process === 'function') {
                        checkout.process(token, {
                            successEvent: function(result) {
                                window.location.href = "{{ route('client.transactions.index') }}";
                            },
                            pendingEvent: function(result) {
                                window.location.href = "{{ route('client.transactions.index') }}";
                            },
                            errorEvent: function(result) {
                                if (typeof window.Swal !== 'undefined') {
                                    window.Swal.fire({
                                        icon: 'error',
                                        title: @json(__('Pembayaran Gagal')),
                                        text: @json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')),
                                        confirmButtonText: 'OK'
                                    });
                                } else {
                                    alert(@json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')));
                                }
                            },
                            closeEvent: function(result) {
                                console.log('Duitku popup closed by user', result);
                            }
                        });
                    } else if (paymentUrl) {
                        window.location.href = paymentUrl;
                    } else {
                        if (typeof window.Swal !== 'undefined') {
                            window.Swal.fire({
                                icon: 'error',
                                title: @json(__('Modul Tidak Tersedia')),
                                text: @json(__('Gagal memuat modul pembayaran Duitku. Silakan muat ulang halaman.')),
                                confirmButtonText: 'OK'
                            });
                        } else {
                            alert(@json(__('Gagal memuat modul pembayaran Duitku. Silakan muat ulang halaman.')));
                        }
                    }
                }

                if (payBtn) {
                    payBtn.onclick = function(e) {
                        e.preventDefault();
                        triggerDuitkuPayment();
                    };
                }

                // Automatically trigger modal on page open for smooth seamless experience
                setTimeout(function() {
                    triggerDuitkuPayment();
                }, 500);
            });
        </script>
    @elseif($isFluxpay)
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const paymentUrl = @json($paymentUrl ?? '');

                function triggerFluxpayPayment() {
                    if (paymentUrl) {
                        window.location.href = paymentUrl;
                    } else {
                        if (typeof window.Swal !== 'undefined') {
                            window.Swal.fire({
                                icon: 'error',
                                title: @json(__('Modul Tidak Tersedia')),
                                text: @json(__('Gagal memuat tautan pembayaran FluxPay. Silakan muat ulang halaman.')),
                                confirmButtonText: 'OK'
                            });
                        } else {
                            alert(@json(__('Gagal memuat tautan pembayaran FluxPay. Silakan muat ulang halaman.')));
                        }
                    }
                }

                if (payBtn) {
                    payBtn.onclick = function(e) {
                        e.preventDefault();
                        triggerFluxpayPayment();
                    };
                }

                // Automatically redirect to FluxPay checkout page for smooth seamless experience
                setTimeout(function() {
                    triggerFluxpayPayment();
                }, 500);
            });
        </script>
    @else
        <!-- Midtrans Snap JS -->
        <script src="{{ $midtransJsUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                const payBtn = document.getElementById('pay-button');
                const token = @json($snapToken);

                function triggerMidtransPayment() {
                    if (typeof snap !== 'undefined' && typeof snap.pay === 'function') {
                        snap.pay(token, {
                            onSuccess: function(result) {
                                window.location.href = "{{ route('client.transactions.index') }}";
                            },
                            onPending: function(result) {
                                window.location.href = "{{ route('client.transactions.index') }}";
                            },
                            onError: function(result) {
                                if (typeof window.Swal !== 'undefined') {
                                    window.Swal.fire({
                                        icon: 'error',
                                        title: @json(__('Pembayaran Gagal')),
                                        text: @json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')),
                                        confirmButtonText: 'OK'
                                    });
                                } else {
                                    alert(@json(__('Terjadi kesalahan pada pembayaran. Silakan coba lagi.')));
                                }
                            },
                            onClose: function() {
                                // User closed popup
                            }
                        });
                    } else {
                        if (typeof window.Swal !== 'undefined') {
                            window.Swal.fire({
                                icon: 'error',
                                title: @json(__('Modul Tidak Tersedia')),
                                text: @json(__('Gagal memuat modul pembayaran Midtrans. Silakan muat ulang halaman.')),
                                confirmButtonText: 'OK'
                            });
                        } else {
                            alert(@json(__('Gagal memuat modul pembayaran Midtrans. Silakan muat ulang halaman.')));
                        }
                    }
                }

                if (payBtn) {
                    payBtn.onclick = function(e) {
                        e.preventDefault();
                        triggerMidtransPayment();
                    };
                }

                // Automatically trigger modal on page open
                setTimeout(function() {
                    triggerMidtransPayment();
                }, 500);
            });
        </script>
    @endif
</x-app-layout>
