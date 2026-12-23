<x-app-layout>
    <div class="py-6" x-data="{
        serviceToEdit: { id: '', name: '', description: '', features: '', required_documents: [] },
        serviceToDelete: ''
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        {{ __('Manage Services') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">
                        {{ __('Add, edit, or remove services offered by the company.') }}</p>
                </div>
                <div>
                    <button @click="$dispatch('open-modal', 'add-service')"
                        class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        {{ __('Add Service') }}
                    </button>
                </div>
            </div>

            <!-- Services Table -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Service Management') }}
                        </h3>
                        <span class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                            {{ locale_num($services->total()) }}
                        </span>
                    </div>

                    <x-table-search 
                        :action="route('admin.services.index')" 
                        :placeholder="__('Search services...')" 
                        :autocomplete-url="route('admin.services.index')" 
                    />
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[900px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Name') }}</th>
                                <th class="px-6 py-4">{{ __('Description') }}</th>
                                <th class="px-6 py-4">{{ __('Required Documents') }}</th>
                                <th class="px-6 py-4">{{ __('Features') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($services as $service)
                                <tr
                                    class="group hover:bg-linear-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <!-- Name -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="relative shrink-0">
                                                @if ($service->logo_path)
                                                    <img src="{{ asset('storage/' . $service->logo_path) }}"
                                                        alt="{{ $service->name }} Logo"
                                                        class="w-11 h-11 rounded-xl object-contain bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-sm group-hover:shadow-md transition-shadow duration-200">
                                                @else
                                                    <div
                                                        class="w-11 h-11 rounded-xl bg-linear-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 shadow-sm group-hover:shadow-md transition-shadow duration-200">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1.5"
                                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                @endif
                                                <span
                                                    class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-slate-800 {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600' }}"></span>
                                            </div>
                                            <div>
                                                <p
                                                    class="font-bold text-slate-900 dark:text-white text-sm leading-tight group-hover:text-slate-700 dark:group-hover:text-slate-200 transition-colors">
                                                    {{ $service->name }}
                                                </p>
                                                <p
                                                    class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500 mt-0.5">
                                                    ID: #{{ $service->id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Description -->
                                    <td class="px-6 py-5 text-slate-500 dark:text-slate-400 text-sm max-w-xs">
                                        <p class="line-clamp-2 leading-relaxed">
                                            {{ Str::limit($service->description, 60) }}</p>
                                    </td>

                                    <!-- Required Documents -->
                                    <td class="px-6 py-5">
                                        <div class="flex flex-wrap gap-1.5 max-w-xs">
                                            @if ($service->required_documents && count($service->required_documents) > 0)
                                                @foreach ($service->required_documents as $doc)
                                                    @php
                                                        $docColors = [
                                                            'address' =>
                                                                'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                                                            'ktp' =>
                                                                'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800',
                                                            'npwp' =>
                                                                'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
                                                            'siup' =>
                                                                'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-900/30 dark:text-purple-300 dark:border-purple-800',
                                                            'tdp' =>
                                                                'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800',
                                                            'skdp' =>
                                                                'bg-cyan-50 text-cyan-700 border-cyan-200 dark:bg-cyan-900/30 dark:text-cyan-300 dark:border-cyan-800',
                                                            'company_profile' =>
                                                                'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:border-indigo-800',
                                                            'photo' =>
                                                                'bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-900/30 dark:text-orange-300 dark:border-orange-800',
                                                        ];
                                                        $colorClass =
                                                            $docColors[strtolower($doc)] ??
                                                            'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600';
                                                    @endphp
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $colorClass }} transition-all duration-200 hover:scale-105">
                                                        {{ __($doc === 'address' ? 'Company/Personal Address' : strtoupper($doc)) }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500 font-medium italic">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                                        </path>
                                                    </svg>
                                                    {{ __('None') }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Features -->
                                    <td class="px-6 py-5">
                                        @if ($service->features && count($service->features) > 0)
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold">
                                                {{ locale_num(count($service->features)) }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 text-xs text-slate-400 dark:text-slate-500">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                                {{ __('No features') }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.services.plans', $service->id) }}"
                                                title="{{ __('Manage Plans') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300 text-xs font-bold hover:bg-amber-100 dark:hover:bg-amber-800/40 hover:border-amber-300 dark:hover:border-amber-700 transition-all duration-200 hover:shadow-sm group/action">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                                    </path>
                                                </svg>
                                                <span class="hidden xl:inline">{{ __('Plans') }}</span>
                                            </a>

                                            <button
                                                data-service="{{ json_encode([
                                                    'id' => $service->id,
                                                    'name' => $service->name,
                                                    'description' => $service->description,
                                                    'features' => implode("\n", $service->features ?? []),
                                                    'required_documents' => $service->required_documents ?? [],
                                                ]) }}"
                                                @click="serviceToEdit = JSON.parse($el.getAttribute('data-service')); $dispatch('open-modal', 'edit-service')"
                                                title="{{ __('Edit Service') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 dark:hover:bg-blue-800/40 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-200 hover:shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                                <span class="hidden xl:inline">{{ __('Edit') }}</span>
                                            </button>

                                            <button
                                                @click="serviceToDelete = '{{ $service->id }}'; $dispatch('open-modal', 'delete-service')"
                                                title="{{ __('Delete Service') }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-bold hover:bg-rose-100 dark:hover:bg-rose-800/40 hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-200 hover:shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                <span class="hidden xl:inline">{{ __('Delete') }}</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No services found') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('Try adjusting your filters or create a new service.') }}</p>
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
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($services->total()) }}</span>
                        {{ __('services') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $services->links() }}
                    </div>
                </div>
            </div>

            <!-- Responsive Table to Card CSS -->
            <style>
                @media (max-width: 768px) {

                    .premium-card table,
                    .premium-card thead,
                    .premium-card tbody,
                    .premium-card th,
                    .premium-card td,
                    .premium-card tr {
                        display: block;
                    }

                    .premium-card thead tr {
                        display: none;
                    }

                    .premium-card tbody tr {
                        margin-bottom: 1rem;
                        border: 1px solid #e2e8f0;
                        border-radius: 1rem;
                        padding: 1rem;
                        background: #fafafa;
                    }

                    .dark .premium-card tbody tr {
                        border-color: #334155;
                        background: #1e293b;
                    }

                    .premium-card tbody tr:hover {
                        background: #f1f5f9;
                    }

                    .dark .premium-card tbody tr:hover {
                        background: #1e293b;
                    }

                    .premium-card td {
                        display: flex;
                        flex-direction: column;
                        padding: 0.5rem 0;
                        border: none !important;
                        border-bottom: 1px solid #f1f5f9 !important;
                        text-align: left !important;
                    }

                    .dark .premium-card td {
                        border-bottom-color: #334155 !important;
                    }

                    .premium-card td:last-child {
                        border-bottom: none !important;
                    }

                    .premium-card td::before {
                        content: attr(data-label);
                        font-weight: 800;
                        text-transform: uppercase;
                        font-size: 0.65rem;
                        letter-spacing: 0.08em;
                        color: #94a3b8;
                        margin-bottom: 0.375rem;
                    }

                    .dark .premium-card td::before {
                        color: #64748b;
                    }

                    .premium-card .min-w-\[900px\] {
                        min-width: unset !important;
                    }
                }

                @media (max-width: 480px) {
                    .premium-card tbody tr {
                        padding: 0.75rem;
                        border-radius: 0.75rem;
                    }
                }
            </style>

        </div>

        <!-- Add Service Modal -->
        <x-premium-modal name="add-service" :title="__('Add New Service')" :raw="true">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1">
                @csrf
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Service Name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"
                                placeholder="{{ __('e.g. Premium Web Hosting') }}">
                        </div>

                        <div class="md:col-span-2">
                            <x-file-upload 
                                name="logo" 
                                id="add_service_logo" 
                                accept="image/*" 
                                :maxSize="2" 
                                :label="__('Service Logo / Icon')" 
                                :hint="__('PNG, JPG, WebP, SVG (Maks. 2MB)')" 
                            />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Description') }} <span class="text-rose-500">*</span></label>
                            <textarea name="description" required rows="3"
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"
                                placeholder="{{ __('Describe the service...') }}"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Features (One per line)') }}</label>
                            <textarea name="features" rows="4"
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"
                                placeholder="{{ __('Feature 1&#10;Feature 2&#10;Feature 3') }}"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">{{ __('Required Documents') }}</label>
                            <div class="flex flex-wrap gap-3">
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="ktp"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">KTP (NIK)</span>
                                </label>
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="nib"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">NIB</span>
                                </label>
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="npwp"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">NPWP</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'add-service')"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Save Service') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Edit Service Modal -->
        <x-premium-modal name="edit-service" :title="__('Edit Service')" :raw="true">
            <form :action="'{{ url('admin/services') }}/' + serviceToEdit.id" method="POST"
                enctype="multipart/form-data" class="flex flex-col flex-1">
                @csrf
                @method('PATCH')
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Service Name') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" x-model="serviceToEdit.name" required
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400">
                        </div>

                        <div class="md:col-span-2">
                            <x-file-upload 
                                name="logo" 
                                id="edit_service_logo" 
                                accept="image/*" 
                                :maxSize="2" 
                                :label="__('Service Logo / Icon')" 
                                :hint="__('PNG, JPG, WebP, SVG (Maks. 2MB)')" 
                            />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Description') }} <span class="text-rose-500">*</span></label>
                            <textarea name="description" x-model="serviceToEdit.description" required rows="3"
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Features (One per line)') }}</label>
                            <textarea name="features" x-model="serviceToEdit.features" rows="4"
                                class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400"></textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">{{ __('Required Documents') }}</label>
                            <div class="flex flex-wrap gap-3">
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="ktp"
                                        x-model="serviceToEdit.required_documents"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">KTP (NIK)</span>
                                </label>
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="nib"
                                        x-model="serviceToEdit.required_documents"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">NIB</span>
                                </label>
                                <label class="inline-flex items-center gap-2.5 px-3.5 py-2.5 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                                    <input type="checkbox" name="required_documents[]" value="npwp"
                                        x-model="serviceToEdit.required_documents"
                                        class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 bg-white dark:bg-slate-900">
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">NPWP</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'edit-service')"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Update Service') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Delete Service Modal -->
        <x-premium-modal name="delete-service" :title="__('Confirm Delete')" maxWidth="md" :raw="true"
            icon='<svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v2M4 7h16"></path></svg>'>
            <form :action="'{{ url('admin/services') }}/' + serviceToDelete" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('DELETE')
                <div class="p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ __('Are you sure you want to delete this service? This action cannot be undone.') }}</p>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'delete-service')"
                        class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-rose-600 rounded-lg hover:bg-rose-700 transition-colors shadow-sm focus:ring-4 focus:ring-rose-500/30">
                        {{ __('Delete') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

    </div>
</x-app-layout>
