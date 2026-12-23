@extends('layouts.public')

@section('title', __('Job Openings') . ' - ' . config('app.name'))
@section('meta_description', __('Browse open job positions at Neura Solusi. Find your next career opportunity.'))

@section('content')
<style>
    /* ── Job Card ── */
    .job-card { border-left: 3px solid transparent; transition: all .18s ease; }
    .job-card:hover { border-left-color: #3b82f6; transform: translateX(3px); background: linear-gradient(135deg,#eff6ff,#fff); }
    .dark .job-card:hover { background: linear-gradient(135deg,#1e3a5f20,#1e293b); }
    .job-card.active { border-left-color: #3b82f6; background: linear-gradient(135deg,#eff6ff,#fff); }
    .dark .job-card.active { border-left-color: #60a5fa; background: linear-gradient(135deg,#1e3a5f30,#1e293b); }

    /* ── Detail Panel (desktop) ── */
    #detail-panel { position: sticky; top: 6rem; max-height: calc(100vh - 8rem); overflow-y: auto; scrollbar-width: thin; }
    #detail-panel::-webkit-scrollbar { width: 4px; }
    #detail-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* ── Mobile Drawer ── */
    #mobile-drawer {
        position: fixed; inset: 0; z-index: 9999;
        display: flex; flex-direction: column; justify-content: flex-end;
        opacity: 0; pointer-events: none;
        transition: opacity .25s ease;
    }
    #mobile-drawer.open { opacity: 1; pointer-events: all; }
    #drawer-backdrop {
        position: absolute; inset: 0;
        background: rgba(0,0,0,.5);
        backdrop-filter: blur(4px);
    }
    #drawer-panel {
        position: relative; z-index: 1;
        background: white; border-radius: 28px 28px 0 0;
        max-height: 90dvh; overflow-y: auto;
        transform: translateY(100%);
        transition: transform .3s cubic-bezier(.32,0,.25,1);
        padding-bottom: env(safe-area-inset-bottom, 16px);
    }
    .dark #drawer-panel { background: #1e293b; }
    #mobile-drawer.open #drawer-panel { transform: translateY(0); }

    /* Drag handle */
    #drawer-handle { width: 40px; height: 4px; border-radius: 2px; background: #cbd5e1; margin: 12px auto 0; }
    .dark #drawer-handle { background: #475569; }
</style>

<main class="flex-grow pt-24 md:pt-32 pb-16 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Job Openings') }}</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">
            {{ $careers->count() }} {{ __('open positions') }}
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 rounded-2xl font-semibold text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($careers->isEmpty())
        <div class="text-center py-24 bg-white dark:bg-slate-900 rounded-3xl border border-slate-100 dark:border-slate-800">
            <svg class="w-16 h-16 text-slate-200 dark:text-slate-700 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">{{ __('No Job Openings Yet') }}</h3>
            <p class="text-slate-500 dark:text-slate-400">{{ __('Currently we have no new job openings. Please keep monitoring this page.') }}</p>
        </div>
    @else

    {{-- ===== SPLIT PANE ===== --}}
    <div class="flex gap-6 items-start">

        {{-- LEFT: Job Cards --}}
        <div class="w-full md:w-80 lg:w-96 shrink-0 space-y-3" id="job-list">
            @foreach($careers as $career)
            <div class="job-card {{ $loop->first ? 'active' : '' }} bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 p-5 cursor-pointer select-none"
                 data-id="{{ $career->id }}"
                 onclick="selectJob(this, this.dataset.id)">

                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-black text-slate-900 dark:text-white text-sm">{{ $career->title }}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-medium">{{ config('app.name') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5 mt-3">
                    <span class="px-2 py-0.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg text-[10px] font-black uppercase tracking-widest">{{ __($career->type) }}</span>
                    <span class="px-2 py-0.5 bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 rounded-lg text-[10px] font-semibold">{{ __($career->location) }}</span>
                    @if($career->salary_min || $career->salary_max)
                    <span class="px-2 py-0.5 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 rounded-lg text-[10px] font-semibold">
                        IDR {{ number_format($career->salary_min ?? 0,0,',','.') }}@if($career->salary_max)–{{ number_format($career->salary_max,0,',','.') }}@endif
                    </span>
                    @endif
                </div>
                <p class="text-[10px] text-slate-400 mt-3">{{ $career->created_at->diffForHumans() }}</p>
            </div>
            @endforeach
        </div>

        {{-- RIGHT: Desktop Detail Panel --}}
        <div class="flex-1 hidden md:block" id="detail-panel">
            @foreach($careers as $career)
            @include('careers._detail_panel', ['career' => $career, 'first' => $loop->first])
            @endforeach
        </div>
    </div>

    @endif{{-- end careers not empty --}}
</main>

{{-- ===== MOBILE DRAWER ===== --}}
<div id="mobile-drawer" role="dialog" aria-modal="true" aria-label="{{ __('Job Detail') }}">
    <div id="drawer-backdrop" onclick="closeDrawer()"></div>
    <div id="drawer-panel">
        <div id="drawer-handle"></div>
        <div class="flex items-center justify-between px-6 pt-4 pb-2">
            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Job Detail') }}</span>
            <button onclick="closeDrawer()" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="drawer-content" class="px-6 pb-8 space-y-6">
            {{-- Dynamically filled by JS --}}
        </div>
    </div>
</div>

@foreach($careers as $career)
<template id="tpl-{{ $career->id }}">
    @include('careers._detail_panel', ['career' => $career, 'first' => true, 'forDrawer' => true])
</template>
@endforeach

<script>
let currentId = {!! json_encode($careers->first()?->id) !!};

// ── Desktop: select job ──
function selectJob(el, id) {
    document.querySelectorAll('.job-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('.job-detail').forEach(d => d.classList.add('hidden'));
    const d = document.getElementById('detail-' + id);
    if (d) d.classList.remove('hidden');
    currentId = id;

    // On mobile, open drawer
    if (window.innerWidth < 768) openDrawer(id);
}

// ── Mobile Drawer ──
function openDrawer(id) {
    const tpl = document.getElementById('tpl-' + id);
    if (!tpl) return;
    document.getElementById('drawer-content').innerHTML = tpl.innerHTML;
    document.getElementById('mobile-drawer').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDrawer() {
    document.getElementById('mobile-drawer').classList.remove('open');
    document.body.style.overflow = '';
}

// Close drawer on Escape
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });

// Touch-to-dismiss (swipe down)
let startY = 0;
document.getElementById('drawer-panel').addEventListener('touchstart', e => { startY = e.touches[0].clientY; }, {passive:true});
document.getElementById('drawer-panel').addEventListener('touchend', e => {
    if (e.changedTouches[0].clientY - startY > 80) closeDrawer();
}, {passive:true});
</script>
@endsection