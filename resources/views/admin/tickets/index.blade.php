<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Support Tickets') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Manage customer support queries and issues.') }}</p>
                </div>
            </div>

            <!-- Category Switcher Tabs -->
            @php
                $kycPendingCount = \App\Models\LegalVerificationRequest::where('status', 'pending')->count();
            @endphp
            <div class="flex items-center gap-3 p-1.5 bg-slate-100 dark:bg-slate-800/80 rounded-2xl w-fit border border-slate-200/80 dark:border-slate-700">
                <a href="{{ route('admin.tickets.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black bg-white dark:bg-slate-700 text-blue-600 dark:text-white shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    {{ __('Tiket Bantuan CS') }} ({{ locale_num($tickets->total()) }})
                </a>
                <a href="{{ route('admin.legal-verifications.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    {{ __('Tiket Verifikasi Legalitas (KYC)') }}
                    @if($kycPendingCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-black animate-pulse">
                            {{ $kycPendingCount }}
                        </span>
                    @endif
                </a>
            </div>

            <!-- Tickets Table -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Support Tickets') }}
                        </h3>
                        <span
                            class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                            {{ locale_num($tickets->total()) }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <form action="{{ route('admin.tickets.index') }}" method="GET" class="flex items-center">
                            @if(request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif
                            <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-700 dark:text-slate-300 focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">{{ __('All Status') }}</option>
                                <option value="open" @if($status === 'open') selected @endif>{{ __('Open') }}</option>
                                <option value="answered" @if($status === 'answered') selected @endif>{{ __('Answered') }}</option>
                                <option value="closed" @if($status === 'closed') selected @endif>{{ __('Closed') }}</option>
                            </select>
                        </form>

                        <x-table-search 
                            :action="route('admin.tickets.index')" 
                            :placeholder="__('Search tickets...')" 
                            :autocomplete-url="route('admin.tickets.index')" 
                        />
                    </div>
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[900px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Ticket ID') }}</th>
                                <th class="px-6 py-4">{{ __('User') }}</th>
                                <th class="px-6 py-4">{{ __('Subject') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Priority') }}</th>
                                <th class="px-6 py-4">{{ __('Created At') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($tickets as $ticket)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <!-- Ticket ID -->
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-bold bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600">
                                            #{{ $ticket->ticket_id }}
                                        </span>
                                    </td>

                                    <!-- User -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 flex items-center justify-center text-xs font-black shadow-xs">
                                                {{ strtoupper(substr($ticket->user->name ?? '?', 0, 2)) }}
                                            </div>
                                            <div>
                                                <div
                                                    class="font-bold text-slate-900 dark:text-white text-sm leading-tight group-hover:text-slate-700 dark:group-hover:text-slate-200 transition-colors">
                                                    {{ $ticket->user->name ?? 'Unknown' }}
                                                </div>
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                                    {{ $ticket->user->email ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Subject -->
                                    <td class="px-6 py-5 max-w-xs">
                                        <p class="font-bold text-slate-800 dark:text-slate-200 text-sm line-clamp-1">
                                            {{ $ticket->subject }}
                                        </p>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
                                        @php
                                            $stColor = match ($ticket->status) {
                                                'open' =>
                                                    'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                                                'answered' =>
                                                    'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800',
                                                default =>
                                                    'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $stColor }}">
                                            {{ __($ticket->status) }}
                                        </span>
                                    </td>

                                    <!-- Priority -->
                                    <td class="px-6 py-5">
                                        @php
                                            $prColor = match (strtolower($ticket->priority)) {
                                                'high', 'urgent' =>
                                                    'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800',
                                                'medium' =>
                                                    'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                                                default =>
                                                    'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $prColor }}">
                                            {{ __($ticket->priority) }}
                                        </span>
                                    </td>

                                    <!-- Created At -->
                                    <td
                                        class="px-6 py-5 text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $ticket->created_at->format('d M Y, H:i') }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.tickets.show', $ticket->id) }}"
                                                title="{{ __('Reply Ticket') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-800/40 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 hover:shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                                </svg>
                                                <span class="hidden sm:inline">{{ __('Reply') }}</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No tickets found') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('All support inquiries will appear here.') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ __('Showing') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($tickets->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($tickets->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($tickets->total()) }}</span>
                        {{ __('tickets') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
