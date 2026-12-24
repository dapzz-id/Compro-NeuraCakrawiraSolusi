<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neura Cakrawira Solusi - Receipt</title>
    <link rel="icon" href="{{ asset('src/ncs_logo.webp') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'JetBrains Mono', monospace;
            background-color: #f1f5f9;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
                padding: 0 !important;
                margin: 0 !important;
            }

            .receipt-container {
                box-shadow: none !important;
                max-width: 100% !important;
                margin: 0 !important;
            }

            .zigzag-edge::before,
            .zigzag-edge::after {
                display: none !important;
            }
        }

        .receipt-container {
            position: relative;
            background-color: white;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Zigzag Top */
        .zigzag-edge::before {
            content: "";
            position: absolute;
            top: -12px;
            left: 0;
            right: 0;
            height: 12px;
            background-size: 16px 16px;
            background-image:
                linear-gradient(135deg, transparent 50%, white 50%),
                linear-gradient(225deg, transparent 50%, white 50%);
            background-position: top left, top left;
            z-index: 10;
        }

        /* Zigzag Bottom */
        .zigzag-edge::after {
            content: "";
            position: absolute;
            bottom: -12px;
            left: 0;
            right: 0;
            height: 12px;
            background-size: 16px 16px;
            background-image:
                linear-gradient(45deg, transparent 50%, white 50%),
                linear-gradient(-45deg, transparent 50%, white 50%);
            background-position: bottom left, bottom left;
            z-index: 10;
        }

        .dashed-divider {
            border-top: 2px dashed #cbd5e1;
            margin: 1.5rem 0;
        }
    </style>
</head>

<body class="py-12 px-4 flex flex-col items-center min-h-screen justify-center">

    <div class="w-full max-w-md flex justify-between items-center mb-8 no-print">
        @auth
            <a href="{{ route('client.dashboard') }}"
                class="text-slate-500 hover:text-slate-900 flex items-center gap-2 font-bold text-sm"
                style="font-family: 'Inter', sans-serif;">
                &larr; {{ __('Back to Dashboard') }}
            </a>
        @else
            <a href="{{ $transaction->public_access_token ? route('custom-payment.checkout', $transaction->public_access_token) : url('/') }}"
                class="text-slate-500 hover:text-slate-900 flex items-center gap-2 font-bold text-sm"
                style="font-family: 'Inter', sans-serif;">
                &larr; {{ __('Back') }}
            </a>
        @endauth
        <button onclick="window.print()"
            class="px-5 py-2 bg-slate-900 text-white rounded-xl font-bold text-sm hover:bg-slate-700 transition-all shadow-lg flex items-center gap-2"
            style="font-family: 'Inter', sans-serif;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                </path>
            </svg>
            {{ __('Print Receipt') }}
        </button>
    </div>

    <!-- Receipt Ticket -->
    <div class="receipt-container zigzag-edge w-full max-w-[400px] px-8 pt-10 pb-12 text-slate-800 mx-auto mt-4 mb-4">

        <!-- Store Header -->
        <div class="text-center mb-6">
            <img src="{{ asset('src/ncs_logo.webp') }}" class="w-16 h-16 mb-4 mx-auto" alt="NCS Logo">
            <h1 class="text-2xl font-extrabold uppercase tracking-widest text-slate-900">NEURA CAKRAWIRA SOLUSI</h1>
            <p class="text-xs text-slate-500 mt-1 uppercase tracking-wider font-bold">{{ __('Digital Solutions for Your Needs') }}</p>
        </div>

        <div class="dashed-divider"></div>

        <!-- Receipt Info -->
        <div class="text-xs font-bold text-slate-600 mb-6 space-y-2">
            <div class="flex justify-between">
                <span>{{ __('Order No.') }}</span>
                <span class="text-slate-900">{{ $transaction->order_id }}</span>
            </div>
            <div class="flex justify-between">
                <span>{{ __('Date') }}:</span>
                <span class="text-slate-900">{{ $transaction->updated_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>{{ __('Customer') }}:</span>
                <span
                    class="text-slate-900 uppercase text-right max-w-[150px] truncate">{{ $transaction->payerName() }}</span>
            </div>
            <div class="flex justify-between">
                <span>{{ __('Status') }}:</span>
                <span class="text-slate-900 uppercase">{{ __($transaction->status) }}</span>
            </div>
            <div class="flex justify-between">
                <span>{{ __('Payment Method') }}:</span>
                <span class="text-slate-900 uppercase">{{ $transaction->payment_type ? __(ucwords(str_replace('_', ' ', $transaction->payment_type))) : __('Credit Balance') }}</span>
            </div>
        </div>

        <div class="dashed-divider"></div>

        <!-- Items -->
        <div class="mb-6 space-y-4">
            @if($transaction->type === 'topup')
                <div class="text-sm">
                    <div class="font-bold text-slate-900 mb-1">{{ __('Credit Balance Top-up') }}</div>
                    <div class="flex justify-between text-xs font-bold text-slate-500">
                        <span>1x Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        <span class="text-slate-900">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            @else
                @foreach($transaction->items as $item)
                    <div class="text-sm">
                        @if($transaction->type === 'custom' || !$item->service)
                            <div class="font-bold text-slate-900 mb-1 uppercase">{{ $item->custom_name ?? ($transaction->customTransaction?->title ?? __('Custom Payment')) }}</div>
                            @if($item->custom_description)
                                <div class="text-[10px] text-slate-500 mb-1">{{ $item->custom_description }}</div>
                            @endif
                            @php
                                $qty = max(1, (int) ($item->quantity ?? 1));
                                $unitPrice = $qty > 0 ? ((float) $item->price / $qty) : (float) $item->price;
                            @endphp
                            <div class="flex justify-between text-xs font-bold text-slate-500">
                                <span>{{ $qty }}x Rp {{ number_format($unitPrice, 0, ',', '.') }}</span>
                                <span class="text-slate-900">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="font-bold text-slate-900 mb-1 uppercase">{{ $item->service->name }}</div>
                            <div class="text-[10px] text-slate-500 mb-1">{{ __('Plan:') }} {{ $item->servicePlan->name }}
                                ({{ $item->servicePlan->duration_months }} {{ __('mths') }})</div>
                            <div class="flex justify-between text-xs font-bold text-slate-500">
                                <span>1x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="text-slate-900">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>

        <div class="dashed-divider"></div>

        <!-- Totals -->
        <div class="space-y-2 text-sm font-bold text-slate-600 mb-6">
            <div class="flex justify-between">
                <span>{{ __('Subtotal') }}</span>
                <span class="text-slate-900">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->type !== 'topup' && ($transaction->ppn > 0 || $transaction->type !== 'custom'))
            <div class="flex justify-between">
                <span>{{ __('VAT (11%)') }}</span>
                <span class="text-slate-900">Rp {{ number_format($transaction->ppn, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($transaction->credit_used > 0)
                <div class="flex justify-between">
                    <span>{{ __('Credit Used') }}</span>
                    <span class="text-slate-900">- Rp {{ number_format($transaction->credit_used, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="dashed-divider"></div>

        <!-- Final Total -->
        <div class="flex justify-between items-end mb-8 mt-4">
            <span class="text-sm font-extrabold text-slate-900">{{ __('Total Payment') }}</span>
            <span class="text-2xl font-black text-slate-900">Rp
                {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>

        <!-- Footer -->
        <div class="text-center space-y-2 mt-8 pt-4">
            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-xs font-bold text-slate-900 uppercase tracking-widest">{{ __('Thank You') }}</p>
            <p class="text-[10px] text-slate-400">{!! __('Payment has been verified electronically.') !!}</p>
        </div>

        <!-- Barcode Decorative -->
        <div class="mt-8 text-center flex flex-col items-center">
            <div class="flex gap-1 h-12 justify-center w-full px-4 mb-2">
                <!-- Decorative Barcode lines -->
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-2 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-3 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-2 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-4 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-2 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-3 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
                <div class="w-2 bg-slate-900 h-full"></div>
                <div class="w-1 bg-slate-900 h-full"></div>
            </div>
            <p class="text-[9px] text-slate-400 tracking-widest font-mono">{{ md5($transaction->order_id) }}</p>
        </div>
    </div>
</body>

</html>