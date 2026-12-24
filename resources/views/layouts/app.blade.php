<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Neura Cakrawira Solusi') }}</title>
        <link rel="icon" href="{{ asset('src/ncs_logo.webp') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Localized SweetAlert2 Translations -->
        <script>
            window.__swalI18n = {
                logout: {
                    title: @json(__('Konfirmasi Keluar')),
                    text: @json(__('Apakah Anda yakin ingin keluar dari akun Anda?')),
                    confirmBtn: @json(__('Ya, Keluar')),
                    cancelBtn: @json(__('Batal'))
                },
                delete: {
                    title: @json(__('Konfirmasi Penghapusan')),
                    text: @json(__('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')),
                    confirmBtn: @json(__('Ya, Hapus')),
                    cancelBtn: @json(__('Batal'))
                },
                edit: {
                    title: @json(__('Konfirmasi Perubahan Data')),
                    text: @json(__('Apakah Anda yakin ingin menyimpan perubahan pada data ini?')),
                    confirmBtn: @json(__('Ya, Simpan Perubahan')),
                    cancelBtn: @json(__('Batal'))
                },
                generic: {
                    title: @json(__('Konfirmasi Tindakan')),
                    text: @json(__('Apakah Anda yakin ingin melanjutkan tindakan ini?')),
                    confirmBtn: @json(__('Ya, Lanjutkan')),
                    cancelBtn: @json(__('Batal')),
                    notice: @json(__('Pemberitahuan')),
                    ok: 'OK'
                }
            };
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            
            .glass-header {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            }
            
            .premium-card {
                border: 1px solid #e2e8f0;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .premium-card:hover {
                border-color: #3b82f6;
                box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.1), 0 10px 10px -5px rgba(59, 130, 246, 0.04);
                transform: translateY(-4px);
            }

            .dark .premium-card {
                border: 1px solid #334155; /* slate-700 */
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
            }

            .gradient-text {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .sidebar-link-active {
                background: #f8fafc;
                border-right: 4px solid #3b82f6;
                color: #1e293b;
                font-weight: 600;
            }

            .dark .sidebar-link-active {
                background: #1e293b;
                color: #f8fafc;
            }

            .active-nav div {
                background-color: #2563eb !important;
                color: white !important;
                box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);
            }

            .active-nav span {
                color: #0f172a !important;
                font-weight: 900 !important;
            }

            .dark .active-nav span {
                color: white !important;
            }
        </style>
    </head>
    <body class="antialiased bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col transition-colors duration-300">
        <!-- Navigation -->
        <!-- Premium Navigation -->
        <header x-data="{ mobileMenuOpen: false, langOpen: false, userOpen: false }" class="fixed top-0 w-full z-50 transition-all duration-500" :class="{ 'bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800 shadow-sm': true }">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20 md:h-24">
                    <!-- Brand & Logo -->
                    <a href="{{ route('home') }}" class="flex items-center gap-4">
                        <img src="{{ asset('src/ncs_logo.webp') }}" alt="Logo" class="h-12 w-auto dark:brightness-110">
                        <div class="hidden sm:block">
                            <span class="text-xl font-black tracking-tighter text-slate-900 dark:text-white uppercase leading-none block">Neura</span>
                            <span class="text-[10px] font-black tracking-[0.2em] text-blue-600 dark:text-blue-400 uppercase leading-none mt-1 block">Cakrawira Solusi</span>
                        </div>
                    </a>

                    <!-- Desktop Actions -->
                    <div class="hidden md:flex items-center gap-6">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ 
                            notifOpen: false, 
                            unreadCount: 0,
                            notifications: [],
                            fetchNotifications() {
                                fetch('{{ route('client.notifications.index') }}', {
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                })
                                    .then(res => res.text())
                                    .then(text => {
                                        try {
                                            const data = JSON.parse(text);
                                            if (data && typeof data === 'object' && !Array.isArray(data)) {
                                                this.notifications = Array.isArray(data.notifications) ? data.notifications.slice(0, 3) : [];
                                                this.unreadCount = typeof data.unread_count !== 'undefined' ? data.unread_count : 0;
                                            } else {
                                                this.notifications = Array.isArray(data) ? data.slice(0, 3) : [];
                                                this.unreadCount = this.notifications.filter(n => !n.read).length;
                                            }
                                        } catch (e) {
                                            console.warn('Notifications response not valid JSON');
                                        }
                                    });
                            },
                            markAsRead(id) {
                                fetch(`/client/notifications/${id}/read`, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Content-Type': 'application/json'
                                    }
                                })
                                .then(res => {
                                    if (res.ok) this.fetchNotifications();
                                });
                            }
                        }" x-init="fetchNotifications(); setInterval(() => fetchNotifications(), 30000)">
                            <button @click="notifOpen = !notifOpen" aria-label="{{ __('Toggle notifications') }}" aria-expanded="false" class="p-3 bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 rounded-2xl hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all duration-300 border border-slate-100 dark:border-slate-700 relative">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                <template x-if="unreadCount > 0">
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-black w-5 h-5 flex items-center justify-center rounded-full shadow-lg shadow-red-500/30 animate-pulse" x-text="unreadCount"></span>
                                </template>
                            </button>

                            <div x-show="notifOpen" style="display: none;" @click.away="notifOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="absolute right-0 mt-3 w-84 sm:w-96 bg-white dark:bg-slate-800 rounded-[2rem] shadow-2xl border border-slate-100 dark:border-slate-700 z-[100] overflow-hidden p-5">
                                <div class="flex items-center justify-between mb-4 px-1">
                                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Notifikasi') }}</h4>
                                    <template x-if="unreadCount > 0">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-50 dark:bg-red-950/50 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800">
                                            <span x-text="unreadCount"></span> {{ __('Belum Dibaca') }}
                                        </span>
                                    </template>
                                </div>
                                <div class="max-h-96 overflow-y-auto space-y-2.5 no-scrollbar">
                                    <template x-for="notif in notifications" :key="notif.id">
                                        <a :href="'/client/notifications/' + notif.id + '/go'" class="block p-4 rounded-2xl transition-all border group hover:scale-[1.01]" :class="notif.read ? 'bg-slate-50/60 dark:bg-slate-900/40 border-slate-100 dark:border-slate-800' : 'bg-blue-50/60 dark:bg-blue-950/40 border-blue-200 dark:border-blue-800/60 shadow-sm'">
                                            <div class="flex items-start justify-between gap-2">
                                                <h5 class="text-[12px] font-black text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-1" x-text="notif.title"></h5>
                                                <template x-if="!notif.read">
                                                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1 animate-pulse"></span>
                                                </template>
                                            </div>
                                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-2 font-medium leading-relaxed" x-text="notif.message"></p>
                                            <div class="flex items-center justify-between mt-2.5 pt-2 border-t border-slate-200/60 dark:border-slate-700/60">
                                                <span class="text-[10px] text-slate-400 font-bold" x-text="new Date(notif.created_at).toLocaleDateString()"></span>
                                                <span class="text-[10px] font-black text-blue-600 dark:text-blue-400 inline-flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                                    {{ __('Buka') }} &rarr;
                                                </span>
                                            </div>
                                        </a>
                                    </template>
                                    <template x-if="notifications.length === 0">
                                        <div class="py-12 text-center">
                                            <p class="text-[11px] text-slate-400 font-bold italic">{{ __('No notifications yet.') }}</p>
                                        </div>
                                    </template>
                                </div>
                                <div class="pt-3.5 mt-3 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between px-1">
                                    <a href="{{ route('client.notifications.index') }}" class="text-[11px] font-black text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                                        <span>{{ __('Lihat Semua Notifikasi') }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <template x-if="unreadCount > 0">
                                        <form action="{{ route('client.notifications.mark-all-read') }}" method="POST" @submit="unreadCount = 0">
                                            @csrf
                                            <button type="submit" class="text-[10px] font-bold text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">
                                                {{ __('Tandai Semua Dibaca') }}
                                            </button>
                                        </form>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Theme Toggle -->
                        <button id="theme-toggle" aria-label="{{ __('Toggle dark mode') }}" class="p-3 bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 rounded-2xl hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all duration-300 border border-slate-100 dark:border-slate-700">
                            <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                            <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 110 2 1 1 0 010-2zm-7.071-7.071a1 1 0 011.414 0l.707.707a1 1 0 11-1.414 1.414l-.707-.707a1 1 0 010-1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        </button>

                        <!-- Language -->
                        <div class="relative">
                            <button @click="langOpen = !langOpen" @click.away="langOpen = false" class="px-4 py-3 bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-300 rounded-2xl hover:bg-white dark:hover:bg-slate-700 hover:shadow-lg transition-all duration-300 border border-slate-100 dark:border-slate-700 flex items-center gap-3">
                                <span class="text-[11px] font-black uppercase tracking-widest">{{ app()->getLocale() }}</span>
                                <svg class="w-4 h-4 transition-transform duration-300" :class="{'rotate-180': langOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="langOpen" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="absolute right-0 mt-3 w-44 bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border border-slate-100 dark:border-slate-700 z-[100] overflow-hidden p-2">
                                <a href="{{ route('locale.switch', 'id') }}" class="flex items-center justify-between px-4 py-3 text-[10px] font-black uppercase rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-blue-600 transition-colors">Indonesia @if(app()->getLocale() == 'id') <div class="w-1.5 h-1.5 rounded-full bg-blue-600"></div> @endif</a>
                                <a href="{{ route('locale.switch', 'en') }}" class="flex items-center justify-between px-4 py-3 text-[10px] font-black uppercase rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-blue-600 transition-colors">English @if(app()->getLocale() == 'en') <div class="w-1.5 h-1.5 rounded-full bg-blue-600"></div> @endif</a>
                                <a href="{{ route('locale.switch', 'ja') }}" class="flex items-center justify-between px-4 py-3 text-[10px] font-black uppercase rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-blue-600 transition-colors">日本語 @if(app()->getLocale() == 'ja') <div class="w-1.5 h-1.5 rounded-full bg-blue-600"></div> @endif</a>
                                <a href="{{ route('locale.switch', 'zh_CN') }}" class="flex items-center justify-between px-4 py-3 text-[10px] font-black uppercase rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-blue-600 transition-colors">简体中文 (Simplified) @if(app()->getLocale() == 'zh_CN') <div class="w-1.5 h-1.5 rounded-full bg-blue-600"></div> @endif</a>
                            </div>
                        </div>

                        <!-- User Profile -->
                        <div class="relative">
                            <button @click="userOpen = !userOpen" @click.away="userOpen = false" class="flex items-center gap-4 pl-2.5 pr-5 py-2.5 bg-white dark:bg-slate-800 text-slate-900 dark:text-white rounded-[1.5rem] hover:shadow-xl hover:shadow-blue-600/10 dark:hover:shadow-blue-600/20 transition-all duration-300 border border-slate-200 dark:border-slate-700">
                                <div class="w-10 h-10 bg-gradient-to-tr from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-sm font-black text-white shadow-lg">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col text-left">
                                    <span class="text-xs font-black tracking-tight leading-none mb-1">{{ Auth::user()->name }}</span>
                                    <span class="text-[9px] font-bold uppercase tracking-widest text-slate-500 dark:text-slate-400 leading-none">{{ Auth::user()->role }}</span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-300" :class="{'rotate-180': userOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="userOpen" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border border-slate-100 dark:border-slate-700 z-[100] overflow-hidden">
                                <div class="px-6 py-5 bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700">
                                    <p class="text-[9px] font-black uppercase text-slate-400 tracking-[0.2em] mb-2">{{ __('Account Balance') }}</p>
                                    <p class="text-lg font-black text-slate-900 dark:text-white tracking-tight">Rp {{ number_format(Auth::user()->credit_balance, 0, ',', '.') }}</p>
                                </div>
                                <div class="p-2">
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3.5 text-[11px] font-black uppercase tracking-widest text-slate-600 dark:text-slate-400 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-blue-600 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ __('Profile Settings') }}
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3.5 text-[11px] font-black uppercase tracking-widest text-red-500 rounded-2xl hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            {{ __('Logout') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Controls -->
                    <div class="flex md:hidden items-center gap-3">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" aria-label="{{ __('Toggle mobile menu') }}" aria-expanded="false" class="p-3 bg-slate-900 dark:bg-slate-800 text-white rounded-2xl shadow-xl transition-all active:scale-90">
                            <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                            <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Drawer Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0 -translate-y-full" 
                 x-transition:enter-end="opacity-100 translate-y-0" 
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0" 
                 x-transition:leave-end="opacity-0 -translate-y-full" 
                 class="md:hidden absolute top-full left-0 w-full bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 shadow-2xl z-40 overflow-hidden"
                 style="display: none;">
                <div class="p-8 space-y-8">
                    <!-- User Info Mobile -->
                    <div class="flex items-center gap-5 p-5 bg-slate-50 dark:bg-slate-800/50 rounded-3xl">
                        <div class="w-14 h-14 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center text-xl font-black text-white shadow-xl">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-lg font-black text-slate-900 dark:text-white leading-none mb-1">{{ Auth::user()->name }}</p>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ Auth::user()->role }}</p>
                        </div>
                    </div>

                    <!-- Quick Actions Mobile -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Theme Mobile -->
                        <div class="flex flex-col gap-2">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">{{ __('Appearance') }}</span>
                            <button id="theme-toggle-mobile" class="flex items-center justify-center gap-3 p-3.5 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl border border-slate-100 dark:border-slate-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 5a7 7 0 000 14 7 7 0 000-14z"></path></svg>
                                <span class="text-xs font-black uppercase">{{ __('Switch Mode') }}</span>
                            </button>
                        </div>
                        <!-- Language Mobile Selector -->
                        <div class="flex flex-col gap-2" x-data="{ open: false }">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">{{ __('Language') }}</span>
                            <button @click="open = !open" type="button" class="w-full flex items-center justify-between p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-100 dark:border-slate-700 transition-all text-xs font-bold">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                                    <span>
                                        @if(app()->getLocale() == 'id') Bahasa Indonesia (ID)
                                        @elseif(app()->getLocale() == 'en') English (EN)
                                        @elseif(app()->getLocale() == 'ja') 日本語 (JA)
                                        @elseif(app()->getLocale() == 'zh_CN') 简体中文 (ZH)
                                        @else {{ strtoupper(app()->getLocale()) }}
                                        @endif
                                    </span>
                                </div>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                 class="mt-1 w-full bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-lg space-y-1 p-1.5 z-10">
                                <a href="{{ route('locale.switch', 'id') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'id') bg-blue-600 text-white @else text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 @endif">
                                    <span>Bahasa Indonesia</span>
                                    <span class="text-[10px] uppercase font-black px-1.5 py-0.5 rounded bg-black/10 dark:bg-white/10">ID</span>
                                </a>
                                <a href="{{ route('locale.switch', 'en') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'en') bg-blue-600 text-white @else text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 @endif">
                                    <span>English</span>
                                    <span class="text-[10px] uppercase font-black px-1.5 py-0.5 rounded bg-black/10 dark:bg-white/10">EN</span>
                                </a>
                                <a href="{{ route('locale.switch', 'ja') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'ja') bg-blue-600 text-white @else text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 @endif">
                                    <span>日本語</span>
                                    <span class="text-[10px] uppercase font-black px-1.5 py-0.5 rounded bg-black/10 dark:bg-white/10">JA</span>
                                </a>
                                <a href="{{ route('locale.switch', 'zh_CN') }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition-all @if(app()->getLocale() == 'zh_CN') bg-blue-600 text-white @else text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 @endif">
                                    <span>简体中文 (Simplified Chinese)</span>
                                    <span class="text-[10px] uppercase font-black px-1.5 py-0.5 rounded bg-black/10 dark:bg-white/10">ZH - 简体</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Links Mobile -->
                    <div class="space-y-2">
                        @php
                            $mobileUnreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('read', false)->count();
                        @endphp
                        <a href="{{ route('client.notifications.index') }}" class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl hover:bg-blue-600 hover:text-white transition-all group">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                <span class="text-xs font-black uppercase tracking-widest">{{ __('Notifikasi') }}</span>
                            </div>
                            @if($mobileUnreadCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-500 text-white animate-pulse">
                                    {{ $mobileUnreadCount }}
                                </span>
                            @else
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl hover:bg-blue-600 hover:text-white transition-all group">
                            <span class="text-xs font-black uppercase tracking-widest">{{ __('Profile Settings') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-between p-4 bg-red-50 dark:bg-red-900/10 text-red-500 rounded-2xl transition-all">
                                <span class="text-xs font-black uppercase tracking-widest">{{ __('Logout') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-grow pt-24 md:pt-32 pb-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <!-- Persistent Shortcut Navigation for Clients -->
                @if(Auth::user()->role === 'client')
                    <div class="sticky top-24 md:top-28 z-40 mb-8 md:mb-12 transition-all duration-300">
                        <div class="bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700/80 rounded-[2rem] md:rounded-[2.5rem] p-3 md:p-6 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 overflow-x-auto no-scrollbar">
                            <div class="flex items-center justify-start md:justify-between min-w-max md:min-w-full gap-1 md:gap-2">
                                <a href="{{ route('client.dashboard') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.dashboard') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.dashboard') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Dashboard') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('client.services.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.services.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.services.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Services') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('client.transactions.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.transactions.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.transactions.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Transactions') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('client.affiliate.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.affiliate.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.affiliate.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 01-9-4.75C10 16.133 12.333 15 15 15s5 1.133 5 2.5V21h-5z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Affiliate') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('client.careers.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.careers.*') || request()->routeIs('careers.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.careers.*') || request()->routeIs('careers.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Careers') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('client.tickets.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('client.tickets.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('client.tickets.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Support') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('profile.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Profile') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @elseif(Auth::user()->role === 'superadmin')
                    <div class="sticky top-24 md:top-28 z-40 mb-8 md:mb-12 transition-all duration-300">
                        <div class="bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700/80 rounded-[2rem] md:rounded-[2.5rem] p-3 md:p-6 shadow-lg shadow-slate-200/50 dark:shadow-slate-950/50 overflow-x-auto no-scrollbar">
                            <div class="flex items-center justify-start md:justify-between min-w-max md:min-w-full gap-1 md:gap-2">
                                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.dashboard') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Dashboard') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.services.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.services.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.services.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Services') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.transactions.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.transactions.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.transactions.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Transactions') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.custom-transactions.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.custom-transactions.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.custom-transactions.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Custom Transaksi') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.promo-codes.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.promo-codes.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.promo-codes.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2 2 2 0 012 2 2 2 0 01-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 01-2-2 2 2 0 012-2V7a2 2 0 00-2-2H5z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Promo Codes') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.careers.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.careers.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.careers.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Careers') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.logos.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.logos.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.logos.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Partners') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.users.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Users') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('admin.tickets.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('admin.tickets.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('admin.tickets.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Tiket CS') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                @php
                                    $pendingKycCount = \App\Models\LegalVerificationRequest::where('status', 'pending')->count();
                                @endphp
                                <a href="{{ route('admin.legal-verifications.index') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group relative {{ request()->routeIs('admin.legal-verifications.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm relative {{ request()->routeIs('admin.legal-verifications.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        @if($pendingKycCount > 0)
                                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-500 text-white text-[9px] font-black rounded-full flex items-center justify-center animate-pulse shadow-md">
                                                {{ $pendingKycCount }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Verifikasi KYC') }}</span>
                                </a>
                                <div class="w-px h-6 md:h-8 bg-slate-100 dark:bg-slate-700"></div>
                                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-2 md:gap-3 px-4 py-2 group {{ request()->routeIs('profile.*') ? 'active-nav' : '' }}">
                                    <div class="w-10 h-10 md:w-12 md:h-12 bg-slate-50 dark:bg-slate-900 text-slate-400 dark:text-slate-500 rounded-xl md:rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : '' }}">
                                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span class="text-[10px] md:text-[11px] font-black uppercase tracking-wider text-slate-500 group-hover:text-slate-900 dark:group-hover:text-white transition-colors leading-none">{{ __('Profile') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>

    <!-- Enterprise Footer -->
    @include('layouts.footer')
        <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');
        var themeToggleBtnMobile = document.getElementById('theme-toggle-mobile');

        function toggleTheme() {
            // toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }

            // if NOT set via local storage previously
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        }

        themeToggleBtn.addEventListener('click', toggleTheme);
        if(themeToggleBtnMobile) themeToggleBtnMobile.addEventListener('click', toggleTheme);
    </script>

    @if(Auth::check() && Auth::user()->role === 'client' && (empty(Auth::user()->address) || empty(Auth::user()->nik)) && !request()->routeIs('profile.edit'))
        <!-- Warning Popup: Incomplete Profile (Dismissible / Can be skipped) -->
        <div 
            x-data="{
                open: !sessionStorage.getItem('dismiss_profile_warning'),
                dismiss() {
                    this.open = false;
                    sessionStorage.setItem('dismiss_profile_warning', 'true');
                }
            }"
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm transition-opacity"
            role="dialog"
            aria-modal="true"
        >
            <div 
                @click.away="dismiss()"
                x-show="open"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-slate-100 dark:border-slate-800 transform transition-all text-left"
            >
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <h4 class="text-base font-semibold text-slate-900 dark:text-white truncate">
                            {{ __('Complete Your Profile') }}
                        </h4>
                    </div>
                    <button 
                        type="button" 
                        @click="dismiss()" 
                        class="p-1.5 text-slate-400 rounded-lg hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-300 transition-colors"
                        aria-label="Close"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4 text-sm text-slate-600 dark:text-slate-300">
                    <p class="leading-relaxed text-xs md:text-sm">
                        {{ __('Your profile data is not complete yet. Please provide your address and official identity (NIK) to ensure seamless service access and verification.') }}
                    </p>

                    <div class="p-3.5 bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-800/40 rounded-xl space-y-2">
                        <span class="text-xs font-bold text-amber-900 dark:text-amber-300 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ __('Required information:') }}
                        </span>
                        <ul class="text-xs text-amber-800 dark:text-amber-400 space-y-1 pl-5 list-disc font-medium">
                            @if(empty(Auth::user()->address))
                                <li>{{ __('Address') }}</li>
                            @endif
                            @if(empty(Auth::user()->nik))
                                <li>{{ __('NIK (Identity Number)') }}</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button 
                        type="button" 
                        @click="dismiss()" 
                        class="px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                    >
                        {{ __('Remind Me Later') }}
                    </button>
                    <a 
                        href="{{ route('profile.edit') }}" 
                        @click="dismiss()" 
                        class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30 inline-flex items-center gap-1.5"
                    >
                        <span>{{ __('Complete Now') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Global SweetAlert2 Session Notifications --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('success')), 'success');
                }
            @endif

            @if(session('error'))
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('error')), 'error');
                }
            @endif

            @if(session('status'))
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('status')), 'info');
                }
            @endif

            @if(session('warning'))
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(session('warning')), 'warning');
                }
            @endif
        });
    </script>
</body>
</html>
