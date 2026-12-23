<x-app-layout>
    <x-slot name="header">
        {{ __('Verifikasi Legalitas & Dokumen KYC') }}
    </x-slot>

    <div class="space-y-8">
        <!-- Top Action Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Verifikasi Dokumen Legalitas') }}</h3>
                <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-1">{{ __('Tinjau pengajuan NIK, NIB, dan NPWP pengguna untuk kepatuhan hukum dan transaksi aman.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800 text-xs font-black">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                    {{ locale_num($pendingCount) }} {{ __('Menunggu') }}
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-xs font-black">
                    {{ locale_num($approvedCount) }} {{ __('Disetujui') }}
                </span>
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800 text-xs font-black">
                    {{ locale_num($rejectedCount) }} {{ __('Ditolak') }}
                </span>
            </div>
        </div>

        <!-- Category Switcher Tabs -->
        @php
            $csTicketsCount = \App\Models\Ticket::count();
        @endphp
        <div class="flex items-center gap-3 p-1.5 bg-slate-100 dark:bg-slate-800/80 rounded-2xl w-fit border border-slate-200/80 dark:border-slate-700">
            <a href="{{ route('admin.legal-verifications.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black bg-white dark:bg-slate-700 text-indigo-600 dark:text-white shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                {{ __('Tiket Verifikasi Legalitas (KYC)') }} ({{ locale_num($pendingCount) }})
            </a>
            <a href="{{ route('admin.tickets.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                {{ __('Tiket Bantuan CS') }} ({{ locale_num($csTicketsCount) }})
            </a>
        </div>

        <!-- Filter Tabs & Search Card -->
        <div class="premium-card rounded-3xl p-6 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.legal-verifications.index', ['status' => 'pending', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ $status === 'pending' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Menunggu') }} ({{ locale_num($pendingCount) }})
                </a>
                <a href="{{ route('admin.legal-verifications.index', ['status' => 'approved', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ $status === 'approved' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Disetujui') }} ({{ locale_num($approvedCount) }})
                </a>
                <a href="{{ route('admin.legal-verifications.index', ['status' => 'rejected', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ $status === 'rejected' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Ditolak') }} ({{ locale_num($rejectedCount) }})
                </a>
                <a href="{{ route('admin.legal-verifications.index', ['status' => 'all', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ $status === 'all' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Semua') }}
                </a>
            </div>

            <x-table-search 
                :action="route('admin.legal-verifications.index')" 
                :placeholder="__('Cari nama atau email pengguna...')" 
            />
        </div>

        <!-- Table Card -->
        <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
            <div class="p-6 md:p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ __('Antrean Verifikasi') }}</span>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 dark:text-white mt-1">{{ __('Daftar Pengajuan Legalitas') }}</h4>
                </div>
                <div>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
                        {{ locale_num($requests->total()) }} {{ __('Pengajuan') }}
                    </span>
                </div>
            </div>

            @if($requests->isEmpty())
                <div class="px-6 py-14 md:py-16 text-center">
                    <div class="flex flex-col items-center gap-3 py-4">
                        <div class="w-14 h-14 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.044m0 0a11.954 11.954 0 018.618 3.044m0 0a11.954 11.954 0 018.618-3.044M12 2.944a11.955 11.955 0 01-8.618 3.044"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('Tidak ada pengajuan ditemukan') }}</h4>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-1">{{ __('Tidak ada data pengajuan verifikasi legalitas pada status ini.') }}</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[850px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Tiket & Pengguna') }}</th>
                                <th class="px-6 py-4">{{ __('Tipe') }}</th>
                                <th class="px-6 py-4">{{ __('Data Identitas (KTP)') }}</th>
                                <th class="px-6 py-4">{{ __('NIB / NPWP') }}</th>
                                <th class="px-6 py-4">{{ __('Dokumen KTP') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4">{{ __('Tanggal Diajukan') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @foreach($requests as $req)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="inline-block mb-1">
                                            <span class="font-mono text-[11px] font-black px-2 py-0.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                                                #{{ $req->ticket_no }}
                                            </span>
                                        </div>
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $req->legal_name ?? $req->user?->name ?? __('Unknown') }}</div>
                                        <div class="text-xs text-slate-400 dark:text-slate-500">{{ $req->user?->email }}</div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($req->type === 'update')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 border border-purple-200 dark:border-purple-800">
                                                {{ __('Perubahan Data') }}
                                            </span>
                                            @if($req->reason)
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 italic mt-1 max-w-xs truncate" title="{{ $req->reason }}">
                                                    "{{ $req->reason }}"
                                                </p>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800">
                                                {{ __('Pengajuan Awal') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 space-y-1">
                                        <div><span class="text-[10px] font-bold text-slate-400">{{ __('NIK') }}:</span> <code class="text-xs font-mono font-bold bg-slate-100 dark:bg-slate-900/70 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200">{{ $req->nik ?? '-' }}</code></div>
                                        @if($req->legal_address)
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 max-w-xs" title="{{ $req->legal_address }}">
                                                {{ $req->legal_address }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 space-y-1">
                                        <div><span class="text-[10px] font-bold text-slate-400">{{ __('NIB') }}:</span> <code class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300">{{ $req->nib ?? '-' }}</code></div>
                                        <div><span class="text-[10px] font-bold text-slate-400">{{ __('NPWP') }}:</span> <code class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300">{{ $req->npwp ?? '-' }}</code></div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col gap-1.5">
                                            @if($req->ktp_photo_path)
                                                <a href="{{ asset('storage/' . $req->ktp_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/50 border border-slate-200 dark:border-slate-700 text-[11px] font-bold transition-all">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    <span>{{ __('KTP') }}</span>
                                                </a>
                                            @endif
                                            @if($req->nib_photo_path)
                                                <a href="{{ asset('storage/' . $req->nib_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 hover:bg-teal-100 border border-teal-200 dark:border-teal-800 text-[11px] font-bold transition-all">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    <span>{{ __('NIB') }}</span>
                                                </a>
                                            @endif
                                            @if($req->npwp_photo_path)
                                                <a href="{{ asset('storage/' . $req->npwp_photo_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 hover:bg-blue-100 border border-blue-200 dark:border-blue-800 text-[11px] font-bold transition-all">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    <span>{{ __('NPWP') }}</span>
                                                </a>
                                            @endif
                                            @if(!$req->ktp_photo_path && !$req->nib_photo_path && !$req->npwp_photo_path)
                                                <span class="text-xs text-slate-400 font-bold">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($req->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                {{ __('Menunggu') }}
                                            </span>
                                        @elseif($req->status === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                {{ __('Disetujui') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                {{ __('Ditolak') }}
                                            </span>
                                            @if($req->rejection_reason)
                                                <p class="text-[10px] text-rose-500 dark:text-rose-400 mt-1 max-w-xs truncate" title="{{ $req->rejection_reason }}">
                                                    {{ $req->rejection_reason }}
                                                </p>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-xs text-slate-500 dark:text-slate-400 font-bold">
                                        {{ $req->submitted_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        @if($req->status === 'pending')
                                            <div class="flex items-center justify-end gap-2" x-data="{ rejectOpen: false }">
                                                <!-- Approve Button -->
                                                <form action="{{ route('admin.legal-verifications.approve', $req->id) }}" method="POST" data-confirm="{{ __('Apakah Anda yakin menyetujui data legalitas pengguna ini? Data akan langsung disalin ke profil resmi.') }}" data-confirm-title="{{ __('Setujui Verifikasi Legalitas') }}" data-confirm-btn="{{ __('Ya, Setujui') }}">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black transition-all shadow-md shadow-emerald-600/20">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                        <span>{{ __('Setujui') }}</span>
                                                    </button>
                                                </form>

                                                <!-- Reject Modal Trigger -->
                                                <button type="button" @click="rejectOpen = true" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 text-rose-600 dark:text-rose-400 text-xs font-black border border-rose-200 dark:border-rose-800 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    <span>{{ __('Tolak') }}</span>
                                                </button>

                                                <!-- Reject Modal -->
                                                <div x-show="rejectOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm transition-opacity">
                                                    <div @click.away="rejectOpen = false" class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-slate-100 dark:border-slate-800 transform transition-all text-left">
                                                        <!-- Header -->
                                                        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                                                            <div class="flex items-center gap-2.5">
                                                                <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-600 flex items-center justify-center">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                                </div>
                                                                <h4 class="text-lg font-semibold text-slate-900 dark:text-white">{{ __('Tolak Pengajuan Legalitas') }}</h4>
                                                            </div>
                                                            <button type="button" @click="rejectOpen = false" class="p-1.5 text-slate-400 rounded-lg hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-300 transition-colors">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        </div>

                                                        <form action="{{ route('admin.legal-verifications.reject', $req->id) }}" method="POST" class="flex flex-col flex-1">
                                                            @csrf
                                                            <div class="p-6 space-y-4">
                                                                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">{{ __('Berikan catatan alasan penolakan agar pengguna dapat memperbaiki dokumen.') }}</p>
                                                                <div>
                                                                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">{{ __('Alasan Penolakan') }} <span class="text-rose-500">*</span></label>
                                                                    <textarea name="rejection_reason" required rows="3" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg outline-none transition-all focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 placeholder-slate-400" placeholder="{{ __('Tulis alasan penolakan (misal: NIK tidak sesuai standar KTP)...') }}"></textarea>
                                                                </div>
                                                            </div>

                                                            <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                                                                <button type="button" @click="rejectOpen = false" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">{{ __('Batal') }}</button>
                                                                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-rose-600 rounded-lg hover:bg-rose-700 transition-colors shadow-sm focus:ring-4 focus:ring-rose-500/30">{{ __('Kirim Penolakan') }}</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-xs font-bold text-slate-400 italic">{{ __('Selesai') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- Pagination Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                    {{ __('Showing') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($requests->firstItem() ?? 0) }}</span>
                    -
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($requests->lastItem() ?? 0) }}</span>
                    {{ __('of') }}
                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($requests->total()) }}</span>
                    {{ __('requests') }}
                </div>
                <div class="pagination-wrapper">
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
