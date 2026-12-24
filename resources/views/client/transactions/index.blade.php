<x-app-layout>
    <x-slot name="header">
        {{ __('Transactions & Billing') }}
    </x-slot>

    <div class="space-y-8">
        @if(!empty($assignedCustomBills) && $assignedCustomBills->isNotEmpty())
            <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-blue-200 dark:border-blue-800/60 shadow-xl shadow-blue-900/5">
                <div class="p-6 md:p-8 border-b border-blue-100 dark:border-blue-900/40 bg-blue-50/50 dark:bg-blue-950/30 flex items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">{{ __('Tagihan Khusus untuk Anda') }}</span>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white mt-0.5">{{ __('Pembayaran Custom Menunggu') }}</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-black bg-blue-600 text-white">{{ $assignedCustomBills->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    @foreach($assignedCustomBills as $bill)
                        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $bill->title }}</span>
                                    <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">#{{ $bill->code }}</span>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $bill->categoryLabel() }} @if($bill->expires_at) • {{ __('Berlaku hingga') }} {{ $bill->expires_at->format('d M Y, H:i') }} @endif</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <span class="text-lg font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($bill->totalAmount(), 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('custom-payment.show', $bill->code) }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider transition-all">
                                    {{ __('Bayar Tagihan') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Billing Records') }}</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Invoice History') }}</h3>
                    <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-0.5">{{ __('List of all transactions you have made at Neura Cakrawira Solusi.') }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($myTransactions->total()) }} {{ __('Invoices') }}
                    </span>
                    <x-table-search 
                        :action="route('client.transactions.index')" 
                        :placeholder="__('Search transactions...')" 
                    />
                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'ledger-explanation')" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                        <span>{{ __('Secured by Ledger Chain') }}</span>
                    </button>
                </div>
            </div>

            @if($myTransactions->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('No transactions found.') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1">{{ __('You haven\'t made any transactions yet.') }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Order ID') }}</th>
                                <th class="px-6 py-4">{{ __('Amount') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Date') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($myTransactions as $trx)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="text-xs font-mono font-black text-slate-700 dark:text-slate-300 uppercase tracking-tight">{{ $trx->order_id }}</div>
                                    </td>
                                    <td class="px-6 py-5 font-black text-slate-900 dark:text-white text-base tracking-tight">
                                        Rp {{ number_format($trx->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($trx->status == 'paid')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                {{ __('Paid') }}
                                            </span>
                                        @elseif($trx->status == 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                {{ __('Unpaid') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                {{ __($trx->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-xs text-slate-500 dark:text-slate-400 font-bold">
                                        {{ $trx->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex justify-end gap-2">
                                            @if($trx->status == 'pending')
                                                <a href="{{ route('client.checkout.repay', $trx->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-indigo-600 text-white hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-600/20 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                    <span>{{ __('Pay') }}</span>
                                                </a>
                                            @elseif($trx->status == 'paid')
                                                <a href="{{ route('client.transactions.receipt', $trx->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-indigo-50 dark:hover:bg-indigo-950/50 hover:text-indigo-600 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-600 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    <span>{{ __('Receipt') }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Pagination Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                    {{ __('Showing') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myTransactions->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myTransactions->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myTransactions->total()) }}</span>
                    {{ __('transactions') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $myTransactions->links() }}
                </div>
            </div>
        </div>
    </div>

    <x-premium-modal name="ledger-explanation" :title="__('Ledger Chain Security')" maxWidth="lg">
        <x-slot name="icon">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
        </x-slot>
        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed font-medium">
            {{ __('Ledger Chain is a blockchain-inspired hashing system that prevents balance tampering by securing every transaction record with a unique cryptographic hash linked to the previous record.') }}
        </p>
        <x-slot name="footer">
            <button x-on:click="show = false" class="px-8 py-4 bg-slate-900 dark:bg-blue-600 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-blue-600 transition-all">
                {{ __('Dismiss') }}
            </button>
        </x-slot>
    </x-premium-modal>
</x-app-layout>
