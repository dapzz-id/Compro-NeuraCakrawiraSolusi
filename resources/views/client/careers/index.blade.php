<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('My Applications') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Track all your submitted job applications and their statuses.') }}</p>
                </div>
                <a href="{{ route('careers.index') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    {{ __('Browse Jobs') }}
                </a>
            </div>

            @if(session('success'))
                <div class="mx-4 sm:mx-0 p-5 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-2xl font-semibold text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            @forelse($applications as $app)
            @php
                $statusConfig = [
                    'pending'  => ['color' => 'amber',  'label' => __('Pending'),  'icon' => '⏳'],
                    'reviewed' => ['color' => 'blue',   'label' => __('Reviewed'), 'icon' => '👁️'],
                    'accepted' => ['color' => 'green',  'label' => __('Accepted'), 'icon' => '🎉'],
                    'rejected' => ['color' => 'rose',   'label' => __('Rejected'), 'icon' => '❌'],
                ];
                $s = $statusConfig[$app->status] ?? $statusConfig['pending'];
            @endphp
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 overflow-hidden">
                {{-- Status Bar --}}
                <div class="h-1.5 w-full
                    {{ $app->status === 'pending'  ? 'bg-amber-400' : '' }}
                    {{ $app->status === 'reviewed' ? 'bg-blue-500' : '' }}
                    {{ $app->status === 'accepted' ? 'bg-green-500' : '' }}
                    {{ $app->status === 'rejected' ? 'bg-rose-500' : '' }}
                "></div>

                <div class="p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ $app->career->title ?? '—' }}</h4>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <span class="px-2 py-1 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg text-[10px] font-black uppercase">{{ $app->career->type ?? '' }}</span>
                                <span class="px-2 py-1 bg-slate-50 dark:bg-slate-700 text-slate-500 dark:text-slate-400 rounded-lg text-[10px] font-semibold">{{ $app->career->location ?? '' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">{{ $s['icon'] }}</span>
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Status') }}</div>
                                <div class="font-black text-sm
                                    {{ $app->status === 'pending'  ? 'text-amber-600 dark:text-amber-400' : '' }}
                                    {{ $app->status === 'reviewed' ? 'text-blue-600 dark:text-blue-400' : '' }}
                                    {{ $app->status === 'accepted' ? 'text-green-600 dark:text-green-400' : '' }}
                                    {{ $app->status === 'rejected' ? 'text-rose-600 dark:text-rose-400' : '' }}
                                ">{{ $s['label'] }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Application Info --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('Applied') }}</div>
                            <div class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $app->created_at->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('Email') }}</div>
                            <div class="text-sm font-semibold text-slate-700 dark:text-slate-300 truncate">{{ $app->email }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('Phone') }}</div>
                            <div class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $app->phone }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('Documents') }}</div>
                            <div class="flex gap-2">
                                <a href="{{ asset('storage/' . $app->cv_path) }}" target="_blank" class="text-[10px] font-black uppercase tracking-widest text-blue-500 hover:text-blue-600 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    CV
                                </a>
                                @if($app->cover_letter_path)
                                <a href="{{ asset('storage/' . $app->cover_letter_path) }}" target="_blank" class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-slate-600 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    SL
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Accepted Banner --}}
                    @if($app->status === 'accepted')
                    <div class="mt-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-500/30 rounded-2xl flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-sm text-green-700 dark:text-green-400 font-semibold">{{ __('Congratulations! Your application was accepted. Check your email for further instructions.') }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-16 text-center">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-300 dark:text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h4 class="text-xl font-black text-slate-900 dark:text-white mb-2">{{ __("You haven't applied to any position yet.") }}</h4>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-8">{{ __('Browse our open positions and start your career journey with us.') }}</p>
                <a href="{{ route('careers.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                    {{ __('Browse Open Jobs') }} →
                </a>
            </div>
            @endforelse

            <div class="premium-card rounded-3xl px-6 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-4 mx-4 sm:mx-0">
                <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                    {{ __('Showing') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($applications->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($applications->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($applications->total()) }}</span>
                    {{ __('applicants') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $applications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
