<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Breadcrumbs / Back button -->
            <div class="flex items-center justify-between px-4 sm:px-0">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    {{ __('Back to Users') }}
                </a>
            </div>

            <!-- Profile Summary & Official Documents Grid -->
            <div class="grid lg:grid-cols-3 gap-8">
                
                <!-- Left: Profile Summary -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 p-8 shadow-xl shadow-slate-100/50 dark:shadow-none text-center">
                        <div class="w-24 h-24 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-[2rem] flex items-center justify-center mx-auto text-white text-3xl font-black shadow-lg shadow-blue-500/20">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 dark:text-white mt-6 tracking-tight">{{ $user->name }}</h2>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">{{ $user->email }}</p>
                        
                        <div class="flex justify-center gap-2.5 mt-6">
                            <span class="px-4 py-1.5 rounded-full text-xs font-black tracking-widest uppercase {{ $user->role === 'superadmin' ? 'bg-purple-50 dark:bg-purple-950/50 text-purple-600 dark:text-purple-400 border border-purple-100 dark:border-purple-900/50' : 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/50' }}">
                                {{ __($user->role) }}
                            </span>
                            <span class="px-4 py-1.5 rounded-full text-xs font-black tracking-widest uppercase {{ $user->is_active ? 'bg-green-50 dark:bg-green-950/50 text-green-600 dark:text-green-400 border border-green-100 dark:border-green-900/50' : 'bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 border border-red-100 dark:border-red-900/50' }}">
                                {{ $user->is_active ? __('Active') : __('Inactive') }}
                            </span>
                        </div>

                        <hr class="my-6 border-slate-100 dark:border-slate-700/50">

                        <div class="text-left space-y-4">
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Full Address') }}</label>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-1 leading-relaxed">
                                    {{ $user->address ?: __('Address not filled yet') }}
                                </p>
                            </div>
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Registered At') }}</label>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-1">
                                    {{ $user->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Official Documents (Highly Encrypted Access Control) -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 p-8 md:p-10 shadow-xl shadow-slate-100/50 dark:shadow-none">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Encrypted Official Documents') }}</h3>
                                <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">{{ __('Enterprise Grade Data Protection') }}</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-2xl text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                AES-256 Secured
                            </span>
                        </div>

                        <div class="space-y-6">
                            
                            <!-- KTP / NIK Block -->
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-slate-700/50 relative overflow-hidden">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('KTP (National Identity Number - NIK)') }}</label>
                                        @if($user->allowedToReadDocument('ktp'))
                                            <p class="text-lg font-black text-slate-900 dark:text-white mt-1.5 tracking-wider font-mono">
                                                {{ $user->nik }}
                                            </p>
                                        @else
                                            <p class="text-lg font-black text-slate-400 dark:text-slate-600 mt-1.5 tracking-wider font-mono select-none">
                                                ••••••••••••••••
                                            </p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($user->allowedToReadDocument('ktp'))
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-green-100 dark:border-green-900/30">
                                                🔓 {{ __('Unlocked') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-200/50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-slate-200 dark:border-slate-700">
                                                🔒 {{ __('Locked') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if(!$user->allowedToReadDocument('ktp'))
                                    <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-3 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        {{ __("The user's active services do not require this KTP/NIK document.") }}
                                    </p>
                                @endif
                            </div>

                            <!-- NIB Block -->
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-slate-700/50 relative overflow-hidden">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Business Identification Number (NIB)') }}</label>
                                        @if($user->allowedToReadDocument('nib'))
                                            <p class="text-lg font-black text-slate-900 dark:text-white mt-1.5 tracking-wider font-mono">
                                                {{ $user->nib ?: __('Not filled') }}
                                            </p>
                                        @else
                                            <p class="text-lg font-black text-slate-400 dark:text-slate-600 mt-1.5 tracking-wider font-mono select-none">
                                                ••••••••••••••••
                                            </p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($user->allowedToReadDocument('nib'))
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-green-100 dark:border-green-900/30">
                                                🔓 {{ __('Unlocked') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-200/50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-slate-200 dark:border-slate-700">
                                                🔒 {{ __('Locked') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if(!$user->allowedToReadDocument('nib'))
                                    <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-3 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        {{ __("The user's active services do not require this NIB document.") }}
                                    </p>
                                @endif
                            </div>

                            <!-- NPWP Block -->
                            <div class="p-6 bg-slate-50 dark:bg-slate-900/50 rounded-3xl border border-slate-100 dark:border-slate-700/50 relative overflow-hidden">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Tax Identification Number (NPWP)') }}</label>
                                        @if($user->allowedToReadDocument('npwp'))
                                            <p class="text-lg font-black text-slate-900 dark:text-white mt-1.5 tracking-wider font-mono">
                                                {{ $user->npwp ?: __('Not filled') }}
                                            </p>
                                        @else
                                            <p class="text-lg font-black text-slate-400 dark:text-slate-600 mt-1.5 tracking-wider font-mono select-none">
                                                ••••••••••••••••
                                            </p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($user->allowedToReadDocument('npwp'))
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 dark:bg-green-950/30 text-green-600 dark:text-green-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-green-100 dark:border-green-900/30">
                                                🔓 {{ __('Unlocked') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-200/50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-wider rounded-xl border border-slate-200 dark:border-slate-700">
                                                🔒 {{ __('Locked') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if(!$user->allowedToReadDocument('npwp'))
                                    <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-3 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        {{ __("The user's active services do not require this NPWP document.") }}
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Purchased Services Section -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Active / Purchased Services') }}
                        </h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ locale_num($services->total()) }} {{ __('Services') }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Service Name') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Required Official Documents') }}</th>
                                <th class="px-6 py-4">{{ __('Validity Until') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($services as $service)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5 font-bold text-slate-900 dark:text-white text-sm">
                                        {{ $service->name }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $service->pivot->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800' }}">
                                            {{ __($service->pivot->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-slate-500 dark:text-slate-400">
                                        <div class="flex flex-wrap gap-1.5">
                                            @if ($service->required_documents && count($service->required_documents) > 0)
                                                @foreach ($service->required_documents as $doc)
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[9px] font-black tracking-widest uppercase bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800">
                                                        {{ __($doc === 'address' ? 'Company/Personal Address' : strtoupper($doc)) }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-xs text-slate-400 italic">{{ __('None') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-sm font-semibold text-slate-600 dark:text-slate-300">
                                        {{ $service->pivot->active_until ? \Carbon\Carbon::parse($service->pivot->active_until)->format('d M Y, H:i') : __('Forever') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4">
                                                    </path>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                {{ __('No services purchased yet.') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ __('Showing') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->total()) }}</span>
                        {{ __('services') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $services->links() }}
                    </div>
                </div>
            </div>

            <!-- Recent Transactions Section -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Last Transactions') }}
                        </h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ locale_num($transactions->total()) }} {{ __('Transactions') }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Order ID') }}</th>
                                <th class="px-6 py-4">{{ __('Total') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($transactions as $tx)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td
                                        class="px-6 py-5 font-mono text-xs font-bold text-slate-900 dark:text-white">
                                        {{ $tx->order_id }}
                                    </td>
                                    <td class="px-6 py-5 text-sm font-black text-slate-900 dark:text-white">
                                        Rp {{ number_format($tx->total, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-5">
                                        @php
                                            $txStatus = $tx->status ?? 'pending';
                                            $statusColor = match ($txStatus) {
                                                'paid', 'success' =>
                                                    'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
                                                'pending' =>
                                                    'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                                                default =>
                                                    'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $statusColor }}">
                                            {{ __($txStatus) }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-5 text-right text-xs font-medium text-slate-500 dark:text-slate-400">
                                        {{ $tx->created_at->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                {{ __('No transaction history yet.') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ __('Showing') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($transactions->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($transactions->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($transactions->total()) }}</span>
                        {{ __('transactions') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $transactions->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
