<x-app-layout>
    <x-slot name="header">
        {{ __('My Services') }}
    </x-slot>

    <div class="space-y-8">
        <!-- Top Action Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('My Services') }}</h3>
                <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-1">{{ __('Manage and access your purchased cloud services and instances.') }}</p>
            </div>
            <a href="{{ route('client.services.browse') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-600/25 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('Order New Service') }}</span>
            </a>
        </div>

        <!-- Table Card -->
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Active Subscriptions') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('My Active Products') }}</h4>
                    <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-0.5">{{ __('Use the access details below to start using your services.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($myAccounts->total()) }} {{ __('Products') }}
                    </span>
                    <x-table-search 
                        :action="route('client.services.index')" 
                        :placeholder="__('Search products...')" 
                    />
                </div>
            </div>
            
            @if($myAccounts->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('No active products found.') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1 max-w-sm mx-auto">{{ __('You don\'t have any active service accounts yet. Browse our catalog to get started.') }}</p>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('client.services.browse') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 text-xs font-black uppercase tracking-widest hover:bg-indigo-100 dark:hover:bg-indigo-900/60 border border-indigo-200 dark:border-indigo-800 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>{{ __('Browse Services') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[760px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Product / Service') }}</th>
                                <th class="px-6 py-4">{{ __('Username') }}</th>
                                <th class="px-6 py-4">{{ __('Password') }}</th>
                                <th class="px-6 py-4 text-center">{{ __('Validity Period') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($myAccounts as $akun)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 dark:text-white text-base group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ __($akun->service->name) }}</div>
                                        <div class="mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800/60">
                                                {{ __($akun->servicePlan->name) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <code class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-900/70 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300">{{ $akun->username }}</code>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <code id="pwd-{{ $akun->id }}" class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-900/70 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 tracking-[0.2em]">••••••••</code>
                                            <button type="button" onclick="togglePassword('{{ $akun->id }}', '{{ $akun->password }}')" class="p-1.5 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" title="{{ __('Show / Hide Password') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $akun->active_until->format('d M Y') }}</div>
                                        <div class="text-[10px] text-slate-400 dark:text-slate-500 font-bold mt-0.5">{{ $akun->active_until->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        @if($akun->status == 'active')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                {{ __($akun->status) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                {{ __($akun->status) }}
                                            </span>
                                        @endif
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
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myAccounts->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myAccounts->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($myAccounts->total()) }}</span>
                    {{ __('services') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $myAccounts->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id, realPwd) {
            const el = document.getElementById('pwd-' + id);
            if (el.innerText === '••••••••') {
                el.innerText = realPwd;
                el.classList.remove('tracking-[0.2em]', 'text-slate-500', 'dark:text-slate-400');
                el.classList.add('text-indigo-600', 'dark:text-indigo-400');
            } else {
                el.innerText = '••••••••';
                el.classList.add('tracking-[0.2em]', 'text-slate-500', 'dark:text-slate-400');
                el.classList.remove('text-indigo-600', 'dark:text-indigo-400');
            }
        }
    </script>
</x-app-layout>
