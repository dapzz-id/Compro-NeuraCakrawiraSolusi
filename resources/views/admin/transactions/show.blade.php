<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex items-center justify-between px-4 sm:px-0">
                <a href="{{ route('admin.transactions.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="text-sm font-bold">{{ __('Back to Transactions') }}</span>
                </a>
            </div>

            <!-- Transaction Detail Card -->
            <div class="premium-card bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden">
                <div class="p-8 md:p-12 border-b border-slate-100 dark:border-slate-700">
                    <div class="flex flex-col md:flex-row justify-between gap-6">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Transaction Detail') }}</span>
                            <h3 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white mt-1">#{{ $transaction->id }}</h3>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Status') }}</span>
                            <div class="mt-1">
                                <span class="text-xs font-black uppercase tracking-widest px-3 py-1.5 rounded-full @if($transaction->status==='paid') bg-green-100 text-green-700 @elseif($transaction->status==='pending') bg-amber-100 text-amber-700 @else bg-slate-100 text-slate-600 @endif">
                                    {{ $transaction->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8 md:p-12 grid grid-cols-1 md:grid-cols-2 gap-8 border-b border-slate-100 dark:border-slate-700">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('User Information') }}</span>
                        <div class="mt-2 space-y-1">
                            <h4 class="font-bold text-slate-900 dark:text-white">{{ $transaction->payerName() }}</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $transaction->payerEmail() }}</p>
                            @if($transaction->customer_phone)
                                <p class="text-xs text-slate-400">{{ $transaction->customer_phone }}</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Date & Time') }}</span>
                        <div class="mt-2 space-y-1">
                            <h4 class="font-bold text-slate-900 dark:text-white">{{ $transaction->created_at->format('d F Y') }}</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $transaction->created_at->format('H:i:s') }}</p>
                            @if($transaction->customTransaction)
                                <a href="{{ route('admin.custom-transactions.show', $transaction->customTransaction) }}" class="inline-block text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline mt-1">
                                    {{ __('Custom Link:') }} {{ $transaction->customTransaction->title }} &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                    @if($transaction->customer_notes)
                        <div class="md:col-span-2 p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-1">{{ __('Catatan Pembayar') }}</span>
                            <p class="text-sm text-slate-700 dark:text-slate-300">{{ $transaction->customer_notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Items -->
                <div class="p-8 md:p-12">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Purchased Items') }}</span>
                    <div class="mt-4 space-y-4">
                        @forelse($transaction->items as $item)
                            <div class="flex justify-between items-center p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl">
                                <div>
                                    <h5 class="font-bold text-slate-800 dark:text-slate-200">{{ $item->custom_name ?? $item->service->name ?? 'Service' }}</h5>
                                    @if($item->custom_description)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->custom_description }}</p>
                                    @endif
                                    <p class="text-xs text-slate-400">Qty: {{ $item->quantity ?? 1 }}</p>
                                </div>
                                <span class="font-black text-slate-900 dark:text-white">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                        @empty
                            <p class="text-slate-400 italic text-sm">{{ __('No items found.') }}</p>
                        @endforelse
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-700 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-500">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->ppn > 0)
                            <div class="flex justify-between text-slate-500">
                                <span>{{ __('VAT (11%)') }}</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($transaction->ppn, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($transaction->credit_used > 0)
                            <div class="flex justify-between text-slate-500">
                                <span>{{ __('Credit Used') }}</span>
                                <span class="font-bold text-emerald-600">- Rp {{ number_format($transaction->credit_used, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="pt-3 flex justify-between items-center">
                            <span class="text-lg font-black text-slate-900 dark:text-white">{{ __('Total Amount') }}</span>
                            <span class="text-2xl font-black text-blue-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
