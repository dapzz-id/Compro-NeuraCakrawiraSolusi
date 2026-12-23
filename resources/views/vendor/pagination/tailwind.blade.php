@php
    $total = $paginator->total();
    $perPage = $paginator->perPage();
    $hasPages = $paginator->hasPages();
    $onFirst = $paginator->onFirstPage();
    $hasMore = $paginator->hasMorePages();
@endphp

<nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center">
    <ul class="inline-flex items-center -space-x-px text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden divide-x divide-slate-100 dark:divide-slate-700/80">
        {{-- Previous Page Link --}}
        @if ($onFirst || !$hasPages)
            <li aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <span class="inline-flex items-center justify-center px-3 py-2 text-slate-300 dark:text-slate-600 bg-slate-50/50 dark:bg-slate-900/40 cursor-not-allowed select-none">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </span>
            </li>
        @else
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center px-3 py-2 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" aria-label="{{ __('pagination.previous') }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @if ($hasPages)
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li aria-disabled="true">
                        <span class="inline-flex items-center justify-center px-3.5 py-2 text-slate-400 dark:text-slate-500 select-none">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page">
                                <span class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-black text-indigo-600 dark:text-indigo-400 bg-indigo-50/80 dark:bg-indigo-950/60 select-none">{{ locale_num($page) }}</span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" aria-label="{{ __('Go to page :page', ['page' => locale_num($page)]) }}">
                                    {{ locale_num($page) }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach
        @else
            {{-- When total <= 10 items, always display Page 1 as active --}}
            <li aria-current="page">
                <span class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-black text-indigo-600 dark:text-indigo-400 bg-indigo-50/80 dark:bg-indigo-950/60 select-none">{{ locale_num(1) }}</span>
            </li>
        @endif

        {{-- Next Page Link --}}
        @if ($hasPages && $hasMore)
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center px-3 py-2 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/60 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors" aria-label="{{ __('pagination.next') }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            </li>
        @else
            <li aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <span class="inline-flex items-center justify-center px-3 py-2 text-slate-300 dark:text-slate-600 bg-slate-50/50 dark:bg-slate-900/40 cursor-not-allowed select-none">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </li>
        @endif
    </ul>
</nav>
