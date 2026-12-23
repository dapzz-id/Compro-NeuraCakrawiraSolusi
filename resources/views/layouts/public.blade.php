<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Neura Cakrawira Solusi - Solusi IT Enterprise')</title>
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
    </style>
    @yield('styles')
</head>
<body class="antialiased bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 bg-pattern flex flex-col min-h-screen">

    <!-- Header / Navbar -->
    <header class="fixed w-full bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/80 z-50 shadow-sm shadow-slate-900/5 dark:shadow-black/20">
        <div class="w-full px-6 sm:px-8 lg:px-12 py-1">
            <div class="flex lg:grid lg:grid-cols-3 justify-between items-center h-20">
                <!-- Bagian Kiri: Logo -->
                <div class="flex items-center gap-4 justify-self-start">
                    <a href="{{ route('home') }}" class="flex items-center gap-4">
                        <img src="{{ asset('src/ncs_logo.webp') }}" alt="Logo" class="h-11 w-auto dark:brightness-110">
                        <div class="hidden sm:block">
                            <span class="text-xl font-black tracking-tighter text-slate-900 dark:text-white uppercase leading-none block">Neura</span>
                            <span class="text-xs font-bold tracking-[0.2em] text-blue-600 dark:text-blue-400 uppercase leading-none mt-1 block">Cakrawira Solusi</span>
                        </div>
                    </a>
                </div>

                <!-- Bagian Tengah: Desktop Nav -->
                <nav class="hidden lg:flex items-center justify-center gap-8 xl:gap-10 justify-self-center">
                    <a href="{{ route('home') }}#{{ __('nav_slug_services') }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('Products & Services') }}</a>
                    <a href="{{ route('home') }}#{{ __('nav_slug_about') }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('About Us') }}</a>
                    <a href="{{ route('home') }}#{{ __('nav_slug_contact') }}" class="text-xs md:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">{{ __('Contact Us') }}</a>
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
                    <button id="mobile-menu-button" aria-label="{{ __('Toggle mobile menu') }}" aria-expanded="false" aria-controls="mobile-menu" class="lg:hidden p-2.5 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-blue-600 hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 dark:border-slate-800">
            <div class="px-6 py-6 space-y-4">
                <a href="{{ route('home') }}#{{ __('nav_slug_services') }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('Products & Services') }}</a>
                <a href="{{ route('home') }}#{{ __('nav_slug_about') }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('About Us') }}</a>
                <a href="{{ route('home') }}#{{ __('nav_slug_contact') }}" class="block text-sm font-bold text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400">{{ __('Contact Us') }}</a>
                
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

    <!-- Main Content -->
    <div class="pt-20">
        @yield('content')
    </div>

    <!-- Enterprise Footer -->
    @include('layouts.footer')

    <!-- Scripts -->
    <script>
        // Mobile Menu
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if (mobileMenuButton) {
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
        }

        // Theme Toggle
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        const themeToggleBtn = document.getElementById('theme-toggle');

        if (themeToggleBtn) {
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
        }
    </script>
    @yield('scripts')
</body>
</html>
