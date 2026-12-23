<x-app-layout>
    <x-slot name="header">
        {{ __('Tambah Dana / Top-up Saldo') }}
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">
        <div class="premium-card bg-white dark:bg-slate-800 p-8 md:p-10 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center border border-indigo-200 dark:border-indigo-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Deposit Saldo') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">{{ __('Saldo ini dapat digunakan untuk membayar semua layanan Neura.') }}</p>
                </div>
            </div>

            @if(session('error'))
                <div class="mb-8 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl text-red-600 dark:text-red-400 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('client.balance.store') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-4">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block ml-1">{{ __('Pilih atau Masukkan Nominal') }}</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
                        @foreach([50000, 100000, 250000, 500000, 1000000, 2500000] as $preset)
                            <button type="button" onclick="setAmount({{ $preset }})" class="py-4 border border-slate-200 dark:border-slate-700 rounded-2xl font-bold text-slate-600 dark:text-slate-300 hover:border-indigo-600 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/30 transition-all text-sm">
                                Rp {{ number_format($preset, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                    
                    <div class="relative group">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-lg group-focus-within:text-indigo-600">Rp</span>
                        <input type="number" id="amount" name="amount" required min="10000" placeholder="0" class="w-full pl-16 pr-8 py-5 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl font-black text-2xl text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-600/10 transition-all">
                    </div>
                    <p class="text-[10px] text-slate-400 dark:text-slate-500 font-bold uppercase tracking-widest ml-1 italic">{{ __('Minimal deposit adalah Rp 10.000') }}</p>
                </div>

                {{-- Anti-Bot Cloudflare Turnstile Verification with Spin State --}}
                <x-turnstile-widget action="topup" />

                <button type="submit" id="topup-submit-btn" class="w-full py-5 bg-indigo-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-600/20">
                    {{ __('Proses Deposit') }}
                </button>
            </form>
        </div>

        @php
            $ledgers = $ledgers ?? \App\Models\Ledger::where('user_id', auth()->id())->where('type', 'credit')->latest()->paginate(10, ['*'], 'ledger_page')->withQueryString();
        @endphp

        <!-- Table Card -->
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Mutasi Saldo') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Riwayat Mutasi Saldo Akun') }}</h4>
                    <p class="text-xs font-bold text-slate-400 dark:text-slate-500 mt-0.5">{{ __('Catatan transaksi saldo yang terverifikasi secara kriptografis.') }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($ledgers->total()) }} {{ __('Catatan') }}
                    </span>
                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'ledger-explanation')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                        <span>{{ __('Ledger Chain') }}</span>
                    </button>
                </div>
            </div>

            @if($ledgers->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('Belum ada mutasi saldo') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1">{{ __('Riwayat mutasi saldo akun Anda akan ditampilkan di sini.') }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[640px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Deskripsi') }}</th>
                                <th class="px-6 py-4">{{ __('Nominal') }}</th>
                                <th class="px-6 py-4">{{ __('Hash Keamanan') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Tanggal') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($ledgers as $ledger)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $ledger->description }}</div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black {{ $ledger->amount > 0 ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800' }}">
                                            {{ $ledger->amount > 0 ? '+' : '' }} Rp {{ number_format($ledger->amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <code class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-900/70 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400">{{ substr($ledger->hash, 0, 16) }}...</code>
                                    </td>
                                    <td class="px-6 py-5 text-right text-xs text-slate-500 dark:text-slate-400 font-bold">
                                        {{ $ledger->created_at->format('d/m/Y H:i') }}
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
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($ledgers->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($ledgers->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($ledgers->total()) }}</span>
                    {{ __('records') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $ledgers->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function setAmount(val) {
            document.getElementById('amount').value = val;
        }
    </script>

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
