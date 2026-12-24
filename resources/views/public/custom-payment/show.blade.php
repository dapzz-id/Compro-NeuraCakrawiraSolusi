@extends('layouts.public')

@section('title', $customTransaction->title . ' - Pembayaran Neura Cakrawira Solusi')

@section('content')
<div class="min-h-[calc(100vh-10rem)] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto space-y-6">

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-sm font-bold">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800">
                <ul class="list-disc list-inside text-sm font-medium text-rose-600 dark:text-rose-400">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="premium-card bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden border border-slate-200 dark:border-slate-800 shadow-2xl shadow-slate-200/60 dark:shadow-black/30">
            <!-- Top Dark Banner -->
            <div class="bg-slate-900 p-8 md:p-10 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-72 h-72 bg-blue-600/20 rounded-full blur-[90px]"></div>
                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-600/30 text-blue-300 border border-blue-500/30">
                                {{ $customTransaction->categoryLabel() }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/10 text-slate-300 border border-white/10 font-mono">
                                #{{ $customTransaction->code }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $customTransaction->requires_login ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-400/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' }}">
                                {{ $customTransaction->requires_login ? __('Akun Terdaftar') : __('Publik') }}
                            </span>
                        </div>
                        <h1 class="text-2xl md:text-3xl font-black tracking-tight">{{ $customTransaction->title }}</h1>
                        @if($customTransaction->expires_at)
                            <p class="text-xs text-slate-400 mt-2 font-medium">
                                {{ __('Berlaku hingga:') }} {{ $customTransaction->expires_at->format('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>
                    <div class="sm:text-right shrink-0">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">{{ __('Total Tagihan') }}</span>
                        <span class="text-3xl font-black text-blue-400 tracking-tighter">
                            Rp {{ number_format($customTransaction->totalAmount(), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="p-8 md:p-10 space-y-8">
                @if($customTransaction->description)
                    <div class="p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Keterangan Pembayaran') }}</span>
                        <p class="text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line leading-relaxed">{{ $customTransaction->description }}</p>
                    </div>
                @endif

                <!-- Breakdown -->
                <div class="space-y-3">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">{{ __('Rincian Tagihan') }}</span>

                    @if(!empty($customTransaction->line_items))
                        <div class="divide-y divide-slate-100 dark:divide-slate-800 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden">
                            @foreach($customTransaction->line_items as $item)
                                <div class="flex items-center justify-between px-5 py-4 bg-white dark:bg-slate-900">
                                    <div>
                                        <div class="font-bold text-sm text-slate-900 dark:text-white">{{ $item['name'] }}</div>
                                        <div class="text-xs text-slate-400">{{ $item['qty'] }}x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="font-black text-sm text-slate-900 dark:text-white">
                                        Rp {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-center justify-between px-5 py-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                            <span class="font-bold text-sm text-slate-900 dark:text-white">{{ $customTransaction->title }}</span>
                            <span class="font-black text-sm text-slate-900 dark:text-white">Rp {{ number_format($customTransaction->amount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-500">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($customTransaction->amount, 0, ',', '.') }}</span>
                        </div>
                        @if($customTransaction->include_ppn)
                            <div class="flex justify-between text-slate-500">
                                <span>{{ __('PPN (11%)') }}</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($customTransaction->ppnAmount(), 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between items-center pt-3 border-t border-slate-200 dark:border-slate-800 text-lg font-black">
                            <span class="text-slate-900 dark:text-white">{{ __('Total Pembayaran') }}</span>
                            <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($customTransaction->totalAmount(), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                @if(!empty($accessDenied))
                    <div class="p-6 rounded-2xl bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-center space-y-2">
                        <h3 class="text-base font-black text-rose-700 dark:text-rose-300">{{ __('Akses Ditolak') }}</h3>
                        <p class="text-xs text-rose-600 dark:text-rose-400">{{ __('Tagihan ini hanya diperuntukkan bagi akun klien yang ditunjuk.') }}</p>
                    </div>
                @elseif(!$customTransaction->isPayable())
                    <div class="p-6 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-center space-y-2">
                        @if($customTransaction->isQuotaReached() && $customTransaction->max_uses === 1)
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">{{ __('Tagihan Telah Lunas') }}</span>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('Pembayaran untuk tagihan ini telah selesai diproses.') }}</p>
                        @elseif($customTransaction->isExpired())
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-100 text-rose-700">{{ __('Kedaluwarsa') }}</span>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('Tautan pembayaran ini sudah melewati batas waktu.') }}</p>
                        @else
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-200 text-slate-700">{{ __('Tidak Aktif') }}</span>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('Tautan pembayaran ini sedang dinonaktifkan atau kuotanya telah terpenuhi.') }}</p>
                        @endif
                    </div>
                @else
                    @php
                        $totalAmount = $customTransaction->totalAmount();
                        $userCredit = auth()->check() ? (float) auth()->user()->credit_balance : 0;
                    @endphp
                    <form action="{{ route('custom-payment.process', $customTransaction->code) }}" method="POST" class="space-y-5 pt-4 border-t border-slate-100 dark:border-slate-800"
                          x-data="{
                              useCredit: false,
                              total: @js($totalAmount),
                              credit: @js($userCredit),
                              remaining() {
                                  return this.useCredit ? Math.max(0, this.total - this.credit) : this.total;
                              },
                              formatIdr(v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); }
                          }">
                        @csrf

                        @auth
                            <div class="p-4 rounded-2xl bg-blue-50/70 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/60 flex items-center justify-between gap-4">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">{{ __('Akun Pembayar') }}</span>
                                    <div class="font-bold text-sm text-slate-900 dark:text-white">{{ auth()->user()->name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</div>
                                </div>
                                @if($customTransaction->allow_credit_balance && $userCredit > 0)
                                    <div class="text-right">
                                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">{{ __('Saldo Kredit') }}</span>
                                        <span class="text-sm font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($userCredit, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($customTransaction->allow_credit_balance && $userCredit > 0)
                                <label class="flex items-center justify-between p-4 rounded-2xl border border-slate-200 dark:border-slate-700 cursor-pointer hover:border-blue-500 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="use_credit" value="1" x-model="useCredit" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                        <div>
                                            <div class="text-xs font-black text-slate-900 dark:text-white">{{ __('Gunakan Saldo Kredit') }}</div>
                                            <div class="text-[11px] text-slate-500">{{ __('Potong tagihan menggunakan saldo kredit akun Anda.') }}</div>
                                        </div>
                                    </div>
                                    <span class="text-xs font-black text-blue-600 dark:text-blue-400" x-text="'Bayar: ' + formatIdr(remaining())"></span>
                                </label>
                            @endif

                            @if(empty(auth()->user()->phone))
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Nomor WhatsApp / Telepon (Opsional)') }}</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                                </div>
                            @endif
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Nama Lengkap') }} <span class="text-rose-500">*</span></label>
                                    <input type="text" name="customer_name" required value="{{ old('customer_name') }}" placeholder="{{ __('Nama Anda / Perusahaan') }}" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Email') }} <span class="text-rose-500">*</span></label>
                                    <input type="email" name="customer_email" required value="{{ old('customer_email') }}" placeholder="email@domain.com" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Nomor WhatsApp / Telepon (Opsional)') }}</label>
                                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                            </div>
                        @endauth

                        @if($customTransaction->collect_customer_notes)
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Catatan Pembayaran (Opsional)') }}</label>
                                <textarea name="customer_notes" rows="2" placeholder="{{ __('Catatan tambahan, nama proyek, atau keterangan lain...') }}" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">{{ old('customer_notes') }}</textarea>
                            </div>
                        @endif

                        <x-turnstile-widget action="custom_payment" />

                        <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl transition-all shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 text-base cursor-pointer">
                            <span>{{ __('Bayar Sekarang') }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
