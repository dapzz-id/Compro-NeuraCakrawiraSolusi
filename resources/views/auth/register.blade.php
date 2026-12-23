@extends('layouts.public')

@section('title', __('Register') . ' - Neura Cakrawira Solusi')

@section('content')
    <div class="min-h-[calc(100vh-200px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div
            class="max-w-5xl w-full bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-slate-100 dark:border-slate-800">

            <!-- Left Side - Visual/Accent (Swapped for Register) -->
            <div
                class="hidden lg:flex lg:w-1/2 bg-slate-900 dark:bg-slate-950 items-center justify-center p-12 relative overflow-hidden">
                <div
                    class="absolute top-0 right-0 w-96 h-96 bg-blue-600 rounded-full blur-[100px] opacity-20 -mr-20 -mt-20">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-96 h-96 bg-purple-600 rounded-full blur-[100px] opacity-20 -ml-20 -mb-20">
                </div>

                <div class="relative max-w-lg text-left z-10">
                    <h3 class="text-4xl font-bold text-white mb-6 tracking-tight leading-tight">
                        {{ __('Join the Enterprise Digital Ecosystem.') }}</h3>
                    <p class="text-slate-300 text-lg leading-relaxed mb-10">
                        {{ __('One account to manage all your SaaS infrastructure and custom business systems in one unified portal.') }}
                    </p>
                    <div class="flex items-center gap-4 text-slate-400 text-sm font-medium">
                        <div
                            class="flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            {{ __('Secure & Encrypted') }}
                        </div>
                        <div
                            class="flex items-center gap-2 bg-white/5 px-4 py-2 rounded-xl backdrop-blur-sm border border-white/10">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            {{ __('Full Support') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:w-1/2 p-8 sm:p-12 md:p-16 flex flex-col justify-center relative">
                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-2">
                        {{ __('Create Client Account') }}</h2>
                    <p class="text-slate-500 dark:text-slate-400">
                        {{ __('Complete the data below to create your new account.') }}</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" name="referral_code" value="{{ $referralCode ?? old('referral_code') }}">
                    <div>
                        <label for="name"
                            class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Full Name') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            autocomplete="name"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors">
                        <x-input-error :messages="$errors->get('name')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    <div>
                        <label for="email"
                            class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Email Address') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autocomplete="username"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors">
                        <x-input-error :messages="$errors->get('email')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    <div>
                        <label for="password"
                            class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Password') }}</label>
                        <x-password-input 
                            id="password" 
                            name="password" 
                            required 
                            autocomplete="new-password"
                            class="px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors" 
                        />
                        <x-input-error :messages="$errors->get('password')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    <div>
                        <label for="password_confirmation"
                            class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">{{ __('Confirm Password') }}</label>
                        <x-password-input 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            autocomplete="new-password"
                            class="px-4 py-3 rounded-xl border border-slate-300 dark:border-slate-700 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 dark:bg-slate-800 dark:text-white transition-colors" 
                        />
                        <x-input-error :messages="$errors->get('password_confirmation')"
                            class="mt-2 text-sm text-red-600 dark:text-red-400" />
                    </div>

                    {{-- Anti-Bot Cloudflare Turnstile Verification --}}
                    <x-turnstile-widget action="register" />

                    <button type="submit"
                        class="w-full py-3 px-4 bg-slate-900 dark:bg-blue-600 hover:bg-slate-800 dark:hover:bg-blue-700 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl hover:-translate-y-0.5 mt-4">
                        {{ __('Register Account') }}
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Already have an account?') }}
                    <a href="{{ route('login') }}"
                        class="font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-500">{{ __('Sign in here') }}</a>
                </p>
            </div>
        </div>
    </div>
@endsection