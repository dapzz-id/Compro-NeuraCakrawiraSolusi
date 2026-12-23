@props([
    'action' => '',
    'placeholder' => __('Search...'),
    'value' => request('q', ''),
    'name' => 'q',
    'autocompleteUrl' => '',
    'suggestions' => [],
])

@php
    $currentVal = $value ?: request($name, '');
    $formAction = $action ?: url()->current();
@endphp

<div x-data="{
    query: '{{ addslashes($currentVal) }}',
    lastSubmitted: '{{ addslashes($currentVal) }}',
    open: false,
    items: {{ json_encode($suggestions) }},
    filteredItems: [],
    activeIndex: -1,
    url: '{{ $autocompleteUrl }}',
    loading: false,
    submitTimer: null,

    init() {
        if (this.items.length === 0 && !this.url) {
            this.$nextTick(() => {
                this.harvestLocalItems();
            });
        }
    },

    harvestLocalItems() {
        const rows = document.querySelectorAll('table tbody tr');
        const collected = new Map();
        rows.forEach(r => {
            const cells = r.querySelectorAll('td');
            if (cells.length > 0) {
                const primary = cells[0]?.innerText?.trim()?.split('\n')[0];
                const secondary = cells[1]?.innerText?.trim()?.split('\n')[0] || '';
                if (primary && primary.length > 1 && !primary.toLowerCase().includes('tidak') && !primary.toLowerCase().includes('no ')) {
                    if (!collected.has(primary)) {
                        collected.set(primary, { label: primary, sub: secondary, value: primary });
                    }
                }
            }
        });
        this.items = Array.from(collected.values()).slice(0, 30);
    },

    onInput() {
        // 1. Trigger autocomplete suggestions
        this.fetchAutocomplete();

        // 2. Debounced auto-submission (500ms after user finishes typing)
        clearTimeout(this.submitTimer);
        this.submitTimer = setTimeout(() => {
            if (this.query.trim() !== this.lastSubmitted.trim()) {
                this.lastSubmitted = this.query.trim();
                this.open = false;
                this.$refs.searchForm.submit();
            }
        }, 500);
    },

    fetchAutocomplete() {
        const q = this.query.trim().toLowerCase();
        if (!q) {
            this.filteredItems = [];
            this.open = false;
            return;
        }

        if (this.url) {
            this.loading = true;
            fetch(`${this.url}?term=${encodeURIComponent(q)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                this.filteredItems = (data || []).slice(0, 8);
                this.open = this.filteredItems.length > 0;
                this.loading = false;
            })
            .catch(() => {
                this.loading = false;
            });
        } else {
            if (this.items.length === 0) {
                this.harvestLocalItems();
            }
            this.filteredItems = this.items.filter(item => {
                const label = (item.label || item.value || '').toLowerCase();
                const sub = (item.sub || '').toLowerCase();
                return label.includes(q) || sub.includes(q);
            }).slice(0, 8);
            this.open = this.filteredItems.length > 0;
        }
        this.activeIndex = -1;
    },

    onEnter(e) {
        clearTimeout(this.submitTimer);
        if (this.open && this.activeIndex >= 0 && this.filteredItems[this.activeIndex]) {
            e.preventDefault();
            this.selectItem(this.filteredItems[this.activeIndex]);
        } else {
            this.open = false;
            this.lastSubmitted = this.query.trim();
            // Let normal form submit happen
        }
    },

    selectItem(item) {
        clearTimeout(this.submitTimer);
        this.query = typeof item === 'object' ? (item.value || item.label) : item;
        this.lastSubmitted = this.query.trim();
        this.open = false;
        this.$nextTick(() => {
            this.$refs.searchForm.submit();
        });
    },

    clearSearch() {
        clearTimeout(this.submitTimer);
        this.query = '';
        this.open = false;
        if (this.lastSubmitted) {
            this.lastSubmitted = '';
            window.location.href = '{{ $formAction }}';
        }
    }
}" 
class="relative"
@click.outside="open = false"
@keydown.escape.window="open = false"
>
    <form x-ref="searchForm" action="{{ $formAction }}" method="GET" class="relative flex items-center">
        @foreach(request()->except([$name, 'page']) as $k => $v)
            @if(is_array($v))
                @foreach($v as $arrV)
                    <input type="hidden" name="{{ $k }}[]" value="{{ $arrV }}">
                @endforeach
            @else
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
        @endforeach

        <div class="relative flex items-center w-full">
            <!-- Search Icon with guaranteed breathing room, never overlaps placeholder -->
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 pointer-events-none flex items-center justify-center z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <!-- Input Field with inline style padding-left guarantee preventing any CSS collision -->
            <input 
                type="text" 
                name="{{ $name }}" 
                x-model="query"
                @input="onInput"
                @keydown.arrow-down.prevent="if(open && filteredItems.length) activeIndex = (activeIndex + 1) % filteredItems.length"
                @keydown.arrow-up.prevent="if(open && filteredItems.length) activeIndex = (activeIndex - 1 + filteredItems.length) % filteredItems.length"
                @keydown.enter="onEnter($event)"
                @focus="if(query.trim() && filteredItems.length) open = true"
                placeholder="{{ $placeholder }}"
                autocomplete="off"
                style="padding-left: 2.75rem !important; padding-right: 2.5rem !important;"
                class="w-56 sm:w-64 md:w-72 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-semibold text-slate-800 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 dark:focus:border-blue-500 transition-all shadow-xs"
            >

            <!-- Loading Spinner or Clear Button -->
            <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center z-10">
                <template x-if="loading">
                    <svg class="animate-spin h-3.5 w-3.5 text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </template>
                <template x-if="!loading && query.length > 0">
                    <button 
                        type="button" 
                        @click="clearSearch"
                        class="p-1 rounded-full text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                        title="{{ __('Clear') }}"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </template>
            </div>
        </div>
    </form>

    <!-- Autocomplete Dropdown -->
    <div 
        x-show="open && filteredItems.length > 0" 
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-98"
        class="absolute z-50 left-0 right-0 top-full mt-2 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xl shadow-slate-900/15 overflow-hidden py-1.5"
        style="display: none;"
    >
        <div class="px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
            <span>{{ __('Suggestions') }}</span>
            <span class="text-[9px] font-normal lowercase opacity-75">{{ __('press Enter to select') }}</span>
        </div>
        <ul class="max-h-60 overflow-y-auto divide-y divide-slate-50 dark:divide-slate-700/40 text-xs">
            <template x-for="(item, idx) in filteredItems" :key="idx">
                <li 
                    @click="selectItem(item)"
                    @mouseenter="activeIndex = idx"
                    :class="{ 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300': activeIndex === idx, 'text-slate-700 dark:text-slate-200': activeIndex !== idx }"
                    class="px-3.5 py-2.5 cursor-pointer flex items-center justify-between gap-2 transition-colors"
                >
                    <div class="flex items-center gap-2.5 truncate">
                        <div class="w-6 h-6 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-400 shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <span class="font-bold truncate" x-text="typeof item === 'object' ? item.label : item"></span>
                    </div>
                    <span 
                        x-show="typeof item === 'object' && item.sub" 
                        class="text-[10px] text-slate-400 dark:text-slate-500 font-medium shrink-0" 
                        x-text="typeof item === 'object' ? item.sub : ''"
                    ></span>
                </li>
            </template>
        </ul>
    </div>
</div>

