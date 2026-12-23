@extends('layouts.public')

@section('title', __('Terms & Conditions') . ' - Neura Cakrawira Solusi')

@section('content')
    <!-- Hero Section -->
    <section
        class="pt-28 md:pt-40 pb-12 md:pb-20 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8 text-center">
            <h1
                class="text-3xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-4 md:mb-6 text-slate-900 dark:text-white">
                {{ __('Terms & Conditions') }}</h1>
            <p class="text-slate-500 dark:text-slate-400 text-sm md:text-lg max-w-2xl mx-auto leading-relaxed">
                {{ __('Last updated on') }} <span
                    class="font-semibold text-slate-900 dark:text-white">{{ date('d F Y') }}</span>.
                {{ __('Please read carefully before using our services.') }}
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
                        <a href="#penerimaan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">1.
                            {{ __('Acceptance of Terms') }}</a>
                        <a href="#penggunaan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">2.
                            {{ __('Use of Services') }}</a>
                        <a href="#keamanan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">3.
                            {{ __('Account & Security') }}</a>
                        <a href="#pembayaran"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">4.
                            {{ __('Payment') }}</a>
                        <a href="#batasan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">5.
                            {{ __('Limitation of Liability') }}</a>
                        <a href="#perubahan"
                            class="block py-2 px-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 rounded-lg transition-all">6.
                            {{ __('Changes to Terms') }}</a>
                    </nav>
                </aside>

                <!-- Articles -->
                <div class="lg:col-span-9 max-w-none">
                    <div
                        class="bg-white dark:bg-slate-900 p-6 md:p-12 rounded-3xl border border-slate-100 dark:border-slate-800 card-shadow space-y-10 md:space-y-16">

                        <article id="penerimaan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">01</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Acceptance of Terms') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('By accessing and using the services provided by Neura Cakrawira Solusi, you are automatically deemed to have read, understood, and agreed to be bound by all these Terms and Conditions without exception.') }}
                            </p>
                        </article>

                        <article id="penggunaan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">02</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Use of Services') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg mb-4">
                                {{ __('Our services are designed to support the digital transformation of your business and institution. You agree to use these services responsibly and in accordance with applicable ethics and laws.') }}
                            </p>
                        </article>

                        <article id="keamanan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">03</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Account & Security') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('You are fully responsible for the confidentiality of your account credentials. All activities that occur through your account will be deemed your responsibility.') }}
                            </p>
                        </article>

                        <article id="pembayaran" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">04</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Payment') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('All service payments are processed through official payment gateways. Subscriptions will automatically renew unless canceled by the user.') }}
                            </p>
                        </article>

                        <article id="batasan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">05</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Limitation of Liability') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('We are committed to maintaining optimal service availability. However, we do not guarantee that the service will never experience technical disruptions.') }}
                            </p>
                        </article>

                        <article id="perubahan" class="section-anchor">
                            <div class="flex items-center gap-4 mb-4">
                                <span
                                    class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm">06</span>
                                <h2 class="text-xl md:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                    {{ __('Changes to Terms') }}</h2>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 leading-relaxed md:text-lg">
                                {{ __('Neura Cakrawira Solusi reserves the right to update this document at any time without prior notice.') }}
                            </p>
                        </article>

                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection