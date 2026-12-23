<x-app-layout>
    <x-slot name="header">
        {{ __('Pengaturan Akun & Profil') }}
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-10 pb-24" x-data="{ 
        activeTab: '{{ request()->query('tab') === 'legal' || $errors->hasAny(['nik', 'nib', 'npwp', 'ktp_photo', 'nib_photo', 'npwp_photo', 'legal_name', 'legal_address', 'reason']) ? 'legal' : 'basic' }}', 
        newTicketModalOpen: {{ $errors->any() && old('ticket_form_type', 'new') === 'new' && $errors->hasAny(['nik', 'nib', 'npwp', 'ktp_photo', 'nib_photo', 'npwp_photo', 'legal_name', 'legal_address']) ? 'true' : 'false' }}, 
        changeTicketModalOpen: {{ $errors->any() && old('ticket_form_type') === 'change' ? 'true' : 'false' }} 
    }" x-init="
        if (window.location.hash === '#legal-verification' || new URLSearchParams(window.location.search).get('tab') === 'legal') {
            activeTab = 'legal';
            $nextTick(() => {
                const el = document.getElementById('legal-verification');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            });
        }
    ">
        <!-- Profile Header Banner -->
        <div class="premium-card p-8 md:p-10 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex flex-col md:flex-row items-center gap-6 text-center md:text-left">
                <div class="w-20 h-20 md:w-24 md:h-24 shrink-0 bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 text-white rounded-3xl flex items-center justify-center text-3xl font-black shadow-xl shadow-indigo-600/25">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-3 flex-wrap">
                        <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ $user->name }}</h2>
                        @if($user->nik)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ __('Terverifikasi Resmi') }}</span>
                            </span>
                        @elseif($pendingRequest)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                <span>{{ __('Menunggu Verifikasi') }}</span>
                            </span>
                        @elseif($latestRequest && $latestRequest->status === 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>{{ __('Pengajuan Ditolak') }}</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                                <span>{{ __('Belum Mengajukan KYC') }}</span>
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-400 text-xs font-bold mt-1">{{ $user->email }} • {{ __('Peran') }}: <span class="uppercase tracking-widest text-indigo-600 dark:text-indigo-400">{{ $user->role }}</span></p>
                </div>
            </div>

            <!-- Tab Switcher Navigation -->
            <div class="flex items-center p-1.5 bg-slate-100 dark:bg-slate-900/80 rounded-2xl border border-slate-200 dark:border-slate-700/80">
                <button type="button" @click="activeTab = 'basic'" :class="activeTab === 'basic' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-white shadow-md shadow-slate-200/50 dark:shadow-none' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all">
                    {{ __('Informasi Dasar') }}
                </button>
                <button type="button" @click="activeTab = 'legal'" :class="activeTab === 'legal' ? 'bg-white dark:bg-slate-800 text-indigo-600 dark:text-white shadow-md shadow-slate-200/50 dark:shadow-none' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all">
                    {{ __('Dokumen Legalitas (KYC)') }}
                </button>
            </div>
        </div>

        @if(session('status') === 'profile-updated')
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-emerald-600 dark:text-emerald-400 text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>{{ __('Informasi profil dasar Anda berhasil disimpan.') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl text-emerald-600 dark:text-emerald-400 text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 rounded-2xl text-rose-600 dark:text-rose-400 text-xs font-bold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- TAB 1: INFORMASI DASAR & KONTAK -->
        <div x-show="activeTab === 'basic'" x-transition class="space-y-8">
            <div class="premium-card p-8 md:p-10 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none">
                <div class="flex items-center gap-3 mb-8 border-b border-slate-100 dark:border-slate-700 pb-6">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-900 dark:text-white">{{ __('Informasi Pribadi & Kontak') }}</h3>
                        <p class="text-slate-400 text-xs font-medium">{{ __('Data utama untuk identitas akun dan korespondensi resmi.') }}</p>
                    </div>
                </div>

                <form method="post" action="{{ route('profile.update') }}" class="space-y-8">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Nama Lengkap') }} *</label>
                            <input name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all placeholder:text-slate-300">
                            @if($errors->has('name')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->first('name') }}</p> @endif
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-center justify-between ml-1">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500">{{ __('Alamat Email') }}</label>
                                <span class="inline-flex items-center gap-1 text-[10px] font-black text-emerald-600 uppercase tracking-widest">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    {{ __('Terverifikasi (Read-only)') }}
                                </span>
                            </div>
                            <input type="email" value="{{ $user->email }}" disabled readonly class="w-full px-5 py-3.5 bg-slate-100/70 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700/50 rounded-2xl text-sm font-bold text-slate-500 dark:text-slate-400 cursor-not-allowed">
                            <p class="text-[10px] text-slate-400 font-medium ml-1 italic">{{ __('Email akun terikat pada otentikasi utama dan tidak dapat diubah sembarangan.') }}</p>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Nomor Telepon / WhatsApp') }}</label>
                            <input name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="081234567890" class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all placeholder:text-slate-400">
                            @if($errors->has('phone')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->first('phone') }}</p> @endif
                        </div>

                        <div class="space-y-2 md:col-span-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Alamat Domisili / Perusahaan') }} *</label>
                            <textarea name="address" rows="3" required class="w-full px-5 py-3.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 transition-all placeholder:text-slate-400" placeholder="{{ __('Masukkan alamat lengkap beserta kota dan kode pos') }}">{{ old('address', $user->address) }}</textarea>
                            @if($errors->has('address')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->first('address') }}</p> @endif
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end">
                        <button type="submit" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-indigo-600/25 transition-all active:scale-95">
                            {{ __('Simpan Informasi Dasar') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TAB 2: DOKUMEN LEGALITAS & IDENTITAS BISNIS (KYC) -->
        <div id="legal-verification" x-show="activeTab === 'legal'" x-transition class="space-y-8">
            <div class="premium-card p-8 md:p-10 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none">
                <!-- Header Card -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 border-b border-slate-100 dark:border-slate-700 pb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/50 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-900 dark:text-white">{{ __('Verifikasi Dokumen Legalitas (KYC)') }}</h3>
                            <p class="text-slate-400 text-xs font-medium">{{ __('Data resmi untuk kepatuhan hukum dan penerbitan faktur pajak / lisensi.') }}</p>
                        </div>
                    </div>

                    {{-- Badges & Action Buttons --}}
                    <div class="flex items-center gap-3 flex-wrap">
                        @if($pendingRequest)
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800 text-xs font-black">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                {{ __('Tiket Sedang Ditinjau') }}: #{{ $pendingRequest->ticket_no }}
                            </span>
                        @elseif($user->nik)
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-xs font-black">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ __('Terverifikasi Resmi') }}
                            </span>
                            <button type="button" @click="changeTicketModalOpen = true" class="px-5 py-2.5 bg-slate-900 dark:bg-indigo-600 hover:bg-indigo-600 text-white rounded-2xl text-xs font-black transition-all shadow-md active:scale-95">
                                {{ __('Ajukan Perubahan Data') }}
                            </button>
                        @elseif($latestRequest && $latestRequest->status === 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800 text-xs font-black">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                {{ __('Pengajuan Ditolak') }}
                            </span>
                            <button type="button" @click="newTicketModalOpen = true" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-2xl text-xs font-black transition-all shadow-md active:scale-95">
                                {{ __('Buka Tiket Pengajuan Baru') }}
                            </button>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 text-xs font-black">
                                {{ __('Belum Terverifikasi') }}
                            </span>
                            <button type="button" @click="newTicketModalOpen = true" class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-2xl text-xs font-black transition-all shadow-md active:scale-95">
                                {{ __('Buka Tiket Pengajuan Verifikasi') }}
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Alert Banner for Pending State --}}
                @if($pendingRequest)
                    <div class="mb-8 p-6 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-950/30 dark:to-orange-950/30 border border-amber-200 dark:border-amber-800 rounded-3xl flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-amber-500/25">
                            <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-slate-900 dark:text-white">{{ __('Dokumen Sedang Ditinjau Tim Kepatuhan') }}</h4>
                            <p class="text-xs font-medium text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
                                {{ __('Pengajuan verifikasi dokumen Anda diajukan pada :date dan saat ini dalam antrean peninjauan oleh tim admin. Selama proses ini, formulir dikunci.', ['date' => $pendingRequest->submitted_at?->translatedFormat('d M Y H:i') ?? $pendingRequest->created_at->translatedFormat('d M Y H:i')]) }}
                            </p>
                        </div>
                    </div>
                @elseif($latestRequest && $latestRequest->status === 'rejected')
                    <div class="mb-8 p-6 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 rounded-3xl flex items-start gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-rose-500/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-rose-700 dark:text-rose-400">{{ __('Pengajuan Sebelumnya Ditolak') }}</h4>
                            <p class="text-xs font-bold text-slate-700 dark:text-slate-300 mt-1">
                                {{ __('Alasan Penolakan:') }} <span class="text-rose-600 dark:text-rose-400 font-black">"{{ $latestRequest->rejection_reason }}"</span>
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Silakan tinjau kembali data Anda dan kirimkan pengajuan baru di bawah ini.') }}</p>
                        </div>
                    </div>
                @endif

                {{-- SECTION 1: READ-ONLY VERIFIED DOCUMENTS VIEW --}}
                <div class="space-y-6">
                    <div class="p-5 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-200 dark:border-slate-700 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span class="text-xs font-bold text-slate-600 dark:text-slate-300">{{ __('Data Dilindungi & Terenkripsi Sesuai UU Perlindungan Data Pribadi (UU PDP No. 27/2022)') }}</span>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Tampilan Read-Only') }}</span>
                    </div>

                    @if($user->nik)
                        {{-- Verified Data Grid --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {{-- Full Legal Name --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Nama Lengkap Sesuai KTP / Identitas') }}</span>
                                    <div class="text-base font-bold text-slate-900 dark:text-white">
                                        {{ $user->legal_name ?? $user->name }}
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 mt-3 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ __('Resmi Tercatat') }}
                                </span>
                            </div>

                            {{-- NIK / National ID --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Nomor Induk Kependudukan (NIK / KTP)') }}</span>
                                    <div class="text-base font-mono font-black text-slate-900 dark:text-white tracking-wider">
                                        {{ mask_nik($user->nik) }}
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 mt-3 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ __('Terverifikasi Resmi') }}
                                </span>
                            </div>

                            {{-- NIB --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Nomor Induk Berusaha (NIB)') }}</span>
                                    <div class="text-base font-mono font-black text-slate-900 dark:text-white tracking-wider">
                                        {{ $user->nib ? mask_nib($user->nib) : '-' }}
                                    </div>
                                    @if($user->nib_photo_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $user->nib_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                {{ __('Lihat Dokumen NIB') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 mt-3 block">{{ $user->nib ? __('Terverifikasi') : __('Tidak Dicantumkan') }}</span>
                            </div>

                            {{-- NPWP --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Nomor Pokok Wajib Pajak (NPWP)') }}</span>
                                    <div class="text-base font-mono font-black text-slate-900 dark:text-white tracking-wider">
                                        {{ $user->npwp ? mask_npwp($user->npwp) : '-' }}
                                    </div>
                                    @if($user->npwp_photo_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $user->npwp_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                {{ __('Lihat Kartu NPWP') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 mt-3 block">{{ $user->npwp ? __('Terverifikasi') : __('Tidak Dicantumkan') }}</span>
                            </div>

                            {{-- Legal Address --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Alamat Lengkap Sesuai KTP / Identitas') }}</span>
                                    <div class="text-xs font-bold text-slate-900 dark:text-white leading-relaxed">
                                        {{ $user->legal_address ?? $user->address ?? '-' }}
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 mt-3 inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ __('Resmi Tercatat') }}
                                </span>
                            </div>

                            {{-- KTP Document Attachment --}}
                            <div class="p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block mb-2">{{ __('Foto KTP / Kartu Identitas Resmi') }}</span>
                                    @if($user->ktp_photo_path)
                                        <div class="mt-1">
                                            <a href="{{ asset('storage/' . $user->ktp_photo_path) }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 text-indigo-600 dark:text-indigo-400 text-xs font-black hover:underline">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                {{ __('Lihat Dokumen Terverifikasi') }}
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ __('Tersimpan di Arsip Aman') }}</span>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 mt-3 block">
                                    {{ __('Tanggal Verifikasi') }}: {{ $user->legal_verified_at?->translatedFormat('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @else
                        {{-- Unverified Read-Only State --}}
                        <div class="p-10 bg-slate-50/70 dark:bg-slate-900/40 border-2 border-dashed border-slate-200 dark:border-slate-700/80 rounded-3xl text-center space-y-4">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="max-w-md mx-auto">
                                <h4 class="text-base font-black text-slate-800 dark:text-slate-200">{{ __('Belum Ada Dokumen Legalitas Terverifikasi') }}</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                    {{ __('Bagian ini hanya menampilkan data dokumen resmi yang telah disetujui oleh Superadmin. Untuk memverifikasi akun Anda, silakan ajukan tiket verifikasi melalui tombol di bawah ini.') }}
                                </p>
                            </div>
                            @if(!$pendingRequest)
                                <div class="pt-2">
                                    <button type="button" @click="newTicketModalOpen = true" class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-2xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-teal-600/20 active:scale-95">
                                        {{ __('Buka Tiket Pengajuan Verifikasi') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- SECTION 2: VERIFICATION TICKET HISTORY & TRACKER --}}
                <div class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">{{ __('Riwayat Tiket Pengajuan Verifikasi') }}</h4>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">{{ __('Lacak status pemeriksaan dokumen identitas dan legalitas akun Anda secara transparan.') }}</p>
                        </div>
                    </div>

                    @if(isset($verificationRequests) && $verificationRequests->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($verificationRequests as $req)
                                <div class="p-6 bg-slate-50 dark:bg-slate-900/60 rounded-2xl border border-slate-200 dark:border-slate-700 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <span class="font-mono text-xs font-black text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/60 px-2.5 py-1 rounded-lg border border-indigo-200 dark:border-indigo-800">
                                                #{{ $req->ticket_no }}
                                            </span>
                                            <span class="text-xs font-black text-slate-700 dark:text-slate-300">
                                                {{ $req->type === 'initial' ? __('Pengajuan Baru') : __('Perubahan Data') }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 font-medium">
                                                {{ $req->submitted_at?->translatedFormat('d M Y H:i') ?? $req->created_at->translatedFormat('d M Y H:i') }}
                                            </span>
                                        </div>

                                        <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-4 flex-wrap">
                                            <span>{{ __('Nama Lengkap') }}: <strong class="text-slate-700 dark:text-slate-200">{{ $req->legal_name ?? $req->user->name }}</strong></span>
                                            <span>{{ __('NIK') }}: <strong class="text-slate-700 dark:text-slate-200 font-mono">{{ mask_nik($req->nik) }}</strong></span>
                                            
                                            <div class="flex items-center gap-3 flex-wrap">
                                                @if($req->ktp_photo_path)
                                                    <a href="{{ asset('storage/' . $req->ktp_photo_path) }}" target="_blank" class="text-indigo-600 dark:text-indigo-400 hover:underline font-bold inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        {{ __('Lihat Foto KTP') }}
                                                    </a>
                                                @endif
                                                @if($req->nib_photo_path)
                                                    <a href="{{ asset('storage/' . $req->nib_photo_path) }}" target="_blank" class="text-teal-600 dark:text-teal-400 hover:underline font-bold inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        {{ __('Lihat Dokumen NIB') }}
                                                    </a>
                                                @endif
                                                @if($req->npwp_photo_path)
                                                    <a href="{{ asset('storage/' . $req->npwp_photo_path) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline font-bold inline-flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        {{ __('Lihat Kartu NPWP') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        @if($req->status === 'rejected' && $req->rejection_reason)
                                            <div class="mt-2 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300">
                                                <strong>{{ __('Alasan Penolakan:') }}</strong> {{ $req->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="shrink-0">
                                        @if($req->status === 'pending')
                                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800 text-xs font-black">
                                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                                {{ __('Dalam Antrean Peninjauan') }}
                                            </span>
                                        @elseif($req->status === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-xs font-black">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                {{ __('Disetujui Resmi') }}
                                            </span>
                                        @elseif($req->status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800 text-xs font-black">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                {{ __('Ditolak') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">{{ __('Belum ada riwayat tiket verifikasi yang dibuat.') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- KEAMANAN AKUN (PASSWORD CARD) -->
        <div class="premium-card p-8 md:p-10 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none">
            <div class="flex items-center gap-3 mb-8 border-b border-slate-100 dark:border-slate-700 pb-6">
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 dark:text-white">{{ __('Keamanan Sandi Akun') }}</h3>
                    <p class="text-slate-400 text-xs font-medium">{{ __('Gunakan kombinasi kata sandi yang kuat untuk melindungi akun Anda.') }}</p>
                </div>
            </div>

            <form method="post" action="{{ route('password.update') }}" class="space-y-8 max-w-2xl">
                @csrf
                @method('put')

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Kata Sandi Saat Ini') }}</label>
                    <x-password-input name="current_password" required autocomplete="current-password" placeholder="••••••••" />
                    @if($errors->updatePassword->has('current_password')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->updatePassword->first('current_password') }}</p> @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Kata Sandi Baru') }}</label>
                        <x-password-input name="password" required autocomplete="new-password" placeholder="••••••••" />
                        @if($errors->updatePassword->has('password')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->updatePassword->first('password') }}</p> @endif
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500 ml-1">{{ __('Konfirmasi Kata Sandi Baru') }}</label>
                        <x-password-input name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                        @if($errors->updatePassword->has('password_confirmation')) <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $errors->updatePassword->first('password_confirmation') }}</p> @endif
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <button type="submit" class="px-8 py-4 bg-slate-900 dark:bg-indigo-600 hover:bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-xl shadow-slate-900/20 transition-all active:scale-95">
                        {{ __('Perbarui Kata Sandi') }}
                    </button>
                    @if (session('status') === 'password-updated')
                        <span class="text-xs font-bold text-emerald-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            {{ __('Kata sandi berhasil diperbarui.') }}
                        </span>
                    @endif
                </div>
            </form>
        </div>

        <!-- HAPUS AKUN (DANGER ZONE) -->
        <div class="premium-card p-8 md:p-10 rounded-3xl bg-rose-50/50 dark:bg-rose-950/20 border border-rose-200/80 dark:border-rose-900/50">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div>
                    <h3 class="text-lg font-black text-rose-700 dark:text-rose-400">{{ __('Hapus Akun Pengguna') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-lg">{{ __('Setelah akun dihapus, data identitas Anda akan dianonimkan sesuai UU PDP No. 27/2022 tanpa merusak jejak integritas kriptografis ledger.') }}</p>
                </div>
                <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="px-6 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest shrink-0">
                    {{ __('Hapus Akun') }}
                </x-danger-button>
            </div>
        </div>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="p-8 space-y-6">
                @csrf
                @method('delete')

                <div>
                    <h2 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Konfirmasi Penghapusan Akun') }}</h2>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ __('Masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.') }}</p>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Kata Sandi Anda') }}</label>
                    <x-password-input name="password" placeholder="••••••••" />
                    @if($errors->userDeletion->has('password')) <p class="text-rose-500 text-xs font-bold mt-1">{{ $errors->userDeletion->first('password') }}</p> @endif
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <x-secondary-button x-on:click="$dispatch('close')" class="rounded-xl px-5 py-2.5 text-xs font-bold">
                        {{ __('Batal') }}
                    </x-secondary-button>
                    <x-danger-button class="rounded-xl px-6 py-2.5 text-xs font-black">
                        {{ __('Ya, Hapus Akun') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

        <!-- MODAL 1: FORMULIR PENGAJUAN TIKET VERIFIKASI BARU (TELEPORTED TO BODY TO PREVENT PARENT OVERFLOW/WHITE GAP) -->
        <template x-teleport="body">
            <div x-show="newTicketModalOpen" x-cloak class="fixed inset-0 z-[9999] min-h-screen w-screen flex items-center justify-center p-4 md:p-6 bg-slate-900/80 backdrop-blur-md overflow-y-auto">
                <div @click.away="newTicketModalOpen = false" 
                     class="bg-white dark:bg-slate-800 rounded-3xl max-w-2xl w-full p-8 md:p-10 text-left shadow-2xl border border-slate-200 dark:border-slate-700 space-y-6 my-auto"
                     x-data="{
                        isInitial: true,
                        country: '{{ old('country', match(app()->getLocale()) { 'ja' => 'JP', 'zh_CN' => 'CN', 'en' => 'GLOBAL', default => 'ID' }) }}',
                        nameVal: '{{ old('legal_name', $user->legal_name ?? $user->name) }}',
                        nikVal: '{{ old('nik', '') }}',
                        addressVal: '{{ old('legal_address', $user->legal_address ?? $user->address) }}',
                        nibVal: '{{ old('nib', '') }}',
                        npwpVal: '{{ old('npwp', '') }}',
                        ktpFile: null,
                        nibFile: null,
                        npwpFile: null,
                        hasExistingNibPhoto: false,
                        hasExistingNpwpPhoto: false,
                        errors: {},
                        countries: {
                            'ID': {
                                idName: '{{ __('Nomor Induk Kependudukan (NIK / KTP)') }}',
                                idHint: '{{ __('16 digit angka NIK resmi') }}',
                                nibName: '{{ __('Nomor Induk Berusaha (NIB)') }}',
                                nibHint: '{{ __('13 digit angka NIB resmi') }}',
                                npwpName: '{{ __('Nomor Pokok Wajib Pajak (NPWP)') }}',
                                npwpHint: '{{ __('15 atau 16 digit angka (contoh: 01.234.567.8-012.000)') }}'
                            },
                            'JP': {
                                idName: '{{ __('マイナンバー (個人番号)') }}',
                                idHint: '{{ __('12桁の半角数字') }}',
                                nibName: '{{ __('法人番号 (Corporate Number)') }}',
                                nibHint: '{{ __('13桁の半角数字') }}',
                                npwpName: '{{ __('インボイス登録番号 / 税務番号') }}',
                                npwpHint: '{{ __('13桁の数字またはT+13桁') }}'
                            },
                            'CN': {
                                idName: '{{ __('居民身份证号码 (Resident ID)') }}',
                                idHint: '{{ __('18位字符（17位数字+末尾数字或X）') }}',
                                nibName: '{{ __('统一社会信用代码 (USCC)') }}',
                                nibHint: '{{ __('18位大写字母或数字代码') }}',
                                npwpName: '{{ __('纳税人识别号 (Tax ID)') }}',
                                npwpHint: '{{ __('15至20位字符') }}'
                            },
                            'GLOBAL': {
                                idName: '{{ __('National ID / SSN / Passport') }}',
                                idHint: '{{ __('9 to 20 alphanumeric characters') }}',
                                nibName: '{{ __('Business Registration Number') }}',
                                nibHint: '{{ __('8 to 25 alphanumeric characters') }}',
                                npwpName: '{{ __('Tax Identification Number (TIN / VAT)') }}',
                                npwpHint: '{{ __('8 to 25 alphanumeric characters') }}'
                            }
                        },
                        validate() {
                            this.errors = {};
                            const c = this.country;
                            
                            // 1. Legal Name
                            if (!this.nameVal || !this.nameVal.trim()) {
                                this.errors.legal_name = '{{ __('Nama lengkap sesuai identitas resmi wajib diisi.') }}';
                            }

                            // 2. NIK / ID
                            const rawNik = (this.nikVal || '').trim();
                            if (!rawNik) {
                                this.errors.nik = '{{ __('Nomor identitas resmi (NIK/KTP) wajib diisi.') }}';
                            } else {
                                if (c === 'ID') {
                                    if (!/^[0-9]{16}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('Nomor Induk Kependudukan (NIK) Indonesia harus tepat 16 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    if (!/^[0-9]{12}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('マイナンバー（個人番号）は12桁の半角数字で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    if (!/^[0-9]{17}[0-9Xx]$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('居民身份证号码必须为18位有效字符（17位数字+末尾数字或X）。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{9,20}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('National ID must be between 9 and 20 valid characters.') }}';
                                    }
                                }
                            }

                            // 3. Address
                            if (!this.addressVal || !this.addressVal.trim()) {
                                this.errors.legal_address = '{{ __('Alamat lengkap sesuai identitas resmi wajib diisi.') }}';
                            }

                            // 4. KTP photo
                            if (!this.ktpFile) {
                                this.errors.ktp_photo = '{{ __('Foto KTP / identitas resmi asli wajib diunggah.') }}';
                            }

                            // 5. NIB
                            const rawNib = (this.nibVal || '').trim();
                            if (rawNib) {
                                if (c === 'ID') {
                                    if (!/^[0-9]{13}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('Nomor Induk Berusaha (NIB) Indonesia harus tepat 13 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    if (!/^[0-9]{13}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('法人番号は13桁の半角数字で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    if (!/^[0-9A-Za-z]{18}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('统一社会信用代码必须为18位字符。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{8,25}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('Business Registration Number must be between 8 and 25 characters.') }}';
                                    }
                                }

                                if (!this.nibFile) {
                                    this.errors.nib_photo = '{{ __('Foto dokumen bukti NIB resmi wajib diunggah jika nomor NIB diisi.') }}';
                                }
                            }

                            // 6. NPWP
                            const rawNpwp = (this.npwpVal || '').trim();
                            if (rawNpwp) {
                                if (c === 'ID') {
                                    const digits = rawNpwp.replace(/[^0-9]/g, '');
                                    if (digits.length !== 15 && digits.length !== 16) {
                                        this.errors.npwp = '{{ __('Nomor Pokok Wajib Pajak (NPWP) Indonesia harus terdiri dari 15 atau 16 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    const clean = rawNpwp.replace(/[^A-Za-z0-9]/g, '');
                                    if (!/^(T)?[0-9]{13}$/i.test(clean)) {
                                        this.errors.npwp = '{{ __('インボイス登録番号または税務番号は13桁の数字（またはT+13桁）で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    const clean = rawNpwp.replace(/[^A-Za-z0-9]/g, '');
                                    if (!/^[0-9A-Za-z]{15,20}$/.test(clean)) {
                                        this.errors.npwp = '{{ __('纳税人识别号必须为15至20位字符。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{8,25}$/.test(rawNpwp)) {
                                        this.errors.npwp = '{{ __('Tax Identification Number (TIN/VAT) must be between 8 and 25 characters.') }}';
                                    }
                                }

                                if (!this.npwpFile) {
                                    this.errors.npwp_photo = '{{ __('Foto kartu NPWP resmi wajib diunggah jika nomor NPWP diisi.') }}';
                                }
                            }

                            return Object.keys(this.errors).length === 0;
                        },
                        handleSubmit(e) {
                            if (!this.validate()) {
                                e.preventDefault();
                                return false;
                            }
                        }
                     }">
                    <div>
                        <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Formulir Pengajuan Tiket Verifikasi Legalitas') }}</h4>
                        <p class="text-xs text-slate-400 font-medium mt-1">{{ __('Lengkapi formulir identitas di bawah ini untuk membuka tiket verifikasi kepatuhan hukum.') }}</p>
                    </div>

                    <form action="{{ route('profile.legal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate @submit="handleSubmit($event)">
                        @csrf
                        <input type="hidden" name="ticket_form_type" value="new">

                        <div class="space-y-5">
                            {{-- Row 0: Country / Jurisdiction Selector --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">
                                    {{ __('Negara / Yurisdiksi Dokumen') }} *
                                </label>
                                <select name="country" x-model="country" @change="validate()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <option value="ID">🇮🇩 Indonesia (KTP 16 digit, NIB 13 digit, NPWP 15/16 digit)</option>
                                    <option value="JP">🇯🇵 日本 / Japan (マイナンバー 12桁, 法人番号 13桁, インボイス 13/14桁)</option>
                                    <option value="CN">🇨🇳 中国 / China (身份证 18位, 统一社会信用代码 18位, 税号 15-20位)</option>
                                    <option value="GLOBAL">🌐 International / Global (National ID, Business No, Tax ID)</option>
                                </select>
                            </div>

                            {{-- Row 1: Nama & NIK (Horizontally Aligned Inputs) --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col justify-start">
                                    <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                        {{ __('Nama Lengkap Sesuai KTP / Identitas') }} *
                                    </label>
                                    <input name="legal_name" type="text" x-model="nameVal" @input="errors.legal_name = ''" placeholder="{{ __('Nama lengkap sesuai identitas resmi') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <p x-show="errors.legal_name" x-text="errors.legal_name" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                    @error('legal_name') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                </div>
                                <div class="flex flex-col justify-start">
                                    <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                        <span x-text="countries[country].idName"></span> *
                                    </label>
                                    <input name="nik" type="text" x-model="nikVal" @input="errors.nik = ''" :placeholder="countries[country].idHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <p x-show="errors.nik" x-text="errors.nik" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                    @error('nik') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Row 2: Alamat --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">{{ __('Alamat Lengkap Sesuai KTP / Identitas') }} *</label>
                                <textarea name="legal_address" x-model="addressVal" @input="errors.legal_address = ''" rows="2" placeholder="{{ __('Masukkan alamat lengkap beserta kota dan kode pos') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all"></textarea>
                                <p x-show="errors.legal_address" x-text="errors.legal_address" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                @error('legal_address') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Row 3: Foto KTP --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">{{ __('Foto KTP / Kartu Identitas Resmi') }} *</label>
                                <input name="ktp_photo" type="file" @change="ktpFile = $event.target.files[0]; errors.ktp_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300">
                                <p class="text-[10px] text-slate-400 mt-1">{{ __('Unggah foto e-KTP asli (format: JPG, PNG, atau PDF, maks 5MB).') }}</p>
                                <p x-show="errors.ktp_photo" x-text="errors.ktp_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                @error('ktp_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Row 4: NIB & NPWP (Horizontally Aligned + Dynamic Photo Upload) --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                {{-- NIB Column --}}
                                <div class="flex flex-col justify-start space-y-3">
                                    <div>
                                        <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                            <span x-text="countries[country].nibName"></span> ({{ __('Opsional') }})
                                        </label>
                                        <input name="nib" type="text" x-model="nibVal" @input="errors.nib = ''; if(!nibVal || !nibVal.trim()) { errors.nib_photo = ''; nibFile = null; }" :placeholder="countries[country].nibHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                        <p x-show="errors.nib" x-text="errors.nib" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('nib') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div x-show="nibVal && nibVal.trim().length > 0" x-transition class="p-3.5 bg-indigo-50/50 dark:bg-indigo-950/30 rounded-2xl border border-indigo-100 dark:border-indigo-900/40 space-y-1.5">
                                        <label class="text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 block">{{ __('Foto Dokumen NIB Resmi') }} *</label>
                                        <input name="nib_photo" type="file" @change="nibFile = $event.target.files[0]; errors.nib_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-indigo-200 dark:border-indigo-800 rounded-xl text-xs font-bold text-slate-900 dark:text-white file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-black file:bg-indigo-100 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                                        <p class="text-[10px] text-slate-400">{{ __('Unggah foto / scan dokumen NIB asli (JPG, PNG, atau PDF, maks 5MB).') }}</p>
                                        <p x-show="errors.nib_photo" x-text="errors.nib_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('nib_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                {{-- NPWP Column --}}
                                <div class="flex flex-col justify-start space-y-3">
                                    <div>
                                        <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                            <span x-text="countries[country].npwpName"></span> ({{ __('Opsional') }})
                                        </label>
                                        <input name="npwp" type="text" x-model="npwpVal" @input="errors.npwp = ''; if(!npwpVal || !npwpVal.trim()) { errors.npwp_photo = ''; npwpFile = null; }" :placeholder="countries[country].npwpHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                        <p x-show="errors.npwp" x-text="errors.npwp" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('npwp') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div x-show="npwpVal && npwpVal.trim().length > 0" x-transition class="p-3.5 bg-indigo-50/50 dark:bg-indigo-950/30 rounded-2xl border border-indigo-100 dark:border-indigo-900/40 space-y-1.5">
                                        <label class="text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 block">{{ __('Foto Kartu NPWP Resmi') }} *</label>
                                        <input name="npwp_photo" type="file" @change="npwpFile = $event.target.files[0]; errors.npwp_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-indigo-200 dark:border-indigo-800 rounded-xl text-xs font-bold text-slate-900 dark:text-white file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-black file:bg-indigo-100 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                                        <p class="text-[10px] text-slate-400">{{ __('Unggah foto / scan kartu NPWP asli (JPG, PNG, atau PDF, maks 5MB).') }}</p>
                                        <p x-show="errors.npwp_photo" x-text="errors.npwp_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('npwp_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                            <button type="button" @click="newTicketModalOpen = false" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700">{{ __('Batal') }}</button>
                            <button type="submit" class="px-7 py-3 rounded-2xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-black shadow-lg shadow-teal-600/25 active:scale-95 transition-all">{{ __('Kirim Tiket Verifikasi') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- MODAL 2: FORMULIR PENGAJUAN TIKET PERUBAHAN DATA (TELEPORTED TO BODY) -->
        <template x-teleport="body">
            <div x-show="changeTicketModalOpen" x-cloak class="fixed inset-0 z-[9999] min-h-screen w-screen flex items-center justify-center p-4 md:p-6 bg-slate-900/80 backdrop-blur-md overflow-y-auto">
                <div @click.away="changeTicketModalOpen = false" 
                     class="bg-white dark:bg-slate-800 rounded-3xl max-w-2xl w-full p-8 md:p-10 text-left shadow-2xl border border-slate-200 dark:border-slate-700 space-y-6 my-auto"
                     x-data="{
                        isInitial: false,
                        country: '{{ old('country', $user->country ?? match(app()->getLocale()) { 'ja' => 'JP', 'zh_CN' => 'CN', 'en' => 'GLOBAL', default => 'ID' }) }}',
                        nameVal: '{{ old('legal_name', $user->legal_name ?? $user->name) }}',
                        nikVal: '{{ old('nik', $user->nik ?? '') }}',
                        addressVal: '{{ old('legal_address', $user->legal_address ?? $user->address) }}',
                        nibVal: '{{ old('nib', $user->nib ?? '') }}',
                        npwpVal: '{{ old('npwp', $user->npwp ?? '') }}',
                        reasonVal: '{{ old('reason', '') }}',
                        ktpFile: null,
                        nibFile: null,
                        npwpFile: null,
                        hasExistingNibPhoto: {{ !empty($user->nib_photo_path) ? 'true' : 'false' }},
                        hasExistingNpwpPhoto: {{ !empty($user->npwp_photo_path) ? 'true' : 'false' }},
                        errors: {},
                        countries: {
                            'ID': {
                                idName: '{{ __('Nomor Induk Kependudukan (NIK / KTP)') }}',
                                idHint: '{{ __('16 digit angka NIK resmi') }}',
                                nibName: '{{ __('Nomor Induk Berusaha (NIB)') }}',
                                nibHint: '{{ __('13 digit angka NIB resmi') }}',
                                npwpName: '{{ __('Nomor Pokok Wajib Pajak (NPWP)') }}',
                                npwpHint: '{{ __('15 atau 16 digit angka (contoh: 01.234.567.8-012.000)') }}'
                            },
                            'JP': {
                                idName: '{{ __('マイナンバー (個人番号)') }}',
                                idHint: '{{ __('12桁の半角数字') }}',
                                nibName: '{{ __('法人番号 (Corporate Number)') }}',
                                nibHint: '{{ __('13桁の半角数字') }}',
                                npwpName: '{{ __('インボイス登録番号 / 税務番号') }}',
                                npwpHint: '{{ __('13桁の数字またはT+13桁') }}'
                            },
                            'CN': {
                                idName: '{{ __('居民身份证号码 (Resident ID)') }}',
                                idHint: '{{ __('18位字符（17位数字+末尾数字或X）') }}',
                                nibName: '{{ __('统一社会信用代码 (USCC)') }}',
                                nibHint: '{{ __('18位大写字母或数字代码') }}',
                                npwpName: '{{ __('纳税人识别号 (Tax ID)') }}',
                                npwpHint: '{{ __('15至20位字符') }}'
                            },
                            'GLOBAL': {
                                idName: '{{ __('National ID / SSN / Passport') }}',
                                idHint: '{{ __('9 to 20 alphanumeric characters') }}',
                                nibName: '{{ __('Business Registration Number') }}',
                                nibHint: '{{ __('8 to 25 alphanumeric characters') }}',
                                npwpName: '{{ __('Tax Identification Number (TIN / VAT)') }}',
                                npwpHint: '{{ __('8 to 25 alphanumeric characters') }}'
                            }
                        },
                        validate() {
                            this.errors = {};
                            const c = this.country;
                            
                            // 1. Legal Name
                            if (!this.nameVal || !this.nameVal.trim()) {
                                this.errors.legal_name = '{{ __('Nama lengkap sesuai identitas resmi wajib diisi.') }}';
                            }

                            // 2. NIK / ID
                            const rawNik = (this.nikVal || '').trim();
                            if (!rawNik) {
                                this.errors.nik = '{{ __('Nomor identitas resmi (NIK/KTP) wajib diisi.') }}';
                            } else {
                                if (c === 'ID') {
                                    if (!/^[0-9]{16}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('Nomor Induk Kependudukan (NIK) Indonesia harus tepat 16 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    if (!/^[0-9]{12}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('マイナンバー（個人番号）は12桁の半角数字で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    if (!/^[0-9]{17}[0-9Xx]$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('居民身份证号码必须为18位有效字符（17位数字+末尾数字或X）。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{9,20}$/.test(rawNik)) {
                                        this.errors.nik = '{{ __('National ID must be between 9 and 20 valid characters.') }}';
                                    }
                                }
                            }

                            // 3. Address
                            if (!this.addressVal || !this.addressVal.trim()) {
                                this.errors.legal_address = '{{ __('Alamat lengkap sesuai identitas resmi wajib diisi.') }}';
                            }

                            // 4. Reason
                            if (!this.reasonVal || !this.reasonVal.trim() || this.reasonVal.trim().length < 5) {
                                this.errors.reason = '{{ __('Alasan permohonan perubahan data wajib diisi.') }}';
                            }

                            // 5. NIB
                            const rawNib = (this.nibVal || '').trim();
                            if (rawNib) {
                                if (c === 'ID') {
                                    if (!/^[0-9]{13}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('Nomor Induk Berusaha (NIB) Indonesia harus tepat 13 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    if (!/^[0-9]{13}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('法人番号は13桁の半角数字で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    if (!/^[0-9A-Za-z]{18}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('统一社会信用代码必须为18位字符。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{8,25}$/.test(rawNib)) {
                                        this.errors.nib = '{{ __('Business Registration Number must be between 8 and 25 characters.') }}';
                                    }
                                }

                                if (!this.nibFile && !this.hasExistingNibPhoto) {
                                    this.errors.nib_photo = '{{ __('Foto dokumen bukti NIB resmi wajib diunggah jika nomor NIB diisi.') }}';
                                }
                            }

                            // 6. NPWP
                            const rawNpwp = (this.npwpVal || '').trim();
                            if (rawNpwp) {
                                if (c === 'ID') {
                                    const digits = rawNpwp.replace(/[^0-9]/g, '');
                                    if (digits.length !== 15 && digits.length !== 16) {
                                        this.errors.npwp = '{{ __('Nomor Pokok Wajib Pajak (NPWP) Indonesia harus terdiri dari 15 atau 16 digit angka.') }}';
                                    }
                                } else if (c === 'JP') {
                                    const clean = rawNpwp.replace(/[^A-Za-z0-9]/g, '');
                                    if (!/^(T)?[0-9]{13}$/i.test(clean)) {
                                        this.errors.npwp = '{{ __('インボイス登録番号または税務番号は13桁の数字（またはT+13桁）で入力してください。') }}';
                                    }
                                } else if (c === 'CN') {
                                    const clean = rawNpwp.replace(/[^A-Za-z0-9]/g, '');
                                    if (!/^[0-9A-Za-z]{15,20}$/.test(clean)) {
                                        this.errors.npwp = '{{ __('纳税人识别号必须为15至20位字符。') }}';
                                    }
                                } else {
                                    if (!/^[A-Za-z0-9\-]{8,25}$/.test(rawNpwp)) {
                                        this.errors.npwp = '{{ __('Tax Identification Number (TIN/VAT) must be between 8 and 25 characters.') }}';
                                    }
                                }

                                if (!this.npwpFile && !this.hasExistingNpwpPhoto) {
                                    this.errors.npwp_photo = '{{ __('Foto kartu NPWP resmi wajib diunggah jika nomor NPWP diisi.') }}';
                                }
                            }

                            return Object.keys(this.errors).length === 0;
                        },
                        handleSubmit(e) {
                            if (!this.validate()) {
                                e.preventDefault();
                                return false;
                            }
                        }
                     }">
                    <div>
                        <h4 class="text-xl font-black text-slate-900 dark:text-white">{{ __('Formulir Pengajuan Perubahan Data Dokumen') }}</h4>
                        <p class="text-xs text-slate-400 font-medium mt-1">{{ __('Selama permohonan ini ditinjau oleh admin, data legalitas aktif Anda yang lama akan tetap berlaku.') }}</p>
                    </div>

                    <form action="{{ route('profile.legal.change') }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate @submit="handleSubmit($event)">
                        @csrf
                        <input type="hidden" name="ticket_form_type" value="change">

                        <div class="space-y-5">
                            {{-- Row 0: Country Selector --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">
                                    {{ __('Negara / Yurisdiksi Dokumen') }} *
                                </label>
                                <select name="country" x-model="country" @change="validate()" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <option value="ID">🇮🇩 Indonesia (KTP 16 digit, NIB 13 digit, NPWP 15/16 digit)</option>
                                    <option value="JP">🇯🇵 日本 / Japan (マイナンバー 12桁, 法人番号 13桁, インボイス 13/14桁)</option>
                                    <option value="CN">🇨🇳 中国 / China (身份证 18位, 统一社会信用代码 18位, 税号 15-20位)</option>
                                    <option value="GLOBAL">🌐 International / Global (National ID, Business No, Tax ID)</option>
                                </select>
                            </div>

                            {{-- Row 1: Nama & NIK --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col justify-start">
                                    <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                        {{ __('Nama Lengkap Baru') }} *
                                    </label>
                                    <input name="legal_name" type="text" x-model="nameVal" @input="errors.legal_name = ''" placeholder="{{ __('Nama lengkap sesuai identitas resmi') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <p x-show="errors.legal_name" x-text="errors.legal_name" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                    @error('legal_name') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                </div>
                                <div class="flex flex-col justify-start">
                                    <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                        <span x-text="countries[country].idName"></span> *
                                    </label>
                                    <input name="nik" type="text" x-model="nikVal" @input="errors.nik = ''" :placeholder="countries[country].idHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                    <p x-show="errors.nik" x-text="errors.nik" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                    @error('nik') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Row 2: Alamat --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">{{ __('Alamat Lengkap Baru') }} *</label>
                                <textarea name="legal_address" x-model="addressVal" @input="errors.legal_address = ''" rows="2" placeholder="{{ __('Masukkan alamat lengkap beserta kota dan kode pos') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all"></textarea>
                                <p x-show="errors.legal_address" x-text="errors.legal_address" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                @error('legal_address') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Row 3: Foto KTP Baru --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">{{ __('Foto Dokumen KTP Baru') }} ({{ __('Opsional jika tidak berubah') }})</label>
                                <input name="ktp_photo" type="file" @change="ktpFile = $event.target.files[0]; errors.ktp_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-950 dark:file:text-indigo-300">
                                <p x-show="errors.ktp_photo" x-text="errors.ktp_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                @error('ktp_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            {{-- Row 4: NIB & NPWP Baru --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="flex flex-col justify-start space-y-3">
                                    <div>
                                        <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                            <span x-text="countries[country].nibName"></span> ({{ __('Opsional') }})
                                        </label>
                                        <input name="nib" type="text" x-model="nibVal" @input="errors.nib = ''; if(!nibVal || !nibVal.trim()) { errors.nib_photo = ''; nibFile = null; }" :placeholder="countries[country].nibHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                        <p x-show="errors.nib" x-text="errors.nib" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('nib') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div x-show="nibVal && nibVal.trim().length > 0" x-transition class="p-3.5 bg-indigo-50/50 dark:bg-indigo-950/30 rounded-2xl border border-indigo-100 dark:border-indigo-900/40 space-y-1.5">
                                        <label class="text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 block">{{ __('Foto Dokumen NIB Baru') }}</label>
                                        <input name="nib_photo" type="file" @change="nibFile = $event.target.files[0]; errors.nib_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-indigo-200 dark:border-indigo-800 rounded-xl text-xs font-bold text-slate-900 dark:text-white file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-black file:bg-indigo-100 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                                        <p x-show="errors.nib_photo" x-text="errors.nib_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('nib_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="flex flex-col justify-start space-y-3">
                                    <div>
                                        <label class="min-h-[2.5rem] flex items-end text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5 leading-snug">
                                            <span x-text="countries[country].npwpName"></span> ({{ __('Opsional') }})
                                        </label>
                                        <input name="npwp" type="text" x-model="npwpVal" @input="errors.npwp = ''; if(!npwpVal || !npwpVal.trim()) { errors.npwp_photo = ''; npwpFile = null; }" :placeholder="countries[country].npwpHint" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all">
                                        <p x-show="errors.npwp" x-text="errors.npwp" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('npwp') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div x-show="npwpVal && npwpVal.trim().length > 0" x-transition class="p-3.5 bg-indigo-50/50 dark:bg-indigo-950/30 rounded-2xl border border-indigo-100 dark:border-indigo-900/40 space-y-1.5">
                                        <label class="text-[10px] font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 block">{{ __('Foto Kartu NPWP Baru') }}</label>
                                        <input name="npwp_photo" type="file" @change="npwpFile = $event.target.files[0]; errors.npwp_photo = ''" accept="image/jpeg,image/png,image/jpg,application/pdf" class="w-full px-3 py-2 bg-white dark:bg-slate-900 border border-indigo-200 dark:border-indigo-800 rounded-xl text-xs font-bold text-slate-900 dark:text-white file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-black file:bg-indigo-100 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-200">
                                        <p x-show="errors.npwp_photo" x-text="errors.npwp_photo" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                        @error('npwp_photo') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Row 5: Alasan Perubahan --}}
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-1.5">{{ __('Alasan Permohonan Perubahan') }} *</label>
                                <textarea name="reason" x-model="reasonVal" @input="errors.reason = ''" rows="3" placeholder="{{ __('Tuliskan alasan permohonan perubahan data (misal: koreksi nomor KTP, perubahan NPWP perusahaan)...') }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-bold text-slate-900 dark:text-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/10 transition-all"></textarea>
                                <p x-show="errors.reason" x-text="errors.reason" class="text-rose-500 text-[10px] font-bold mt-1.5"></p>
                                @error('reason') <p class="text-rose-500 text-[10px] font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-700">
                            <button type="button" @click="changeTicketModalOpen = false" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700">{{ __('Batal') }}</button>
                            <button type="submit" class="px-7 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black shadow-lg shadow-indigo-600/25 active:scale-95 transition-all">{{ __('Kirim Permohonan Perubahan') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>
