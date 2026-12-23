@extends('layouts.public')

@section('title', __('Forgot Password') . ' - Neura Cakrawira Solusi')

@section('content')
    <div class="min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl w-full bg-white dark:bg-slate-900 rounded-3xl shadow-2xl p-8 sm:p-12 border border-slate-100 dark:border-slate-800 text-center relative overflow-hidden">
            <!-- Subtle background accent grid -->
            <div class="absolute inset-0"
                style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px; opacity: 0.1;">
            </div>

            <div class="relative z-10 flex flex-col items-center">
                <!-- Branding Icon -->
                <div class="w-20 h-20 bg-blue-50 dark:bg-blue-950/50 rounded-2xl flex items-center justify-center mb-6 border border-blue-100 dark:border-blue-900/30 shadow-xl shadow-blue-500/5">
                    <svg class="w-10 h-10 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>

                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-4 uppercase">
                    {{ __('Forgot Password?') }}
                </h2>

                <p class="text-slate-500 dark:text-slate-400 leading-relaxed max-w-md mb-8">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </p>

                <!-- Session Status -->
                <x-auth-session-status class="mb-6 w-full text-left" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="w-full space-y-6 text-left">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                            {{ __('Email Address') }}
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl font-medium focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all text-slate-900 dark:text-white placeholder-slate-400 text-sm">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    {{-- Anti-Bot Cloudflare Turnstile Verification --}}
                    <x-turnstile-widget action="forgot_password" />

                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg hover:shadow-xl hover:shadow-blue-600/20 active:scale-[0.98]">
                        {{ __('Email Password Reset Link') }}
                    </button>
                </form>
                
                <p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-500 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        {{ __('Back to login') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
