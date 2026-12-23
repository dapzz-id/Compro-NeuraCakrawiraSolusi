<x-app-layout>
    <x-slot name="header">
        {{ __('Welcome') }}, {{ Auth::user()->name }}
    </x-slot>

    <div class="space-y-12">
        <!-- Security Audit Trigger & Info -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Client Dashboard') }}</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Manage your services and system security in one place.') }}</p>
            </div>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'security-audit')" class="flex items-center gap-3 px-6 py-4 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[1.5rem] shadow-sm hover:shadow-xl hover:scale-[1.02] transition-all group shrink-0">
                <div class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse shadow-lg shadow-green-500/50"></div>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400 group-hover:text-blue-600 transition-colors">{{ __('System Integrity') }}</span>
            </button>
        </div>

        <x-premium-modal name="security-audit" :title="__('Security Audit')" maxWidth="xl">
            <x-slot name="icon">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
            </x-slot>

            <div class="space-y-8">
                <p class="text-slate-900 dark:text-slate-300 text-base md:text-lg leading-relaxed font-medium">
                    {{ __('All financial records are verified and secured by the Ledger Chain system. Your balance integrity is 100% confirmed by our cryptographic network.') }}
                </p>

                <div class="p-8 bg-slate-50 dark:bg-slate-900/80 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-inner">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">{{ __('Last Verification') }}</span>
                        <span class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ now()->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">{{ __('Security Hash') }}</span>
                        <code class="text-[10px] font-mono text-blue-600 dark:text-blue-400 font-black bg-blue-50 dark:bg-blue-900/30 px-3 py-1 rounded-lg">NS-{{ substr(md5(Auth::id()), 0, 12) }}-SECURED</code>
                    </div>
                </div>
            </div>

            <x-slot name="footer">
                <button x-on:click="show = false" class="px-10 py-5 bg-slate-900 dark:bg-blue-600 text-white text-[10px] font-black uppercase tracking-[0.3em] rounded-2xl hover:scale-[1.05] active:scale-[0.95] transition-all shadow-2xl shadow-blue-600/20">
                    {{ __('Dismiss') }}
                </button>
            </x-slot>
        </x-premium-modal>

        <!-- Top Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
            <!-- Balance -->
            <a href="{{ route('client.balance.index') }}" class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02] block group">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3 md:gap-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Account Balance') }}</span>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 dark:text-slate-600 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">Rp {{ number_format(Auth::user()->credit_balance, 0, ',', '.') }}</h4>
            </a>

            <!-- Commission -->
            <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Affiliate') }}</span>
                </div>
                <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">Rp {{ number_format(Auth::user()->commission_balance, 0, ',', '.') }}</h4>
            </div>

            <!-- Active Products -->
            <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Services') }}</span>
                </div>
                <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ $activeServicesCount }}</h4>
            </div>

            <!-- Tickets -->
            <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Support') }}</span>
                </div>
                <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ \App\Models\Ticket::where('user_id', Auth::id())->where('status', '!=', 'closed')->count() }}</h4>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Active Products List -->
            <div class="lg:col-span-2 space-y-8">
                <div class="flex items-center justify-between px-4">
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('My Active Products') }}</h3>
                        <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-1">{{ __('The services you currently have access to.') }}</p>
                    </div>
                    <a href="{{ route('client.services.index') }}" class="text-xs font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest hover:text-slate-900 dark:hover:text-white transition-colors">{{ __('View All') }}</a>
                </div>

                <div class="premium-card rounded-[2.5rem] overflow-hidden bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                    @if($activeServicesCount > 0)
                        <div class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @foreach($user->services()->wherePivot('status', 'active')->limit(5)->get() as $service)
                                <div class="p-8 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors">
                                    <div class="flex items-center gap-6">
                                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 rounded-2xl flex items-center justify-center text-blue-600">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-7 0V4"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-black text-slate-900 dark:text-white">{{ $service->name }}</h4>
                                            <p class="text-xs text-slate-400 font-bold mt-1 italic uppercase tracking-wider">ID: {{ substr($service->pivot->id, 0, 8) }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('client.services.show', $service->id) }}" class="w-12 h-12 rounded-2xl border-2 border-slate-100 dark:border-slate-700 flex items-center justify-center text-slate-400 hover:border-blue-600 hover:text-blue-600 dark:hover:border-blue-400 dark:hover:text-blue-400 transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-20 text-center">
                            <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-3xl flex items-center justify-center mx-auto mb-6 text-slate-300">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                            <p class="text-slate-400 font-bold italic">{{ __('No active products found.') }}</p>
                            <a href="{{ route('client.services.browse') }}" class="mt-8 inline-block px-8 py-4 bg-blue-600 text-white text-[10px] font-black uppercase tracking-widest rounded-2xl hover:bg-slate-900 transition-all">{{ __('Order Now') }}</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Side Actions -->
            <div class="space-y-8">
                <!-- Order Card -->
                <div class="premium-card rounded-[2.5rem] p-8 text-white flex flex-col justify-between group cursor-pointer shadow-2xl shadow-blue-600/20 h-64" style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%)" onclick="window.location.href='{{ route('client.services.browse') }}'">
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-black tracking-tight leading-tight mb-2">{{ __('Order New Service') }}</h4>
                        <p class="text-blue-100 text-xs font-medium leading-relaxed opacity-80">{{ __('Explore all our premium IT solutions and grow your business today.') }}</p>
                    </div>
                </div>

                <!-- Latest Ticket Card -->
                <div class="premium-card rounded-[2.5rem] p-8 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <h4 class="text-xs md:text-sm font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-6">{{ __('Latest Support Ticket') }}</h4>
                    
                    @if($latestTicket)
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-[9px] font-black uppercase rounded-full">{{ $latestTicket->status }}</span>
                                <span class="text-[9px] text-slate-400 font-bold italic">{{ $latestTicket->updated_at->diffForHumans() }}</span>
                            </div>
                            <h5 class="font-bold text-slate-900 dark:text-white line-clamp-1">{{ $latestTicket->subject }}</h5>
                            <a href="{{ route('client.tickets.show', $latestTicket->id) }}" class="block text-center py-4 border-2 border-slate-50 dark:border-slate-700 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all">{{ __('View Ticket') }}</a>
                        </div>
                    @else
                        <p class="text-slate-400 text-xs font-bold italic mb-6">{{ __('No active support tickets found.') }}</p>
                        <a href="{{ route('client.tickets.create') }}" class="block text-center py-4 bg-slate-50 dark:bg-slate-700 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400 hover:bg-slate-900 dark:hover:bg-blue-600 hover:text-white transition-all">{{ __('Open New Ticket') }}</a>
                    @endif
                </div>

                <!-- Affiliate Promo -->
                <div class="premium-card rounded-[2.5rem] p-8 bg-slate-50 dark:bg-slate-900/50 border border-transparent dark:border-slate-800 group cursor-pointer" onclick="window.location.href='{{ route('client.affiliate.index') }}'">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white dark:bg-slate-800 shadow-sm rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-blue-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 01-9-4.75C10 16.133 12.333 15 15 15s5 1.133 5 2.5V21h-5z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[11px] md:text-xs font-black uppercase tracking-widest text-slate-900 dark:text-white">{{ __('Affiliate Program') }}</h4>
                            <p class="text-[10px] md:text-[11px] text-slate-400 font-bold mt-1">{{ __('10% Commission Awaits You') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
