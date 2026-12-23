<x-app-layout>
    <x-slot name="header">
        {{ __('Order New Service') }}
    </x-slot>

    <div class="space-y-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($services as $service)
                <div class="premium-card p-10 rounded-[3rem] flex flex-col h-full bg-white dark:bg-slate-800 relative overflow-hidden group border border-slate-100 dark:border-slate-700 shadow-2xl shadow-slate-200/50 dark:shadow-none transition-all duration-500 hover:-translate-y-2">
                    <!-- Background Glow -->
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-600/5 rounded-full blur-3xl group-hover:bg-blue-600/10 transition-colors duration-500"></div>
                    
                    <!-- Popular Badge -->
                    @if($service->is_popular)
                        <div class="absolute top-8 right-8">
                            <span class="inline-flex items-center px-4 py-1.5 bg-blue-600 text-white text-[9px] font-black uppercase tracking-[0.2em] rounded-full shadow-lg shadow-blue-600/20">
                                {{ __('Best Seller') }}
                            </span>
                        </div>
                    @endif

                    <!-- Icon -->
                    <div class="relative w-16 h-16 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-2xl flex items-center justify-center mb-8 group-hover:bg-blue-600 group-hover:text-white group-hover:rotate-6 transition-all duration-500 shadow-inner overflow-hidden">
                        @if($service->logo_path)
                            <img src="{{ asset('storage/' . $service->logo_path) }}" alt="{{ $service->name }} Icon" class="w-full h-full object-contain p-2">
                        @else
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        @endif
                    </div>
                    
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white mb-4 tracking-tight">{{ $service->name }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-xs font-bold leading-relaxed mb-8">{{ $service->description }}</p>
                    
                    <!-- Features List -->
                    <div class="space-y-4 mb-10">
                        @if($service->features)
                            @foreach($service->features as $feature)
                                <div class="flex items-start gap-3 group/item">
                                    <div class="w-5 h-5 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 mt-0.5 group-hover/item:bg-blue-600 transition-colors duration-300">
                                        <svg class="w-3 h-3 text-blue-600 dark:text-blue-400 group-hover/item:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">{{ $feature }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="pt-8 border-t border-slate-100 dark:border-slate-700/50 mt-auto">
                        @if($service->plans->count() > 0)
                            <div class="flex flex-col mb-6">
                                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-1">{{ __('Starting from') }}</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xs font-black text-slate-900 dark:text-white">Rp</span>
                                    <span class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter">{{ number_format($service->plans->map(fn($p) => $p->price_in_idr)->min(), 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endif
                        <a href="{{ route('client.services.show', $service->id) }}" class="group relative block w-full">
                            <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                            <button class="relative w-full py-5 bg-slate-900 dark:bg-blue-600 text-white text-center rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                {{ __('Choose Service') }}
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
