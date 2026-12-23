@extends('layouts.public')

@section('title', __('Privacy Policy') . ' - Neura Cakrawira Solusi')

@section('content')
    <!-- Hero Section -->
    <section
        class="pt-28 md:pt-40 pb-12 md:pb-20 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 text-center">
            <h1
                class="text-3xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-4 md:mb-6 text-slate-900 dark:text-white">
                {{ __('Privacy Policy') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm md:text-lg max-w-2xl mx-auto leading-relaxed">
                {{ __('Your data security is our top priority. Read how Neura Cakrawira Solusi manages and protects your personal information.') }}
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <main class="flex-grow py-12 md:py-20">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Sidebar Nav (Desktop) -->
                <aside class="hidden lg:block lg:col-span-3 sticky top-32 self-start">
                    <nav class="space-y-1">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">
                            {{ __('Table of Contents') }}</p>
                        <a href="#koleksi"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">1.
                            {{ __('Information Collection') }}</a>
                        <a href="#penggunaan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">2.
                            {{ __('Use of Information') }}</a>
                        <a href="#perlindungan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">3.
                            {{ __('Data Protection') }}</a>
                        <a href="#pihak-ketiga"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">4.
                            {{ __('Third Party') }}</a>
                        <a href="#hak-pengguna"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">5.
                            {{ __('User Rights') }}</a>
                        <a href="#cookie"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">6.
                            {{ __('Use of Cookies') }}</a>
                    </nav>
                </aside>

                <!-- Articles -->
                <div class="lg:col-span-9 max-w-none">
                    <div
                        class="bg-white dark:bg-slate-900 p-6 md:p-12 rounded-3xl border border-slate-100 dark:border-slate-800 card-shadow space-y-10 md:space-y-16">

                        <article id="koleksi" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">01</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Information Collection') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('We collect information that you consciously provide when registering an account or subscribing to our SaaS services.') }}
                            </p>
                        </article>

                        <article id="penggunaan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">02</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Use of Information') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('The information we collect is used exclusively for service operations, including account verification and processing subscription transactions.') }}
                            </p>
                        </article>

                        <article id="perlindungan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">03</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Data Protection') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('We implement technical security standards equivalent to digital banking services. Sensitive data such as passwords are encrypted.') }}
                            </p>
                        </article>

                        <article id="pihak-ketiga" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">04</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Third Party') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('Neura Cakrawira Solusi will never sell or rent your personal information to advertisers or any third party.') }}
                            </p>
                        </article>

                        <article id="hak-pengguna" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">05</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('User Rights') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('You have full rights to access, correct, or delete your personal information stored in our system.') }}
                            </p>
                        </article>

                        <article id="cookie" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">06</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Use of Cookies') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('We use cookies to improve your navigation experience. Cookies help us remember your preferences.') }}
                            </p>
                        </article>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection