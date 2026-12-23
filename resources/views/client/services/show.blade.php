<x-app-layout>
    <x-slot name="header">
        {{ __('Select Service Configuration') }}
    </x-slot>

    <div class="space-y-12">
        <!-- Service Hero -->
        <div class="premium-card bg-white dark:bg-slate-800 rounded-[3rem] p-10 md:p-16 relative overflow-hidden border border-slate-100 dark:border-slate-700">
            <div class="absolute top-0 right-0 w-1/3 h-full bg-slate-50 dark:bg-slate-700/20 flex items-center justify-center opacity-50">
                <svg class="w-64 h-64 text-slate-100 dark:text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            
            <div class="relative z-10 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 border border-blue-100 dark:border-blue-800 text-blue-600 dark:text-blue-400 text-[10px] font-black uppercase tracking-widest mb-6">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Enterprise Solutions
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight mb-6">{{ $service->name }}</h2>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium">{{ $service->description }}</p>
                
                <div class="mt-8 flex flex-wrap gap-6">
                    <div class="flex items-center gap-2 text-slate-400 dark:text-slate-500 text-xs font-black uppercase tracking-widest">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Uptime 99.9%
                    </div>
                    <div class="flex items-center gap-2 text-slate-400 dark:text-slate-500 text-xs font-black uppercase tracking-widest">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        24/7 Priority Support
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Management / Pricing Plans -->
        <div class="pt-8">
            @php
                $daysLeft = $activeAccount ? ceil(now()->floatDiffInDays($activeAccount->active_until)) : null;
                $canRenew = !$activeAccount || $daysLeft <= 5;
            @endphp

            @if($activeAccount)
                <div class="max-w-4xl mx-auto mb-16">
                    <div class="premium-card bg-slate-900 dark:bg-slate-800 rounded-[3rem] p-12 relative overflow-hidden shadow-2xl shadow-blue-600/10">
                        <div class="absolute top-0 right-0 p-12 opacity-10">
                            <svg class="w-32 h-32 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                        </div>
                        
                        <div class="relative z-10">
                            <h3 class="text-2xl font-black text-white mb-8 flex items-center gap-3">
                                <span class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                </span>
                                {{ __('Active Service Details') }}
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <div class="space-y-2">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('Admin Username') }}</span>
                                    <div class="text-xl font-black text-white tracking-tight flex items-center gap-2 group">
                                        {{ $activeAccount->username }}
                                        <button class="opacity-0 group-hover:opacity-100 transition-opacity text-blue-400 hover:text-blue-300">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('Admin Password') }}</span>
                                    <div class="text-xl font-black text-white tracking-tight flex items-center gap-2 group" x-data="{ show: false }">
                                        <span x-text="show ? '{{ $activeAccount->password }}' : '••••••••'"></span>
                                        <button @click="show = !show" class="text-slate-500 hover:text-white transition-colors">
                                            <svg class="w-4 h-4" x-show="!show" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            <svg class="w-4 h-4" x-show="show" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.888 9.888L3 3m18 18l-6.888-6.888"></path></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ __('Active Until') }}</span>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xl font-black text-white tracking-tight">{{ $activeAccount->active_until->format('d M Y') }}</span>
                                        <span class="px-2 py-0.5 rounded bg-blue-600/20 text-blue-400 text-[9px] font-black uppercase tracking-widest border border-blue-600/30">
                                            {{ $daysLeft }} {{ __('Days Left') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            @if(!$canRenew)
                                <div class="mt-10 p-6 bg-white/5 rounded-3xl border border-white/10 flex flex-col md:flex-row items-center justify-between gap-6">
                                    <p class="text-[11px] text-slate-400 font-medium max-w-md italic">
                                        {{ __('License renewal option will be available when your subscription is less than 5 days from expiration. For early renewal, please contact superadmin.') }}
                                    </p>
                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('client.tickets.create', [
                                            'subject' => __('Early Renewal Request: :name', ['name' => $service->name]),
                                            'priority' => 'medium',
                                            'message' => __('I would like to request an early renewal for my :name service (Service ID: :service_id, Account ID: :id).', ['name' => $service->name, 'service_id' => $service->id, 'id' => $activeAccount->id])
                                        ]) }}" class="px-6 py-3 bg-blue-600/10 text-blue-400 hover:bg-blue-600 hover:text-white border border-blue-600/30 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            {{ __('Request Early Renewal') }}
                                        </a>
                                        <div class="flex items-center gap-2 text-slate-500 font-black text-[10px] uppercase tracking-widest">
                                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ __('Locked') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @if($canRenew)
                <div class="text-center max-w-xl mx-auto mb-16">
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight mb-4">
                        {{ $activeAccount ? __('Extend Your License') : __('Select License Plan') }}
                    </h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium leading-relaxed">{{ __('Select the subscription duration that best suits your budget and long-term operational needs.') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    @foreach($service->plans as $plan)
                        <div class="premium-card bg-white dark:bg-slate-800 p-10 rounded-[3rem] flex flex-col h-full relative transition-all duration-500 group hover:-translate-y-2 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none {{ $plan->duration_months == 12 ? 'ring-2 ring-blue-600' : '' }}">
                            @if($plan->duration_months == 12)
                                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-[9px] font-black px-6 py-2 rounded-full tracking-[0.2em] shadow-xl shadow-blue-600/40 z-20">
                                    {{ __('RECOMMENDED') }}
                                </div>
                            @endif
                            
                            <div class="mb-10">
                                <h4 class="text-xl font-black text-slate-900 dark:text-white mb-4 tracking-tight">{{ $plan->name }}</h4>
                                <div class="flex flex-col">
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-xs font-black text-slate-900 dark:text-white">Rp</span>
                                        <span class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ number_format($plan->price_in_idr, 0, ',', '.') }}</span>
                                    </div>
                                    <span class="text-slate-400 dark:text-slate-500 text-[10px] font-black uppercase tracking-[0.2em] mt-2">/ {{ $plan->duration_months }} {{ __('months') }}</span>
                                </div>
                            </div>

                            <ul class="space-y-5 mb-12 flex-grow">
                                @if($plan->features)
                                    @foreach($plan->features as $feature)
                                        <li class="flex items-start gap-4 text-xs font-bold text-slate-600 dark:text-slate-300">
                                            <div class="w-5 h-5 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                @else
                                    <li class="flex items-start gap-4 text-xs font-bold text-slate-600 dark:text-slate-300">
                                        <div class="w-5 h-5 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        {{ __('Full license for') }} {{ $plan->duration_months }} {{ __('months') }}
                                    </li>
                                    <li class="flex items-start gap-4 text-xs font-bold text-slate-600 dark:text-slate-300">
                                        <div class="w-5 h-5 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        {{ __('Regular system updates') }}
                                    </li>
                                    <li class="flex items-start gap-4 text-xs font-bold text-slate-600 dark:text-slate-300">
                                        <div class="w-5 h-5 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        {{ __('Complete technical documentation') }}
                                    </li>
                                @endif
                            </ul>

                            <form action="{{ route('client.cart.add') }}" method="POST" class="mt-auto">
                                @csrf
                                <input type="hidden" name="service_id" value="{{ $service->id }}">
                                <input type="hidden" name="service_plan_id" value="{{ $plan->id }}">
                                <div class="group relative">
                                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur opacity-25 group-hover:opacity-75 transition duration-300"></div>
                                    <button type="submit" class="relative w-full py-5 {{ $plan->duration_months == 12 ? 'bg-blue-600' : 'bg-slate-900 dark:bg-slate-700' }} text-white text-center rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                                        {{ $activeAccount ? __('Extend License') : __('Select This Plan') }}
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pt-12 text-center">
            <a href="{{ route('client.services.browse') }}" class="group inline-flex items-center gap-3 px-8 py-4 rounded-full bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:text-blue-600 dark:hover:text-blue-400 transition-all duration-300">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                {{ __('Back to Dashboard') }}
            </a>
        </div>
    </div>
</x-app-layout>
