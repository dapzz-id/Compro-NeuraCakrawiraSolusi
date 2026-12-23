<x-app-layout>
    <x-slot name="header">
        {{ __('My Support Tickets') }}
    </x-slot>

    <div class="space-y-8">
        <!-- Top Action Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Support Desk') }}</h3>
                <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-1">{{ __('Track and manage your active customer inquiries and technical requests.') }}</p>
            </div>
            <a href="{{ route('client.tickets.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-600/25 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('Open New Ticket') }}</span>
            </a>
        </div>

        <!-- Table Card -->
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <!-- Header bar inside card -->
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Ticket History') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('All Support Tickets') }}</h4>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($tickets->total()) }} {{ __('Tickets') }}
                    </span>
                    <x-table-search 
                        :action="route('client.tickets.index')" 
                        :placeholder="__('Search tickets...')" 
                    />
                </div>
            </div>

            @if($tickets->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('No support tickets found.') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1 max-w-sm mx-auto">{{ __('You haven\'t submitted any tickets yet. Need help with our services?') }}</p>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('client.tickets.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 text-xs font-black uppercase tracking-widest hover:bg-indigo-100 dark:hover:bg-indigo-900/60 border border-indigo-200 dark:border-indigo-800 transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>{{ __('Create First Ticket') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Ticket ID') }}</th>
                                <th class="px-6 py-4">{{ __('Subject') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Priority') }}</th>
                                <th class="px-6 py-4">{{ __('Date') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($tickets as $tkt)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <span class="text-xs font-mono font-black text-slate-700 dark:text-slate-300 uppercase tracking-tight">{{ $tkt->ticket_id }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <a href="{{ route('client.tickets.show', $tkt->id) }}" class="font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                            {{ $tkt->subject }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($tkt->status == 'open')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                {{ __('Open') }}
                                            </span>
                                        @elseif($tkt->status == 'closed')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                {{ __('Closed') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                                {{ __($tkt->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @if(strtolower($tkt->priority) == 'high' || strtolower($tkt->priority) == 'urgent')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                                {{ __($tkt->priority) }}
                                            </span>
                                        @elseif(strtolower($tkt->priority) == 'medium')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                {{ __($tkt->priority) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                                {{ __($tkt->priority) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-xs text-slate-500 dark:text-slate-400 font-bold">
                                        {{ $tkt->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('client.tickets.show', $tkt->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-indigo-50 dark:hover:bg-indigo-950/50 hover:text-indigo-600 dark:hover:text-indigo-400 border border-slate-200 dark:border-slate-600 transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <span>{{ __('Details') }}</span>
                                        </a>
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
</x-app-layout>
