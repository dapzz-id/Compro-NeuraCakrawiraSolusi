<x-app-layout>
    <div class="py-6" x-data="{ 
        promoToEdit: {id: '', code: '', discount_amount: '', discount_percent: '', start_date: '', end_date: '', max_uses: '', service_id: ''},
        promoToDelete: ''
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if ($errors->any())
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl">
                    <ul class="list-disc list-inside text-red-600 dark:text-red-400 text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Manage Promo Codes') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Create and manage discount codes for clients.') }}</p>
                </div>
                <div>
                    <button @click="$dispatch('open-modal', 'add-promo')" class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        {{ __('Add Promo Code') }}
                    </button>
                </div>
            </div>

            <!-- Promo Codes Table -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Promo Codes') }}
                        </h3>
                        <span
                            class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                            {{ locale_num($promoCodes->total()) }}
                        </span>
                    </div>

                    <x-table-search 
                        :action="route('admin.promo-codes.index')" 
                        :placeholder="__('Search promo codes...')" 
                        :autocomplete-url="route('admin.promo-codes.index')" 
                    />
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[850px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Code') }}</th>
                                <th class="px-6 py-4">{{ __('Discount') }}</th>
                                <th class="px-6 py-4">{{ __('Service') }}</th>
                                <th class="px-6 py-4">{{ __('Validity') }}</th>
                                <th class="px-6 py-4">{{ __('Uses') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($promoCodes as $promo)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <!-- Code -->
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-mono font-black bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800 tracking-wider">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                </path>
                                            </svg>
                                            {{ $promo->code }}
                                        </span>
                                    </td>

                                    <!-- Discount -->
                                    <td class="px-6 py-5">
                                        <span class="font-black text-slate-900 dark:text-white text-sm">
                                            @if ($promo->discount_amount)
                                                Rp {{ number_format($promo->discount_amount, 0, ',', '.') }}
                                            @else
                                                {{ $promo->discount_percent }}% OFF
                                            @endif
                                        </span>
                                    </td>

                                    <!-- Service -->
                                    <td class="px-6 py-5 text-sm text-slate-600 dark:text-slate-300">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                            {{ $promo->service ? $promo->service->name : __('All Services') }}
                                        </span>
                                    </td>

                                    <!-- Validity -->
                                    <td
                                        class="px-6 py-5 text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $promo->start_date->format('d M Y') }} -
                                        {{ $promo->end_date->format('d M Y') }}
                                    </td>

                                    <!-- Uses -->
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                            {{ $promo->uses }} / {{ $promo->max_uses ?? '∞' }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button
                                                @click="promoToEdit = {id: '{{ $promo->id }}', code: '{{ $promo->code }}', discount_amount: '{{ $promo->discount_amount }}', discount_percent: '{{ $promo->discount_percent }}', start_date: '{{ $promo->start_date->format('Y-m-d\TH:i') }}', end_date: '{{ $promo->end_date->format('Y-m-d\TH:i') }}', max_uses: '{{ $promo->max_uses }}', service_id: '{{ $promo->service_id }}'}; $dispatch('open-modal', 'edit-promo')"
                                                title="{{ __('Edit Promo Code') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-800/40 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 hover:shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                                <span class="hidden sm:inline">{{ __('Edit') }}</span>
                                            </button>
                                            <button
                                                @click="promoToDelete = '{{ $promo->id }}'; $dispatch('open-modal', 'delete-promo')"
                                                title="{{ __('Delete Promo Code') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-bold hover:bg-rose-100 dark:hover:bg-rose-800/40 hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-200 hover:shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                <span class="hidden sm:inline">{{ __('Delete') }}</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No promo codes found') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('Add your first discount code to boost sales.') }}</p>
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
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($promoCodes->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($promoCodes->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($promoCodes->total()) }}</span>
                        {{ __('codes') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $promoCodes->links() }}
                    </div>
                </div>
            </div>

        </div>

        <!-- Add Promo Modal -->
        <x-premium-modal name="add-promo" :title="__('Add New Promo Code')" :raw="true">
            <form action="{{ route('admin.promo-codes.store') }}" method="POST" class="flex flex-col flex-1">
                @csrf
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Promo Code') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="code" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400 uppercase font-bold tracking-wider" placeholder="e.g. SUMMER2026">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Applicable Service') }}</label>
                            <select name="service_id" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                <option value="">{{ __('All Services') }}</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Discount Amount (Rp)') }}</label>
                            <input type="number" name="discount_amount" min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="e.g. 50000">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Discount Percent (%)') }}</label>
                            <input type="number" name="discount_percent" min="1" max="100" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="e.g. 10">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Start Date') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="start_date" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('End Date') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="end_date" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Max Uses') }}</label>
                            <input type="number" name="max_uses" min="1" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="e.g. 100 (Leave empty for unlimited)">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'add-promo')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Save Promo Code') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Edit Promo Modal -->
        <x-premium-modal name="edit-promo" :title="__('Edit Promo Code')" :raw="true">
            <form :action="'{{ url('admin/promo-codes') }}/' + promoToEdit.id" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('PATCH')
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Promo Code') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="code" x-model="promoToEdit.code" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 uppercase font-bold tracking-wider">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Applicable Service') }}</label>
                            <select name="service_id" x-model="promoToEdit.service_id" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                <option value="">{{ __('All Services') }}</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Discount Amount (Rp)') }}</label>
                            <input type="number" name="discount_amount" x-model="promoToEdit.discount_amount" min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Discount Percent (%)') }}</label>
                            <input type="number" name="discount_percent" x-model="promoToEdit.discount_percent" min="1" max="100" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Start Date') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="start_date" x-model="promoToEdit.start_date" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('End Date') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="end_date" x-model="promoToEdit.end_date" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Max Uses') }}</label>
                            <input type="number" name="max_uses" x-model="promoToEdit.max_uses" min="1" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'edit-promo')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Update Promo Code') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Delete Promo Modal -->
        <x-premium-modal name="delete-promo" :title="__('Confirm Delete')" maxWidth="md" :raw="true" icon='<svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2M4 7h16"></path></svg>'>
            <form :action="'{{ url('admin/promo-codes') }}/' + promoToDelete" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('DELETE')
                <div class="p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ __('Are you sure you want to delete this promo code? This action cannot be undone.') }}</p>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'delete-promo')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-rose-600 rounded-lg hover:bg-rose-700 transition-colors shadow-sm focus:ring-4 focus:ring-rose-500/30">
                        {{ __('Delete') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

    </div>
</x-app-layout>
