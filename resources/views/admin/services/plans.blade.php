<x-app-layout>
    <div class="py-6" x-data="{ 
        planToEdit: {id: '', name: '', price: '', duration_months: '', currency: 'IDR', features: ''},
        planToDelete: ''
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        <span class="text-sm font-bold">{{ __('Back to Services') }}</span>
                    </a>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Manage Plans for :service', ['service' => $service->name]) }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Set pricing and duration for this service.') }}</p>
                </div>
                <div>
                    <button @click="$dispatch('open-modal', 'add-plan')" class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        {{ __('Add Plan') }}
                    </button>
                </div>
            </div>

            <!-- Plans Table -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Plan List') }}
                        </h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ locale_num($plans->total()) }} {{ __('Total Plans') }}
                    </span>
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[700px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Plan Name') }}</th>
                                <th class="px-6 py-4">{{ __('Price') }}</th>
                                <th class="px-6 py-4">{{ __('Duration') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($plans as $plan)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <p
                                            class="font-bold text-slate-900 dark:text-white text-sm leading-tight group-hover:text-slate-700 dark:group-hover:text-slate-200 transition-colors">
                                            {{ $plan->name }}
                                        </p>
                                        @if ($plan->features && count($plan->features) > 0)
                                            <p
                                                class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 mt-0.5">
                                                {{ count($plan->features) }} {{ __('features included') }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 font-black text-slate-900 dark:text-white text-sm">
                                        @if ($plan->currency === 'USD')
                                            ${{ number_format($plan->price, 2) }}
                                        @else
                                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                            @if ($plan->duration_months > 0)
                                                {{ $plan->duration_months }} {{ __('Months') }}
                                            @else
                                                {{ __('One-time Purchase / Lifetime') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @php
                                                $featuresStr = $plan->features ? implode("\n", $plan->features) : '';
                                                $featuresStr = str_replace(["\r", "\n"], ["", "\\n"], $featuresStr);
                                            @endphp
                                            <button
                                                @click="planToEdit = {id: '{{ $plan->id }}', name: '{{ addslashes($plan->name) }}', price: '{{ $plan->price }}', duration_months: '{{ $plan->duration_months }}', currency: '{{ $plan->currency }}', features: '{{ addslashes($featuresStr) }}'}; $dispatch('open-modal', 'edit-plan')"
                                                title="{{ __('Edit Plan') }}"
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
                                                @click="planToDelete = '{{ $plan->id }}'; $dispatch('open-modal', 'delete-plan')"
                                                title="{{ __('Delete Plan') }}"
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
                                    <td colspan="4" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No plans found for this service.') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('Create a pricing plan to start offering this service.') }}</p>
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
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($plans->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($plans->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($plans->total()) }}</span>
                        {{ __('plans') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $plans->links() }}
                    </div>
                </div>
            </div>

        </div>

        <!-- Add Plan Modal -->
        <x-premium-modal name="add-plan" :title="__('Add New Plan')" :raw="true">
            <form action="{{ route('admin.services.plans.store', $service->id) }}" method="POST" class="flex flex-col flex-1">
                @csrf
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Plan Name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. Monthly Pro') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Currency') }} <span class="text-rose-500">*</span></label>
                            <select name="currency" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                <option value="IDR">IDR (Rp)</option>
                                <option value="USD">USD ($)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Price') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="price" step="0.01" required min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. 150000 or 10.00') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Duration (Months)') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="duration_months" required min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. 1 (Set 0 for lifetime/one-time)') }}">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Features (One per line)') }}</label>
                            <textarea name="features" rows="4" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('Full license for 1 months&#10;Regular system updates') }}"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'add-plan')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Save Plan') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Edit Plan Modal -->
        <x-premium-modal name="edit-plan" :title="__('Edit Plan')" :raw="true">
            <form :action="'{{ url('admin/plans') }}/' + planToEdit.id" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('PATCH')
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Plan Name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" x-model="planToEdit.name" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Currency') }} <span class="text-rose-500">*</span></label>
                            <select name="currency" x-model="planToEdit.currency" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                <option value="IDR">IDR (Rp)</option>
                                <option value="USD">USD ($)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Price') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="price" x-model="planToEdit.price" step="0.01" required min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Duration (Months)') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="duration_months" x-model="planToEdit.duration_months" required min="0" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Features (One per line)') }}</label>
                            <textarea name="features" x-model="planToEdit.features" rows="4" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'edit-plan')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Update Plan') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Delete Plan Modal -->
        <x-premium-modal name="delete-plan" :title="__('Confirm Delete')" maxWidth="md" :raw="true" icon='<svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2M4 7h16"></path></svg>'>
            <form :action="'{{ url('admin/plans') }}/' + planToDelete" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('DELETE')
                <div class="p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ __('Are you sure you want to delete this plan? This action cannot be undone.') }}</p>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'delete-plan')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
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
