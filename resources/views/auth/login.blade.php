@extends('layouts.public')

@section('title', __('Sign In') . ' - Neura Cakrawira Solusi')

@section('content')
    <div class="min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div
            class="max-w-5xl w-full bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-slate-100 dark:border-slate-800">

            <!-- Left Side - Form -->
            <div class="w-full lg:w-1/2 p-8 sm:p-12 md:p-16 flex flex-col justify-center">
                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-2">
                        {{ __('Welcome Back') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400">
                        {{ __('Please sign in to your account to access the client dashboard.') }}</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email"
                            class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Email Address') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors">
                        <x-input-error :messages="$errors->get('email')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Password') }}</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500">{{ __('Forgot password?') }}</a>
                            @endif
                        </div>
                        <x-password-input 
                            id="password" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            class="px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors" 
                        />
                        <x-input-error :messages="$errors->get('password')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-blue-600 focus:ring-blue-600">
                        <label for="remember_me"
                            class="ml-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Remember me') }}</label>
                    </div>

                    {{-- Anti-Bot Cloudflare Turnstile Verification --}}
                    <x-turnstile-widget action="login" />

                    <button type="submit"
                        class="w-full py-3 px-4 bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 dark:hover:bg-blue-700 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                        {{ __('Sign In') }}
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Don\'t have an account?') }}
                    <a href="{{ route('register') }}"
                        class="font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-500">{{ __('Register now') }}</a>
                </p>
            </div>

            <!-- Right Side - Visual/Accent -->
            <div
                class="hidden lg:flex lg:w-1/2 bg-slate-50 dark:bg-slate-800/50 items-center justify-center p-12 relative overflow-hidden border-l border-slate-100 dark:border-slate-800">
                <!-- Subtle grid background -->
                <div class="absolute inset-0"
                    style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; opacity: 0.3;">
                </div>

                <div class="relative max-w-lg text-center z-10">
                    <img src="{{ asset('src/ncs_logo.webp') }}" alt=""
                        class="w-24 h-24 mx-auto mb-8 drop-shadow-xl dark:brightness-110">
                    <h3 class="text-3xl font-bold text-slate-900 dark:text-white mb-4 tracking-tight">Neura Cakrawira Solusi
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 text-lg leading-relaxed">
                        {{ __('Access your client portal to manage services, view transaction history, and get direct support from our engineer team.') }}
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection