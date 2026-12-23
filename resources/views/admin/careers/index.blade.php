<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ __('Manage Careers') }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('Add, edit, or remove job openings for your company.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.careers.create') }}" class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        {{ __('Add Career') }}
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mx-4 sm:mx-0 p-5 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-2xl font-semibold text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Main Table Card -->
            <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header with Search -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Career Openings') }}
                        </h3>
                        <span class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                            {{ locale_num($careers->total()) }}
                        </span>
                    </div>

                    <x-table-search 
                        :action="route('admin.careers.index')" 
                        :placeholder="__('Search careers...')" 
                        :autocomplete-url="route('admin.careers.index')" 
                    />
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[850px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Position') }}</th>
                                <th class="px-6 py-4">{{ __('Type & Location') }}</th>
                                <th class="px-6 py-4 text-center">{{ __('Applicants') }}</th>
                                <th class="px-6 py-4 text-center">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Created') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @forelse($careers as $career)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <!-- Position Info -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3.5">
                                            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-900 dark:text-white text-sm leading-tight group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">{{ $career->title }}</h4>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                                    {{ $career->salary_min ? 'Rp ' . number_format($career->salary_min, 0, ',', '.') : __('Competitive') }}
                                                    @if($career->salary_max) - Rp {{ number_format($career->salary_max, 0, ',', '.') }} @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Type & Location -->
                                    <td class="px-6 py-5">
                                        <div class="flex flex-wrap gap-1.5">
                                            <span class="px-2.5 py-1 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-200 dark:border-slate-600">
                                                {{ $career->type }}
                                            </span>
                                            <span class="px-2.5 py-1 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-200 dark:border-slate-600">
                                                {{ $career->location }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Applicants Count -->
                                    <td class="px-6 py-5 text-center">
                                        <a href="{{ route('admin.careers.applications', $career->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-900/60 border border-indigo-200 dark:border-indigo-800 transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            <span>{{ locale_num($career->applications_count ?? 0) }}</span>
                                        </a>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5 text-center">
                                        @if($career->is_active)
                                            <span class="inline-flex items-center px-2.5 py-1 bg-green-50 dark:bg-green-500/10 text-green-600 dark:text-green-400 rounded-lg text-[9px] font-black uppercase tracking-widest border border-green-200 dark:border-green-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5 animate-pulse"></span>
                                                {{ __('Active') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 rounded-lg text-[9px] font-black uppercase tracking-widest border border-rose-200 dark:border-rose-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span>
                                                {{ __('Closed') }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Created Date -->
                                    <td class="px-6 py-5 text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $career->created_at->format('d M Y') }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.careers.applications', $career->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 text-indigo-700 dark:text-indigo-300 text-xs font-bold hover:bg-indigo-100 dark:hover:bg-indigo-800/40 transition-all" title="{{ __('View Applicants') }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                <span class="hidden xl:inline">{{ __('Applicants') }}</span>
                                            </a>
                                            <a href="{{ route('admin.careers.edit', $career->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-800/40 transition-all" title="{{ __('Edit') }}">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                <span class="hidden xl:inline">{{ __('Edit') }}</span>
                                            </a>
                                            <form action="{{ route('admin.careers.destroy', $career->id) }}" method="POST" class="inline-block" data-confirm="{{ __('Are you sure you want to delete this career?') }}" data-confirm-danger="true">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-bold hover:bg-rose-100 dark:hover:bg-rose-800/40 transition-all" title="{{ __('Delete') }}">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    <span class="hidden xl:inline">{{ __('Delete') }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No job openings found') }}
                                                </p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('You have not posted any job openings yet.') }}
                                                </p>
                                            </div>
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
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($careers->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($careers->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($careers->total()) }}</span>
                        {{ __('openings') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $careers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
