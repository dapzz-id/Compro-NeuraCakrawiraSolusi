<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Neura Cakrawira Solusi is a technology company engaged in software development and IT solutions for enterprise business needs.">
    <meta name="keywords" content="Neura Cakrawira Solusi, NCS, IT Enterprise, Software Development, IT Solutions, Enterprise Business, Cakrawira, Solusi, Teknologi, Perangkat Lunak, Software Company, IT Company, Enterprise Solutions, Digital Transformation, Cloud Computing, Data Analytics, AI, Machine Learning, Big Data, Business Intelligence, CRM, ERP, HRIS, POS, Supply Chain Management, Inventory Management, Financial Management, Project Management, Mobile Development, Web Development, System Integration, IT Consulting, IT Support, IT Security, Blockchain, IoT, Big Data Analytics, Data Warehouse, Data Lake, Data Governance, Data Quality, Data Security, Data Privacy, Data Protection, Data Compliance, Data Sovereignty, Data Residency, Data Localization">
    <meta name="author" content="Neura Cakrawira Solusi">
    <title>Neura Cakrawira Solusi - Solusi IT Enterprise</title>
    <link rel="icon" href="{{ asset('src/ncs_logo.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
        .bg-pattern { background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px); background-size: 24px 24px; }
        .dark .bg-pattern { background-image: radial-gradient(#1e293b 1px, transparent 1px); }
        .premium-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .premium-card:hover { transform: translateY(-8px); }
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
    </style>
</head>
<body class="antialiased bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 bg-pattern flex flex-col min-h-screen">
@php
    $servicesSlug = __('nav_slug_services');
    $aboutSlug = __('nav_slug_about');
    $contactSlug = __('nav_slug_contact');

    $servicesAliases = ['solusi', 'produk-layanan', 'products-services', 'services', '製品とサービス', '产品与服务', 'chanpin-fuwu', 'seihin-service'];
    $aboutAliases = ['tentang', 'tentang-kami', 'about', 'about-us', '会社概要', '关于我们', 'guanyu-women', 'kaisha-gaiyou'];
    $contactAliases = ['kontak', 'hubungi-kami', 'contact', 'contact-us', 'お問い合わせ', '联系我们', 'lianxi-women', 'otoiawase'];
@endphp

    <!-- Header -->
    <header class="fixed w-full bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/80 z-50 shadow-sm shadow-slate-900/5 dark:shadow-black/20">
        <div class="w-full px-6 sm:px-8 lg:px-12 py-1">
            <div class="flex lg:grid lg:grid-cols-3 justify-between items-center h-20">
                <!-- Bagian Kiri: Logo -->
                <div class="flex items-center gap-4 justify-self-start">
                    <img src="{{ asset('src/ncs_logo.webp') }}" alt="Logo" class="h-11 w-auto dark:brightness-110">
                    <div class="hidden sm:block">
                        <span class="text-xl font-black tracking-tighter text-slate-900 dark:text-white uppercase leading-none block">Neura</span>
                        <span class="text-xs font-bold tracking-[0.2em] text-blue-600 dark:text-blue-400 uppercase leading-none mt-1 block">Cakrawira Solusi</span>
                    </div>
                </div>

                <!-- Bagian Tengah: Desktop Nav -->
                <nav class="hidden lg:flex items-center justify-center gap-8 xl:gap-10 justify-self-center">
                    <a href="#{{ $servicesSlug }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('Products & Services') }}</a>
                    <a href="#{{ $aboutSlug }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('About Us') }}</a>
                    <a href="#{{ $contactSlug }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('Contact Us') }}</a>
                </nav>

                <!-- Bagian Kanan: Action Group (Language, Theme, Auth) -->
                <div class="flex items-center justify-end gap-3 sm:gap-4 justify-self-end">
                    <!-- Language Dropdown -->
                    <div class="relative group hidden sm:block">
                        <button aria-label="{{ __('Change language') }}" aria-haspopup="true" aria-expanded="false" class="p-2.5 px-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-blue-600 hover:text-white transition-all flex items-center gap-2 font-bold text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                            <span class="uppercase font-extrabold">{{ strtoupper(app()->getLocale()) }}</span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-100 dark:border-slate-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[60] overflow-hidden">
                            <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-3 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <span class="text-xs md:text-sm font-bold dark:text-white">Bahasa Indonesia</span>
                            </a>
                            <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-3 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <span class="text-xs md:text-sm font-bold dark:text-white">English</span>
                            </a>
                            <a href="{{ route('locale.switch', 'ja') }}" class="flex items-center gap-3 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <span class="text-xs md:text-sm font-bold dark:text-white">日本語 (Japanese)</span>
                            </a>
                            <a href="{{ route('locale.switch', 'zh_CN') }}" class="flex items-center gap-3 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                <span class="text-xs md:text-sm font-bold dark:text-white">简体中文 (Simplified Chinese)</span>
                            </a>
                        </div>
                    </div>

                    <!-- Theme Toggle -->
                    <button id="theme-toggle" aria-label="{{ __('Toggle dark mode') }}" class="p-2.5 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-amber-400 hover:text-white dark:hover:bg-blue-600 transition-all">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>

                    <!-- Auth Buttons -->
                    <div class="hidden sm:flex items-center gap-3 ml-1">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-slate-900 dark:bg-blue-600 text-white rounded-2xl font-bold text-xs uppercase tracking-wider hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-xl shadow-slate-900/10 dark:shadow-blue-600/20 whitespace-nowrap">
                                    {{ __('Client Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-2.5 bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 rounded-2xl font-bold text-xs uppercase tracking-wider hover:border-blue-600 dark:hover:border-blue-400 transition-all whitespace-nowrap">
                                    {{ __('Login') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-slate-900 dark:bg-blue-600 text-white rounded-2xl font-bold text-xs uppercase tracking-wider hover:bg-blue-600 dark:hover:bg-blue-700 transition-all whitespace-nowrap">
                                        {{ __('Register') }}
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" aria-label="{{ __('Toggle mobile menu') }}" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden p-2.5 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 dark:border-slate-800">
            <div class="px-6 py-6 space-y-4">
                <a href="#{{ $servicesSlug }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('Products & Services') }}</a>
                <a href="#{{ $aboutSlug }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('About Us') }}</a>
                <a href="#{{ $contactSlug }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('Contact Us') }}</a>
                
                <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex flex-col gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full px-6 py-3 bg-slate-900 dark:bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest text-center">
                                {{ __('Client Dashboard') }}
                            </a>
                        @else
                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('login') }}" class="w-full px-6 py-3 bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 rounded-xl font-black text-xs uppercase tracking-widest text-center">
                                    {{ __('Login') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="w-full px-6 py-3 bg-slate-900 dark:bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest text-center">
                                        {{ __('Register') }}
                                    </a>
                                @endif
                            </div>
                        @endauth
                    @endif
                </div>

                <!-- Mobile Language Dropdown -->
                <div x-data="{ open: false }" class="relative mt-4">
                    <button @click="open = !open" type="button" class="w-full flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition-all text-xs font-bold shadow-sm">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                            <span class="truncate">
                                @if(app()->getLocale() == 'id') Bahasa Indonesia (ID)
                                @elseif(app()->getLocale() == 'en') English (EN)
                                @elseif(app()->getLocale() == 'ja') 日本語 (JA)
                                @elseif(app()->getLocale() == 'zh_CN') 简体中文 (Simplified Chinese)
                                @else {{ strtoupper(app()->getLocale()) }}
                                @endif
                            </span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="open" 
                         style="display: none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         @click.away="open = false" 
                         class="mt-2 w-full bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-lg space-y-1 p-1.5">
                        <a href="{{ route('locale.switch', 'id') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'id') bg-blue-600 text-white shadow-md shadow-blue-600/20 @else text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-700 @endif">
                            <span>Bahasa Indonesia</span>
                            <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded bg-black/10 dark:bg-white/10">ID</span>
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'en') bg-blue-600 text-white shadow-md shadow-blue-600/20 @else text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-700 @endif">
                            <span>English</span>
                            <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded bg-black/10 dark:bg-white/10">EN</span>
                        </a>
                        <a href="{{ route('locale.switch', 'ja') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'ja') bg-blue-600 text-white shadow-md shadow-blue-600/20 @else text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-700 @endif">
                            <span>日本語 (Japanese)</span>
                            <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded bg-black/10 dark:bg-white/10">JA</span>
                        </a>
                        <a href="{{ route('locale.switch', 'zh_CN') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'zh_CN') bg-blue-600 text-white shadow-md shadow-blue-600/20 @else text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-700 @endif">
                            <span>简体中文 (Simplified Chinese)</span>
                            <span class="text-[10px] uppercase font-black px-2 py-0.5 rounded bg-black/10 dark:bg-white/10">ZH - 简体</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow pt-32 md:pt-36 pb-20 md:pb-28 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 dark:bg-blue-900/30 border border-blue-100 dark:border-blue-800 text-blue-600 dark:text-blue-400 text-xs font-bold uppercase tracking-wider mb-6">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span> {{ __('Enterprise Grade Systems') }}
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black text-slate-900 dark:text-white tracking-tight leading-tight mb-5">
                        {{ __('Accelerate') }} <span class="text-blue-600 dark:text-blue-400">{{ __('Digital') }}</span><br>
                        {{ __('At Business Scale') }}.
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mb-8 leading-relaxed max-w-xl mx-auto lg:mx-0 font-normal">
                        {{ __('Neura Cakrawira Solusi delivers enterprise-class software infrastructure. From custom internal systems to integrated SaaS platforms.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <a href="#{{ $servicesSlug }}" class="w-full sm:w-auto text-center px-8 py-4 bg-slate-900 dark:bg-blue-600 text-white rounded-[1.25rem] font-bold text-xs uppercase tracking-wider hover:scale-105 transition-all shadow-xl shadow-slate-900/20 dark:shadow-blue-600/20">
                            {{ __('Explore Products') }}
                        </a>
                        <a href="#{{ $contactSlug }}" class="w-full sm:w-auto text-center px-8 py-4 bg-white dark:bg-slate-800 text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 rounded-[1.25rem] font-bold text-xs uppercase tracking-wider hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                            {{ __('Free Consultation') }}
                        </a>
                    </div>
                </div>
                
                <div class="hidden lg:block relative">
                    <div class="absolute inset-0 bg-blue-600/10 dark:bg-blue-400/10 blur-[120px] rounded-full"></div>
                    <div class="relative premium-card bg-white dark:bg-slate-800 p-7 md:p-9 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 shadow-2xl shadow-slate-200/60 dark:shadow-none">
                        <!-- Window Header -->
                        <div class="flex items-center justify-between mb-6 border-b border-slate-100 dark:border-slate-700/60 pb-5">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                <span class="ml-2 text-xs font-black tracking-tight text-slate-900 dark:text-white uppercase">Neura Cakrawira Solusi</span>
                            </div>
                            <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/60 dark:border-emerald-800/60 text-emerald-600 dark:text-emerald-400 text-[10px] font-black uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>99.9% Uptime SLA</span>
                            </div>
                        </div>

                        <!-- Mockup Category Filter Bar (E-Commerce Tech style) -->
                        <div class="flex items-center justify-between gap-3 mb-5 p-2 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800/80">
                            <div class="flex items-center gap-2 pl-2 text-slate-400 text-xs font-medium min-w-0">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span class="text-[11px] text-slate-400 dark:text-slate-500 truncate">{{ __('Search tech services & products...') }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="px-2.5 py-1 bg-blue-600 text-white rounded-xl text-[10px] font-bold shadow-sm shadow-blue-600/30">All</span>
                                <span class="px-2.5 py-1 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-[10px] font-semibold border border-slate-200/60 dark:border-slate-700">SaaS</span>
                                <span class="px-2.5 py-1 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-[10px] font-semibold border border-slate-200/60 dark:border-slate-700">Custom Dev</span>
                            </div>
                        </div>

                        <!-- 3 Service / Product Mini Cards -->
                        <div class="grid grid-cols-3 gap-3.5 mb-5 items-stretch">
                            <!-- Card 1: Custom App Dev -->
                            <a href="#{{ $contactSlug }}" class="group/card p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-700/60 hover:border-blue-500/60 dark:hover:border-blue-500/60 transition-all hover:shadow-md hover:-translate-y-0.5 flex flex-col h-full block">
                                <div class="flex-grow flex flex-col">
                                    <div class="flex items-center justify-between mb-2.5 h-8">
                                        <div class="w-8 h-8 rounded-xl bg-blue-500/10 dark:bg-blue-400/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded-md bg-blue-100/70 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">App</span>
                                    </div>
                                    <div class="text-xs font-bold text-slate-900 dark:text-white leading-snug mb-1 min-h-[2.5rem] flex items-start">{{ __('Custom App Development') }}</div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mb-2 leading-tight min-h-[1.75rem] flex items-start">{{ __('iOS, Android & Web Systems') }}</div>
                                </div>
                                <div class="pt-2.5 border-t border-slate-200/60 dark:border-slate-800 flex flex-col gap-1.5 mt-auto">
                                    <div class="h-4 flex items-center text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500">Custom Dev</div>
                                    <div class="w-full h-9 px-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 group-hover/card:bg-blue-600 group-hover/card:text-white font-bold text-[11px] text-center transition-all flex items-center justify-center gap-1 shadow-sm whitespace-nowrap">
                                        <span>{{ __('Consultation') }}</span>
                                        <span class="group-hover/card:translate-x-0.5 transition-transform">→</span>
                                    </div>
                                </div>
                            </a>

                            <!-- Card 2: Satu Sekolah SaaS (Flagship) -->
                            <a href="#{{ $servicesSlug }}" class="group/card p-3.5 rounded-2xl bg-blue-50/60 dark:bg-blue-950/40 border border-blue-200/70 dark:border-blue-800/60 hover:border-blue-500 transition-all hover:shadow-md hover:-translate-y-0.5 relative overflow-hidden flex flex-col h-full block">
                                <div class="absolute top-0 right-0 bg-blue-600 text-white text-[8px] font-black uppercase tracking-wider px-2 py-0.5 rounded-bl-lg">Top Product</div>
                                <div class="flex-grow flex flex-col">
                                    <div class="flex items-center justify-between mb-2.5 h-8">
                                        <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-md shadow-blue-600/30 shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                        </div>
                                    </div>
                                    <div class="text-xs font-bold text-slate-900 dark:text-white leading-snug mb-1 min-h-[2.5rem] flex items-start">Satu Sekolah</div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mb-2 leading-tight min-h-[1.75rem] flex items-start">{{ __('Smart School ERP & LMS') }}</div>
                                </div>
                                <div class="pt-2.5 border-t border-blue-200/60 dark:border-blue-800/60 flex flex-col gap-1.5 mt-auto">
                                    <div class="h-4 flex items-center text-[10px] font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400">SaaS Ready</div>
                                    <div class="w-full h-9 px-2 rounded-xl bg-blue-600 text-white font-bold text-[11px] text-center transition-all shadow-md shadow-blue-600/25 group-hover/card:bg-blue-700 flex items-center justify-center gap-1 whitespace-nowrap">
                                        <span>{{ __('Subscribe') }}</span>
                                        <span class="group-hover/card:translate-x-0.5 transition-transform">→</span>
                                    </div>
                                </div>
                            </a>

                            <!-- Card 3: Enterprise Cloud & ERP -->
                            <a href="#{{ $servicesSlug }}" class="group/card p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-700/60 hover:border-purple-500/60 dark:hover:border-purple-500/60 transition-all hover:shadow-md hover:-translate-y-0.5 flex flex-col h-full block">
                                <div class="flex-grow flex flex-col">
                                    <div class="flex items-center justify-between mb-2.5 h-8">
                                        <div class="w-8 h-8 rounded-xl bg-purple-500/10 dark:bg-purple-400/10 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded-md bg-purple-100/70 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300">Infra</span>
                                    </div>
                                    <div class="text-xs font-bold text-slate-900 dark:text-white leading-snug mb-1 min-h-[2.5rem] flex items-start">{{ __('Enterprise Cloud & ERP') }}</div>
                                    <div class="text-[10px] text-slate-500 dark:text-slate-400 mb-2 leading-tight min-h-[1.75rem] flex items-start">{{ __('High-Scale Microservices') }}</div>
                                </div>
                                <div class="pt-2.5 border-t border-slate-200/50 dark:border-slate-800 flex flex-col gap-1.5 mt-auto">
                                    <div class="h-4 flex items-center text-[10px] font-extrabold uppercase tracking-wider text-purple-600 dark:text-purple-400">Scalable Infra</div>
                                    <div class="w-full h-9 px-2 rounded-xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 group-hover/card:bg-purple-600 group-hover/card:text-white font-bold text-[11px] text-center transition-all flex items-center justify-center gap-1 shadow-sm whitespace-nowrap">
                                        <span>{{ __('Details') }}</span>
                                        <span class="group-hover/card:translate-x-0.5 transition-transform">→</span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Bottom Showcase Bar: Live Delivery & Tech Stack -->
                        <div class="p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-900/80 border border-slate-100 dark:border-slate-800">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                            <span class="truncate">{{ __('Active Enterprise Deployments') }}</span>
                                            <span class="shrink-0 px-1.5 py-0.5 rounded bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 text-[9px] font-black uppercase">Verified</span>
                                        </div>
                                        <div class="text-[10px] text-slate-500 dark:text-slate-400 font-medium truncate">
                                            {{ __('End-to-End Security & High Availability') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Tech Badges -->
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="px-2 py-1 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-[10px] font-bold">Laravel</span>
                                    <span class="px-2 py-1 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-[10px] font-bold">Mobile App</span>
                                    <span class="px-2 py-1 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-[10px] font-bold">PostgreSQL</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Logos Section -->
        @if(isset($logos) && $logos->count() > 0)
            <section class="mt-16 md:mt-24 overflow-hidden bg-slate-50 dark:bg-slate-900/50 py-8 border-y border-slate-100 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-6 mb-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 text-center">{{ __('Trusted by Leading Companies') }}</p>
                </div>
                <div class="relative flex overflow-x-hidden w-full">
                    <!-- First track -->
                    <div class="flex shrink-0 items-center justify-around min-w-full animate-marquee" style="animation-duration: {{ max(15, $logos->count() * 5) }}s;">
                        @foreach($logos as $logo)
                            <div class="mx-6 flex-shrink-0 flex items-center justify-center">
                                <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="{{ $logo->name }}" class="h-9 md:h-11 object-contain hover:scale-105 transition-all duration-300">
                            </div>
                        @endforeach
                    </div>
                    <!-- Second track (identical copy for seamless looping) -->
                    <div class="flex shrink-0 items-center justify-around min-w-full animate-marquee" style="animation-duration: {{ max(15, $logos->count() * 5) }}s;" aria-hidden="true">
                        @foreach($logos as $logo)
                            <div class="mx-6 flex-shrink-0 flex items-center justify-center">
                                <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="{{ $logo->name }}" class="h-9 md:h-11 object-contain hover:scale-105 transition-all duration-300">
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Products Section -->
        <section id="{{ $servicesSlug }}" class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 mt-16 md:mt-24 scroll-mt-32 relative">
            @foreach($servicesAliases as $alias)
                @if($alias !== $servicesSlug)
                    <span id="{{ $alias }}" class="absolute top-0 scroll-mt-32 pointer-events-none"></span>
                @endif
            @endforeach
            <div class="text-center mb-12 md:mb-16">
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-black text-slate-900 dark:text-white mb-3 tracking-tight leading-tight">{{ __('Platform Services & Products') }}</h2>
                <p class="text-sm md:text-base text-slate-500 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed text-center px-4 font-normal">{{ __('Choose the service that best suits your business operational infrastructure needs.') }}</p>
            </div>

            <div class="grid grid-cols-1 @if($services->count() === 1) max-w-md mx-auto @elseif($services->count() === 2) md:grid-cols-2 max-w-3xl mx-auto @elseif($services->count() === 3) md:grid-cols-2 lg:grid-cols-3 max-w-5xl mx-auto @else md:grid-cols-2 lg:grid-cols-4 @endif gap-6 md:gap-8">
                @forelse($services as $service)
                    <article class="premium-card bg-white dark:bg-slate-800 rounded-[2.25rem] border border-slate-100 dark:border-slate-700 p-7 md:p-8 flex flex-col h-full relative overflow-hidden shadow-xl shadow-slate-100/50 dark:shadow-none hover:border-blue-600 dark:hover:border-blue-400 transition-all group {{ $service->is_popular ? 'ring-2 ring-blue-600 dark:ring-blue-400' : '' }}">
                        @if($service->is_popular)
                            <div class="absolute top-0 left-0 right-0 bg-blue-600 text-white text-[10px] md:text-[11px] font-black uppercase tracking-[0.2em] py-2 text-center">
                                {{ __('Best Seller') }}
                            </div>
                        @endif

                        @if(stripos($service->name, 'saas') !== false)
                            <div class="absolute top-7 right-7 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-[11px] font-bold uppercase tracking-wider px-3.5 py-1 rounded-full">SaaS</div>
                        @endif
                        
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-slate-50 dark:bg-slate-950 border border-slate-100 dark:border-slate-800 rounded-2xl flex items-center justify-center mb-5 text-slate-700 dark:text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all mt-3 overflow-hidden shrink-0">
                            @if($service->logo_path)
                                <img src="{{ asset('storage/' . $service->logo_path) }}" alt="{{ $service->name }} Icon" class="w-full h-full object-contain p-2">
                            @else
                                <svg class="w-7 h-7 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            @endif
                        </div>
                        
                        <h3 class="text-lg md:text-xl font-bold text-slate-900 dark:text-white mb-2.5 tracking-tight leading-snug">{{ __($service->name) }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 mb-5 leading-relaxed text-xs md:text-sm font-normal">{{ __($service->description) }}</p>
                        
                        <!-- Features -->
                        <ul class="space-y-3 mb-7 flex-grow">
                            @if($service->features && is_array($service->features))
                                @foreach($service->features as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <div class="w-4 h-4 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full flex items-center justify-center shrink-0 mt-0.5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <span class="text-xs md:text-sm text-slate-600 dark:text-slate-300 font-medium leading-normal">{{ __($feature) }}</span>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        
                        <div class="mt-auto pt-5 border-t border-slate-100 dark:border-slate-700/50">
                            @if($service->plans->count() > 0)
                                <div class="mb-4 flex flex-col gap-0.5">
                                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ __('Starting from') }}</span>
                                    <span class="text-base md:text-lg text-slate-900 dark:text-white font-bold">Rp {{ number_format($service->plans->map(fn($p) => $p->price_in_idr)->min(), 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <a href="{{ route('client.services.show', $service->id) }}" class="block w-full text-center bg-slate-900 dark:bg-slate-700 group-hover:bg-blue-600 text-white py-3.5 md:py-4 rounded-xl md:rounded-2xl font-bold text-xs uppercase tracking-wider transition-all shadow-md">
                                {{ __('Subscribe Now') }}
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-28 bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700">
                        <p class="text-slate-400 font-bold uppercase tracking-wider text-sm">{{ __('No services available at the moment.') }}</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- About Us Section -->
        <section id="{{ $aboutSlug }}" class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 mt-16 md:mt-24 scroll-mt-32 relative">
            @foreach($aboutAliases as $alias)
                @if($alias !== $aboutSlug)
                    <span id="{{ $alias }}" class="absolute top-0 scroll-mt-32 pointer-events-none"></span>
                @endif
            @endforeach
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="relative">
                    <div class="absolute -inset-10 bg-blue-600/5 dark:bg-blue-400/5 blur-[80px] rounded-full"></div>
                    <div class="relative bg-white dark:bg-slate-800 p-7 md:p-12 lg:p-14 rounded-[3rem] shadow-2xl border border-slate-100 dark:border-slate-700">
                        <div class="w-16 h-16 bg-blue-600 text-white rounded-[1.5rem] flex items-center justify-center mb-8 shadow-2xl shadow-blue-600/40">
                            <img src="{{ asset('src/ncs_logo.webp') }}" class="w-10 h-10" alt="">
                        </div>
                        <h2 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white mb-5 tracking-tight leading-tight">{{ __('Your Strategic Partner for Digital Transformation.') }}</h2>
                        <p class="text-sm md:text-base text-slate-600 dark:text-slate-400 mb-8 leading-relaxed font-normal">
                            {{ __("We are a technology consulting firm focused on enterprise-scale software development. With deep experience in business needs across various industries, we translate business complexities into elegant and scalable digital solutions.") }}
                        </p>
                        <div class="flex flex-wrap gap-2.5">
                            <span class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-full text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('Sustainable Innovation') }}</span>
                            <span class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-full text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('High Quality Code') }}</span>
                            <span class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-full text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('Enterprise Security') }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h2 class="text-xl md:text-3xl font-black text-slate-900 dark:text-white leading-tight tracking-tight mb-5">{{ __('Building Foundations for the Future.') }}</h2>
                    <p class="text-sm md:text-base text-slate-600 dark:text-slate-400 mb-8 leading-relaxed font-normal">{{ __('Our engineering team is dedicated to designing system architectures that not only solve today\'s problems but are ready for the challenges of tomorrow\'s business growth.') }}</p>
                    
                    <div class="space-y-6 md:space-y-8">
                        <div class="flex gap-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                <span class="text-lg md:text-xl font-black text-blue-600 dark:text-blue-400 group-hover:text-white">01</span>
                            </div>
                            <div>
                                <h3 class="text-base md:text-lg font-black text-slate-900 dark:text-white mb-1.5 tracking-tight leading-tight">{{ __('Deep Analysis & Planning') }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-xs md:text-sm font-normal">{{ __('We audit your workflow before writing a single line of code to ensure system accuracy.') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                <span class="text-lg md:text-xl font-black text-blue-600 dark:text-blue-400 group-hover:text-white">02</span>
                            </div>
                            <div>
                                <h3 class="text-base md:text-lg font-black text-slate-900 dark:text-white mb-1.5 tracking-tight leading-tight">{{ __('Agile & Transparent Execution') }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-xs md:text-sm font-normal">{{ __('An iterative development process allows you to see real progress periodically.') }}</p>
                            </div>
                        </div>
                        <div class="flex gap-5 group">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                <span class="text-lg md:text-xl font-black text-blue-600 dark:text-blue-400 group-hover:text-white">03</span>
                            </div>
                            <div>
                                <h3 class="text-base md:text-lg font-black text-slate-900 dark:text-white mb-1.5 tracking-tight leading-tight">{{ __('Post-Release Support') }}</h3>
                                <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-xs md:text-sm font-normal">{{ __('Our continuous service (SaaS) comes with a guarantee of non-stop maintenance.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="{{ $contactSlug }}" class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 mt-16 md:mt-24 mb-20 scroll-mt-32 relative">
            @foreach($contactAliases as $alias)
                @if($alias !== $contactSlug)
                    <span id="{{ $alias }}" class="absolute top-0 scroll-mt-32 pointer-events-none"></span>
                @endif
            @endforeach
            <div class="bg-blue-600 dark:bg-blue-700 rounded-[2.25rem] md:rounded-[3.5rem] px-6 py-10 md:p-16 lg:p-20 text-white overflow-hidden relative shadow-[0_40px_100px_-20px_rgba(37,99,235,0.4)]">
                <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-400/30 rounded-full blur-[120px] -mr-40 -mt-40"></div>
                <div class="relative z-10 grid lg:grid-cols-2 gap-10 md:gap-14 lg:gap-16 items-center">
                    <div>
                        <h2 class="text-xl md:text-3xl lg:text-4xl font-black mb-3 tracking-tight leading-tight">{{ __('Ready to Start Transformation?') }}</h2>
                        <p class="text-xs md:text-sm lg:text-base text-blue-100 mb-7 leading-relaxed font-normal opacity-95">{{ __('Discuss your system and infrastructure needs with our team of experts. We are ready to provide the most targeted solutions.') }}</p>
                        
                        <div class="space-y-5 md:space-y-6">
                            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
                                <div class="w-12 h-12 md:w-14 md:h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-blue-200">{{ __('Email Us') }}</p>
                                    <p class="text-sm md:text-base lg:text-lg font-bold break-all">neuracakrawira@yahoo.com</p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 text-center sm:text-left">
                                <div class="w-12 h-12 md:w-14 md:h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-blue-200">{{ __('Call Us') }}</p>
                                    <p class="text-sm md:text-base lg:text-lg font-bold break-all">+62 895-3831-07479</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-sm rounded-[2.25rem] px-6 py-7 md:p-10 lg:p-12 text-slate-900 dark:text-white shadow-2xl relative border border-white/20">
                        <form class="space-y-5">
                            <div class="space-y-4">
                                <div>
                                    <label for="company_name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5 ml-1">{{ __('Company Name') }}</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0V9a2 2 0 012-2h2a2 2 0 012 2v12"></path></svg>
                                        </div>
                                        <input type="text" id="company_name" name="company_name" class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-medium text-xs md:text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all text-slate-900 dark:text-white" placeholder="{{ __('e.g. PT. Maju Jaya') }}" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5 ml-1">{{ __('Your Email') }}</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <input type="email" id="email" name="email" class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-medium text-xs md:text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all text-slate-900 dark:text-white" placeholder="{{ __('name@company.com') }}" required>
                                    </div>
                                </div>
                                <div>
                                    <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5 ml-1">{{ __('Message / Needs') }}</label>
                                    <div class="relative">
                                        <div class="absolute top-3.5 left-0 pl-4 flex items-start pointer-events-none">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 1.66-2.01 3-4.5 3-1.02 0-1.95-.23-2.69-.61L9 16l1-3.19C7.81 11.53 7 10.34 7 9c0-2.21 2.69-4 6-4s6 1.79 6 4a3.76 3.76 0 01-1 2.5z"></path></svg>
                                        </div>
                                        <textarea id="message" name="message" rows="4" class="w-full pl-12 pr-5 py-3.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-medium text-xs md:text-sm focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all text-slate-900 dark:text-white" placeholder="{{ __('Describe your project needs...') }}" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="w-full bg-slate-900 dark:bg-blue-600 hover:bg-blue-600 dark:hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-all text-xs uppercase tracking-wider shadow-xl shadow-slate-900/10 hover:shadow-blue-600/20">
                                {{ __('Send Message') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Enterprise Footer -->
    @include('layouts.footer')

    <script>
        // Mobile Menu
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        mobileMenuButton.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                menuIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            } else {
                mobileMenu.classList.add('hidden');
                menuIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            }
        });

        // Theme Toggle
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        const themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
</body>
</html>
