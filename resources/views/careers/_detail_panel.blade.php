<div id="{{ isset($forDrawer) ? 'drawer-inner-'.$career->id : 'detail-'.$career->id }}"
     class="job-detail {{ ($first ?? false) && !isset($forDrawer) ? '' : (isset($forDrawer) ? '' : 'hidden') }} bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800 p-6 md:p-8">

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 mb-5">
        <div class="flex-1">
            <h2 class="text-xl md:text-2xl font-black text-slate-900 dark:text-white leading-tight">{{ $career->title }}</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1 font-medium">{{ config('app.name') }}</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
    </div>

    {{-- CTA Buttons --}}
    <div class="flex gap-3 mb-6">
        @auth
            <a href="{{ route('careers.show', $career->id) }}" class="flex-1 flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                {{ __('Apply Now') }}
            </a>
        @else
            <a href="{{ route('login') }}" class="flex-1 flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-black rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                {{ __('Login to Apply') }}
            </a>
            <a href="{{ route('register') }}" class="flex items-center justify-center px-5 py-3 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-black rounded-2xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                {{ __('Register') }}
            </a>
        @endauth
    </div>

    {{-- Meta Info Grid --}}
    <div class="grid grid-cols-2 gap-3 mb-6 p-4 bg-slate-50 dark:bg-slate-800/60 rounded-2xl">
        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span class="font-semibold truncate">{{ __($career->location) }}</span>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-semibold">{{ __($career->type) }}</span>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 col-span-2">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            {{ __('Posted') }} {{ $career->created_at->diffForHumans() }}
        </div>
        @if($career->salary_min || $career->salary_max)
        <div class="flex items-center gap-2 text-sm text-emerald-600 dark:text-emerald-400 col-span-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-black">
                {{ __('Salary Range') }}: IDR {{ number_format($career->salary_min ?? 0,0,',','.') }}@if($career->salary_max) – IDR {{ number_format($career->salary_max,0,',','.') }}@endif
            </span>
        </div>
        @endif
    </div>

    {{-- Description --}}
    <div class="mb-5">
        <h3 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">{{ __('Job Description') }}</h3>
        <div class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line">{{ $career->description }}</div>
    </div>

    {{-- Requirements --}}
    @if($career->requirements)
    <div class="mb-5 border-t border-slate-100 dark:border-slate-800 pt-5">
        <h3 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-3">{{ __('Requirements') }}</h3>
        <div class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed whitespace-pre-line">{{ $career->requirements }}</div>
    </div>
    @endif

    {{-- Company Questions --}}
    @if($career->questions->count() > 0)
    <div class="border-t border-slate-100 dark:border-slate-800 pt-5">
        <h3 class="text-[11px] font-black uppercase tracking-widest text-amber-500 mb-4">{{ __('Company Questions') }}</h3>
        <div class="space-y-3">
            @foreach($career->questions as $q)
            <div class="flex items-start gap-3 p-3 bg-amber-50 dark:bg-amber-900/10 rounded-xl border border-amber-100 dark:border-amber-500/20">
                <svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-slate-700 dark:text-slate-300 font-medium">{{ $q->question }}@if($q->is_required)<span class="text-rose-500 ml-1">*</span>@endif</p>
            </div>
            @endforeach
        </div>
        <p class="text-xs text-slate-400 mt-3">{{ __('You will answer these questions when applying.') }}</p>
    </div>
    @endif

    {{-- Footer CTA --}}
    <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800">
        @auth
            <a href="{{ route('careers.show', $career->id) }}" class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl transition-all shadow-lg shadow-blue-600/20 text-sm">
                {{ __('Apply for this Position') }} →
            </a>
        @else
            <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 dark:hover:bg-blue-700 text-white font-black rounded-2xl transition-all text-sm">
                {{ __('Login to Apply') }}
            </a>
            <p class="text-center text-xs text-slate-400 mt-3">
                {{ __("Don't have an account?") }}
                <a href="{{ route('register') }}" class="text-blue-500 font-bold hover:underline">{{ __('Register here') }}</a>
            </p>
        @endauth
    </div>
</div>
