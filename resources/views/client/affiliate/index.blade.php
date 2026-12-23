<x-app-layout>
    <x-slot name="header">
        {{ __('Affiliate Program') }}
    </x-slot>

    <div class="space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Referral Stats --}}
            <div class="lg:col-span-2 premium-card rounded-3xl p-8 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none border-l-8 border-l-teal-500">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 01-9-4.75C10 16.133 12.333 15 15 15s5 1.133 5 2.5V21h-5z"></path></svg>
                            {{ __('Get More Benefits') }}
                        </h3>
                        <p class="text-slate-500 dark:text-slate-400 text-xs font-medium mt-1 italic">{{ __('Earn 10% commission every time your friends pay for Neura services.') }}</p>
                    </div>
                </div>

                <div class="bg-slate-50 dark:bg-slate-900/50 p-5 md:p-6 rounded-2xl border border-slate-100 dark:border-slate-700 mb-8">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block mb-3">{{ __('Your Referral Link') }}</span>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
                        <code id="ref-link" class="text-[10px] md:text-sm font-bold text-indigo-600 dark:text-indigo-400 flex-grow break-all p-3 rounded-xl border border-slate-100 dark:border-slate-700 sm:border-none sm:p-0">{{ url('/register?ref=' . $user->referral_code) }}</code>
                        <button onclick="copyToClipboard()" class="px-6 py-3 sm:py-2.5 bg-slate-900 dark:bg-indigo-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-indigo-600 dark:hover:bg-indigo-700 transition-all shadow-lg shadow-slate-900/20 dark:shadow-none">
                            {{ __('Copy Link') }}
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 md:gap-8">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block mb-1">{{ __('Affiliate Balance') }}</span>
                        <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">Rp {{ number_format($user->commission_balance, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block mb-1">{{ __('Registered Friends') }}</span>
                        <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ locale_num($referrals->count()) }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block mb-1">{{ __('Active Services') }}</span>
                        <span class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ locale_num($referralServices->total()) }}</span>
                    </div>
                </div>
            </div>

            {{-- Action Card: Convert/Withdraw --}}
            <div class="premium-card p-8 rounded-3xl bg-slate-900 dark:bg-indigo-600 text-white flex flex-col justify-between shadow-2xl shadow-slate-900/20 dark:shadow-indigo-600/20">
                <div>
                    <h4 class="text-lg font-bold mb-4">{{ __('Manage Commission') }}</h4>
                    <p class="text-slate-400 dark:text-indigo-100 text-xs leading-relaxed mb-8">{{ __('Transfer your commission to Account Balance or withdraw it to your Bank account.') }}</p>
                </div>

                <div class="space-y-4">
                    <form action="{{ route('client.affiliate.convert') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-4 bg-indigo-600 dark:bg-slate-900 text-white font-black rounded-2xl hover:bg-indigo-700 dark:hover:bg-slate-800 transition-all text-[10px] uppercase tracking-widest shadow-lg shadow-indigo-600/20 dark:shadow-none">
                            {{ __('Convert to Account Balance') }}
                        </button>
                        <p class="text-[9px] text-slate-400 dark:text-indigo-200 text-center mt-2 italic font-bold">{{ __('Flat Fee') }}: Rp 10.000</p>
                    </form>

                    <button onclick="openWithdrawModal()" class="w-full py-4 bg-white text-slate-900 font-black rounded-2xl hover:bg-slate-100 transition-all text-[10px] uppercase tracking-widest">
                        {{ __('Withdraw Balance') }}
                    </button>
                    <p class="text-[9px] text-slate-400 dark:text-indigo-200 text-center mt-2 italic font-bold">Min: Rp 500.000 | {{ __('Fee') }}: 2% + Rp 5rb</p>
                </div>
            </div>
        </div>

        {{-- Referral Services Purchase History --}}
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Affiliate Activity') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Referral Purchase History') }}</h4>
                    <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-0.5">{{ __('Services purchased or renewed via your affiliate link.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($referralServices->total()) }} {{ __('Services') }}
                    </span>
                </div>
            </div>

            @if($referralServices->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('No referral services found') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1">{{ __('Share your affiliate link to start earning commissions!') }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[760px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Client') }}</th>
                                <th class="px-6 py-4">{{ __('Service') }}</th>
                                <th class="px-6 py-4">{{ __('Package') }}</th>
                                <th class="px-6 py-4">{{ __('Transactions') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Active Until') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($referralServices as $akunService)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $akunService->user->name }}</div>
                                        <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $akunService->user->email }}</div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $akunService->service->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @php $plan = $akunService->servicePlan; @endphp
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $plan->name ?? '-' }}</div>
                                        @if($plan)
                                            <div class="text-[10px] font-bold text-slate-400 dark:text-slate-500 mt-0.5">{{ $plan->duration_months }} {{ __('month(s)') }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @php $txCount = $akunService->transactions->count(); @endphp
                                        <div class="flex items-center gap-2">
                                            <span class="font-black text-slate-900 dark:text-white">{{ $txCount }}</span>
                                            @if($txCount <= 1)
                                                <span class="px-2 py-0.5 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800 rounded-full text-[9px] font-black uppercase">{{ __('New') }}</span>
                                            @else
                                                <span class="px-2 py-0.5 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 rounded-full text-[9px] font-black uppercase">{{ __('Renewed') }} ×{{ $txCount - 1 }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($akunService->status === 'active')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                {{ __('Active') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                {{ __('Expired') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-right text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $akunService->active_until?->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                    {{ __('Showing') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($referralServices->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($referralServices->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($referralServices->total()) }}</span>
                    {{ __('services') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $referralServices->links() }}
                </div>
            </div>
        </div>

        {{-- Commission Ledger History --}}
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Ledger Chain Records') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Commission History') }}</h4>
                    <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-0.5">{{ __('All incoming and outgoing commission transactions secured cryptographically.') }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($ledgers->total()) }} {{ __('Transactions') }}
                    </span>
                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'ledger-explanation')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                        <span>{{ __('Secured by Ledger Chain') }}</span>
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
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('No commission history found.') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1">{{ __('Transactions involving your commissions will appear here.') }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Description') }}</th>
                                <th class="px-6 py-4">{{ __('Amount') }}</th>
                                <th class="px-6 py-4 hidden md:table-cell">{{ __('Security Hash') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Date') }}</th>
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
                                    <td class="px-6 py-5 hidden md:table-cell">
                                        <code class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-900/70 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 break-all">{{ substr($ledger->hash, 0, 24) }}...</code>
                                    </td>
                                    <td class="px-6 py-5 text-right text-xs text-slate-500 dark:text-slate-400 font-bold whitespace-nowrap">
                                        {{ $ledger->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex flex-col sm:flex-row items-center justify-between gap-4">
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

        {{-- Withdrawal Modal --}}
        <div id="withdraw-modal" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[100] hidden items-center justify-center p-4">
            <div class="bg-white dark:bg-slate-800 rounded-3xl w-full max-w-lg p-8 md:p-10 relative border border-slate-200 dark:border-slate-700 shadow-2xl">
                <button onclick="closeWithdrawModal()" class="absolute top-6 right-6 text-slate-400 hover:text-slate-900 dark:hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <h3 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ __('Withdrawal') }}</h3>
                <p class="text-slate-500 dark:text-slate-400 text-xs font-medium mb-8">{{ __('Funds will be sent automatically through the Midtrans IRIS system.') }}</p>

                <form action="{{ route('client.affiliate.withdraw') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block ml-1 mb-2">{{ __('Withdrawal Amount') }}</label>
                        <input type="number" name="amount" required min="500000" placeholder="Rp 500.000" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-600/10 transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block ml-1 mb-2">{{ __('Bank Name') }}</label>
                            <input type="text" name="bank_name" required placeholder="BCA / Mandiri" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-600/10 transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block ml-1 mb-2">{{ __('Account Number') }}</label>
                            <input type="text" name="account_number" required placeholder="12345678" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-600/10 transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 block ml-1 mb-2">{{ __('Account Owner Name') }}</label>
                        <input type="text" name="account_name" required placeholder="{{ __('According to Passbook') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-indigo-600/10 transition-all">
                    </div>

                    <div class="bg-indigo-50 dark:bg-indigo-950/40 p-5 rounded-2xl border border-indigo-100 dark:border-indigo-900/40">
                        <div class="flex justify-between text-xs font-bold text-slate-500 dark:text-slate-400 mb-2">
                            <span>{{ __('Service Fee') }} (2%)</span><span id="fee-service">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-xs font-bold text-slate-500 dark:text-slate-400 mb-2">
                            <span>{{ __('Midtrans Admin Fee') }}</span><span>Rp 5.000</span>
                        </div>
                        <div class="flex justify-between text-sm font-black text-indigo-600 dark:text-indigo-400 pt-2 border-t border-indigo-200 dark:border-indigo-800">
                            <span>{{ __('Total Received') }}</span><span id="net-total">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-600/20">
                        {{ __('Process Withdrawal') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function copyToClipboard() {
            const text = document.getElementById('ref-link').innerText;
            navigator.clipboard.writeText(text).then(() => {
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'copy-success' }));
            });
        }

        function openWithdrawModal() {
            document.getElementById('withdraw-modal').classList.remove('hidden');
            document.getElementById('withdraw-modal').classList.add('flex');
        }

        function closeWithdrawModal() {
            document.getElementById('withdraw-modal').classList.add('hidden');
            document.getElementById('withdraw-modal').classList.remove('flex');
        }

        document.querySelector('input[name="amount"]').addEventListener('input', function(e) {
            const val = parseInt(e.target.value) || 0;
            const feeService = val * 0.02;
            const feeMidtrans = 5000;
            const net = val - feeService - feeMidtrans;
            document.getElementById('fee-service').innerText = 'Rp ' + feeService.toLocaleString('id-ID');
            document.getElementById('net-total').innerText = 'Rp ' + (net > 0 ? net.toLocaleString('id-ID') : 0);
        });
    </script>

    <x-premium-modal name="ledger-explanation" :title="__('Ledger Chain Security')" maxWidth="lg">
        <x-slot name="icon">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
        </x-slot>
        <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed font-medium">
            {{ __('Ledger Chain is a blockchain-inspired hashing system that prevents balance tampering by securing every transaction record with a unique cryptographic hash linked to the previous record.') }}
        </p>
        <x-slot name="footer">
            <button x-on:click="show = false" class="px-8 py-4 bg-slate-900 dark:bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-indigo-600 transition-all">
                {{ __('Dismiss') }}
            </button>
        </x-slot>
    </x-premium-modal>

    <x-premium-modal name="copy-success" :title="__('Link Copied!')" maxWidth="sm">
        <x-slot name="icon">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </x-slot>
        <p class="text-slate-500 dark:text-slate-400 text-sm text-center font-medium">{{ __('Referral link copied successfully!') }}</p>
        <x-slot name="footer">
            <button x-on:click="show = false" class="w-full py-4 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-indigo-700 transition-all">
                {{ __('Awesome') }}
            </button>
        </x-slot>
    </x-premium-modal>
</x-app-layout>
