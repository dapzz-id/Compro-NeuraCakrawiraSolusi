<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Superadmin Control Center') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Overview of all system activities, users, and services.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.careers.index') }}" class="px-6 py-3.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                        {{ __('Manage Careers') }}
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        {{ __('New Service') }}
                    </a>
                </div>
            </div>

            <!-- Top Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
                <!-- Total Users -->
                <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                    <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Total Clients') }}</span>
                    </div>
                    <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ locale_num($totalClients) }}</h4>
                </div>

                <!-- Total Revenue -->
                <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                    <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Total Revenue') }}</span>
                    </div>
                    <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                </div>

                <!-- Active Products -->
                <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                    <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Active Services') }}</span>
                    </div>
                    <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ locale_num($activeServices) }}</h4>
                </div>

                <!-- Pending Tickets -->
                <div class="premium-card p-5 md:p-8 rounded-[2rem] md:rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all hover:scale-[1.02]">
                    <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-xl md:rounded-2xl flex items-center justify-center">
                            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span class="text-[10px] md:text-[12px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Pending Tickets') }}</span>
                    </div>
                    <h4 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ locale_num($openTickets) }}</h4>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Revenue Chart -->
                <div class="premium-card p-6 md:p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Revenue Growth') }}</h4>
                            <p class="text-slate-400 text-xs font-bold">{{ __('Last 12 Months') }}</p>
                        </div>
                    </div>
                    <div class="h-80">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- User Growth Chart -->
                <div class="premium-card p-6 md:p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('User Acquisition') }}</h4>
                            <p class="text-slate-400 text-xs font-bold">{{ __('New Clients per Month') }}</p>
                        </div>
                    </div>
                    <div class="h-80">
                        <canvas id="userGrowthChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Reports Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Top Services -->
                <div class="lg:col-span-2 premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                    <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Analytics Overview') }}</span>
                            </div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Top Performing Services') }}</h4>
                            <p class="text-slate-400 text-xs font-bold mt-0.5">{{ __('Based on revenue generated') }}</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                    <th class="px-6 py-4">{{ __('Service') }}</th>
                                    <th class="px-6 py-4 text-center">{{ __('Sales') }}</th>
                                    <th class="px-6 py-4 text-right">{{ __('Revenue') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                                @forelse($topServices as $service)
                                    <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                        <td class="px-6 py-4 font-bold text-slate-800 dark:text-slate-200 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                            {{ $service->name }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                                {{ locale_num($service->sales) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-black text-slate-900 dark:text-white">
                                            Rp {{ number_format($service->revenue, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-14 md:py-16 text-center text-slate-400">
                                            <div class="flex flex-col items-center justify-center py-4">
                                                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800/80 flex items-center justify-center text-slate-400 mb-3 shadow-inner">
                                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                    </svg>
                                                </div>
                                                <p class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ __('No sales data yet.') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Transaction Status Breakdown -->
                <div class="premium-card p-6 md:p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Order Status') }}</h4>
                            <p class="text-slate-400 text-xs font-bold">{{ __('Breakdown of all transactions') }}</p>
                        </div>
                    </div>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="txStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Transactions -->
                <div class="premium-card p-6 md:p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Recent Transactions') }}</h4>
                            <p class="text-slate-400 text-xs font-bold">{{ __('Latest financial activities') }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentTx as $tx)
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-slate-200 dark:bg-slate-700 rounded-full flex items-center justify-center text-xs font-black text-slate-600 dark:text-slate-300">
                                        {{ substr($tx->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $tx->user->name ?? 'Unknown' }}</h5>
                                        <p class="text-[10px] text-slate-400">{{ $tx->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-black text-slate-900 dark:text-white">Rp {{ number_format($tx->total, 0, ',', '.') }}</span>
                                    <div class="text-[9px] font-black uppercase tracking-widest @if($tx->status==='paid') text-green-500 @elseif($tx->status==='pending') text-amber-500 @else text-slate-500 @endif">
                                        {{ __($tx->status) }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-slate-400 italic text-sm">{{ __('No transactions yet.') }}</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Tickets -->
                <div class="premium-card p-6 md:p-8 rounded-[2rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Recent Support Tickets') }}</h4>
                            <p class="text-slate-400 text-xs font-bold">{{ __('Latest customer queries') }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentTickets as $ticket)
                            <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $ticket->subject }}</h5>
                                        <p class="text-[10px] text-slate-400">{{ __('By') }} {{ $ticket->user->name ?? 'User' }} • {{ $ticket->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-[9px] font-black uppercase tracking-widest px-2 py-1 rounded-md @if($ticket->status==='open') bg-amber-100 text-amber-700 @else bg-slate-100 text-slate-600 @endif">
                                        {{ __($ticket->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-slate-400 italic text-sm">{{ __('No tickets yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Common Options
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(200, 200, 200, 0.1)' } },
                x: { grid: { display: false } }
            }
        };

        // Revenue Chart
        const revCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($revenueData) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: commonOptions
        });

        // User Growth Chart
        const userCtx = document.getElementById('userGrowthChart').getContext('2d');
        new Chart(userCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'New Users',
                    data: {!! json_encode($userData) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 8
                }]
            },
            options: commonOptions
        });

        // Transaction Status Chart
        const txCtx = document.getElementById('txStatusChart').getContext('2d');
        const txData = {!! json_encode($txByStatus) !!};
        new Chart(txCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(txData),
                datasets: [{
                    data: Object.values(txData),
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#64748b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 10, weight: 'bold' } }
                    }
                }
            }
        });
    </script>
</x-app-layout>
