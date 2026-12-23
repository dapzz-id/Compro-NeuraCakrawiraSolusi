<x-app-layout>
    <x-slot name="header">
        {{ __('Infrastructure Cart') }}
    </x-slot>

    @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-2xl flex items-center gap-3 text-rose-700 dark:text-rose-300 text-sm font-medium">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl flex items-center gap-3 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-2xl text-rose-700 dark:text-rose-300 text-sm font-medium">
            <div class="font-bold mb-1">{{ __('Terdapat kesalahan verifikasi:') }}</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Items List -->
        <div class="lg:w-2/3 space-y-6">
            <div class="premium-card bg-white dark:bg-slate-800 rounded-3xl overflow-hidden">
                <div class="p-8">
                    <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        {{ __('Items in Cart') }}
                    </h3>

                    @if($cartItems->isEmpty())
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <p class="text-slate-500 font-medium mb-4">{{ __('Your shopping cart is empty.') }}</p>
                            <a href="{{ route('client.dashboard') }}" class="inline-flex items-center text-blue-600 font-bold hover:gap-2 transition-all">
                                {{ __('Search Services Now') }} &rarr;
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach($cartItems as $item)
                                <div class="py-6 flex items-center justify-between group">
                                    <div class="flex gap-4 items-start">
                                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900">{{ $item->service->name }}</h4>
                                            <p class="text-xs text-slate-500 font-medium uppercase tracking-tighter">{{ __('Plan') }}: {{ $item->servicePlan->name }} ({{ $item->servicePlan->duration_months }} {{ __('Months') }})</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-8">
                                        <div class="text-right">
                                            <div class="text-lg font-extrabold text-slate-900">Rp {{ number_format($item->servicePlan->price_in_idr, 0, ',', '.') }}</div>
                                            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ __('Base Price') }}</div>
                                        </div>
                                        <form action="{{ route('client.cart.remove', $item->id) }}" method="POST" data-confirm="{{ __('Hapus layanan ini dari keranjang belanja?') }}" data-confirm-danger="true">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-300 hover:bg-red-50 hover:text-red-600 transition-all border border-transparent hover:border-red-100">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-6 bg-blue-50 border border-blue-100 rounded-3xl flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-sm text-blue-800 font-medium leading-relaxed">
                    {{ __('Service activation will be performed automatically at most 5 minutes after your payment is verified by the system.') }}
                </p>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:w-1/3">
            <div class="premium-card bg-white dark:bg-slate-800 rounded-3xl p-8 sticky top-32">
                <h3 class="text-xl font-bold text-slate-900 mb-8 border-b border-slate-100 pb-4">{{ __('Invoice Summary') }}</h3>
                
                <!-- Promo Code Form -->
                @if(!isset($promoCode) || !$promoCode)
                    <div x-data="{ 
                        promoCode: '', 
                        isValid: null, 
                        message: '',
                        isLoading: false,
                        checkPromo() {
                            if (!this.promoCode) return;
                            this.isLoading = true;
                            fetch('{{ route('client.cart.apply-promo') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ promo_code: this.promoCode })
                            })
                            .then(res => res.json())
                            .then(data => {
                                this.isValid = data.valid;
                                this.message = data.message;
                                this.isLoading = false;
                                if (data.valid) {
                                    setTimeout(() => window.location.reload(), 1000);
                                }
                            });
                        }
                    }" class="mb-6">
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Promo Code') }}</label>
                        <div class="mt-2 flex gap-2">
                            <div class="relative flex-grow">
                                <input type="text" x-model="promoCode" @keydown.enter.prevent="checkPromo()" 
                                    class="w-full p-3 bg-slate-50 dark:bg-slate-900 border border-transparent rounded-xl focus:ring-2 dark:text-white text-sm" 
                                    :class="{
                                        'focus:ring-blue-600': isValid === null,
                                        'border-green-500 focus:ring-green-500': isValid === true,
                                        'border-red-500 focus:ring-red-500': isValid === false
                                    }"
                                    placeholder="{{ __('Enter code...') }}">
                                
                                <!-- Verify Icon (Green) -->
                                <div x-show="isValid === true" class="absolute right-3 top-1/2 -translate-y-1/2 text-green-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                
                                <!-- Error Icon (Red) -->
                                <div x-show="isValid === false" class="absolute right-3 top-1/2 -translate-y-1/2 text-red-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            </div>

                            <button @click="checkPromo()" :disabled="isLoading" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition-all disabled:opacity-50">
                                <span x-show="!isLoading">{{ __('Claim') }}</span>
                                <span x-show="isLoading">...</span>
                            </button>
                        </div>
                        
                        <!-- Validation Message -->
                        <div x-show="message" class="mt-2 text-xs" :class="isValid ? 'text-green-600' : 'text-red-600'" x-text="message"></div>
                    </div>
                @else
                    <div class="mb-6 p-4 bg-green-50 rounded-xl flex justify-between items-center">
                        <div>
                            <span class="text-xs font-black uppercase tracking-widest text-green-600">{{ __('Promo Applied') }}</span>
                            <div class="font-bold text-green-700">{{ $promoCode->code }}</div>
                            @if($promoCode->service)
                                <div class="text-xs text-green-600 mt-1">{{ __('Only for') }} {{ $promoCode->service->name }}</div>
                            @endif
                        </div>
                        <form action="{{ route('client.cart.remove-promo') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-700">{{ __('Remove') }}</button>
                        </form>
                    </div>
                @endif
                <div class="space-y-4 mb-10 border-t border-slate-100 dark:border-slate-700/50 pt-6">
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Subtotal') }}</span>
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if(isset($discount) && $discount > 0)
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Discount') }}</span>
                            <span class="text-xs font-bold text-green-600 dark:text-green-400">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('VAT (11%)') }}</span>
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($ppn, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-700/50 flex justify-between items-end">
                        <div>
                            <span class="text-slate-400 dark:text-slate-500 text-[10px] font-black uppercase tracking-widest block mb-1">{{ __('Total Payment') }}</span>
                            <span class="text-2xl font-black text-blue-600 dark:text-blue-400 tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @if(!$cartItems->isEmpty())
                    @if(isset($missingDocs) && !empty($missingDocs))
                        <button type="button" x-data="" @click="$dispatch('open-modal', 'complete-profile')" class="w-full py-4 bg-slate-900 dark:bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-xl shadow-slate-900/10 flex items-center justify-center gap-2 group">
                            {{ __('Process Payment') }}
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    @else
                        <form action="{{ route('client.checkout.process') }}" method="POST">
                            @csrf
                            {{-- Anti-Bot Cloudflare Turnstile Verification with Spin State --}}
                            <x-turnstile-widget action="checkout" />

                            <button type="submit" id="checkout-submit-btn" class="w-full py-4 bg-slate-900 dark:bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-xl shadow-slate-900/10 flex items-center justify-center gap-2 group">
                                {{ __('Process Payment') }}
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    @endif
                    
                    <div class="mt-8 flex flex-col items-center justify-center gap-4 text-center">
                        <div class="flex items-center justify-center gap-2 grayscale opacity-50 w-full text-center">
                            <span class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest leading-none">{{ __('Powered by') }}</span>
                            @if(config('payment.default') === 'duitku')
                                <span class="text-xs font-black tracking-wider text-slate-700 dark:text-slate-300 uppercase">Duitku</span>
                            @elseif(in_array(config('payment.default'), ['fluxpay', 'flupay'], true))
                                <span class="text-xs font-black tracking-wider text-slate-700 dark:text-slate-300 uppercase">FluxPay</span>
                            @else
                                <img src="{{ asset('images/midtrans-dark.svg') }}" class="h-4 block align-middle dark:hidden" alt="Midtrans">
                                <img src="{{ asset('images/midtrans-light.svg') }}" class="h-4 align-middle hidden dark:block" alt="Midtrans">
                            @endif
                        </div>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 text-center leading-relaxed max-w-xs mx-auto">
                            {!! __('By pressing the checkout button, you agree to our :terms that apply.', ['terms' => '<a href="' . route('terms') . '" class="underline hover:text-blue-600 transition-colors">' . __('Terms & Conditions') . '</a>']) !!}
                        </p>
                    </div>
                @else
                    <button disabled class="w-full py-4 bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 font-bold rounded-2xl cursor-not-allowed">
                        {{ __('Empty Cart') }}
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if(isset($missingDocs) && !empty($missingDocs))
        <x-premium-modal name="complete-profile" :title="__('Complete Required Documents')" maxWidth="lg" :raw="true">
            <form action="{{ route('client.checkout.process') }}" method="POST" class="flex flex-col flex-1">
                @csrf
                <div class="p-6 space-y-5 overflow-y-auto max-h-[70vh]">
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 leading-relaxed">
                        {{ __('To purchase this service, you are required to complete the official documentation requested by company policy. Please enter your valid details below:') }}
                    </p>
                    
                    <div class="space-y-4">
                        @if(empty(auth()->user()->address))
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Company/Personal Address') }} <span class="text-rose-500">*</span></label>
                                <textarea name="address" required rows="3" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. Jl. Jenderal Sudirman No. 123, Jakarta') }}"></textarea>
                            </div>
                        @endif

                        @if(in_array('ktp', $missingDocs))
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('NIK (KTP)') }} <span class="text-rose-500">*</span></label>
                                <input type="text" name="nik" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. 3201234567890001') }}">
                            </div>
                        @endif

                        @if(in_array('nib', $missingDocs))
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('NIB') }} <span class="text-rose-500">*</span></label>
                                <input type="text" name="nib" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. 9120001234567') }}">
                            </div>
                        @endif

                        @if(in_array('npwp', $missingDocs))
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('NPWP') }} <span class="text-rose-500">*</span></label>
                                <input type="text" name="npwp" required class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 placeholder-slate-400" placeholder="{{ __('e.g. 01.234.567.8-012.000') }}">
                            </div>
                        @endif

                        {{-- Anti-Bot Cloudflare Turnstile Verification with Spin State --}}
                        <x-turnstile-widget action="checkout_profile" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'complete-profile')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" id="checkout-profile-submit-btn" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
                        {{ __('Save & Complete') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>
    @endif
</x-app-layout>
