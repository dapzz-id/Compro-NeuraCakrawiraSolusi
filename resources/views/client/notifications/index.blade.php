<x-app-layout>
    <x-slot name="header">
        {{ __('Riwayat Notifikasi') }}
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-8 pb-20">
        <!-- Top Action Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-600/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Riwayat Notifikasi') }}</h3>
                        <p class="text-slate-400 text-xs font-bold mt-0.5">{{ __('Pantau seluruh pemberitahuan sistem, verifikasi legalitas, tiket, dan transaksi akun Anda.') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('client.notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-xs font-black shadow-sm transition-all active:scale-95">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ __('Tandai Semua Dibaca') }}</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="premium-card rounded-3xl p-5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('client.notifications.index', ['filter' => 'all', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ ($filter ?? 'all') === 'all' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Semua') }}
                </a>
                <a href="{{ route('client.notifications.index', ['filter' => 'system', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ ($filter ?? '') === 'system' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Sistem & Informasi') }}
                </a>
                <a href="{{ route('client.notifications.index', ['filter' => 'success', 'q' => $q]) }}" class="px-4 py-2 rounded-xl text-xs font-black tracking-wide transition-all {{ ($filter ?? '') === 'success' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/25' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200' }}">
                    {{ __('Sukses & Disetujui') }}
                </a>
            </div>

            <x-table-search 
                :action="route('client.notifications.index')" 
                :placeholder="__('Cari notifikasi...')" 
            />
        </div>

        <!-- Notifications List -->
        <div class="space-y-4">
            @forelse($notifications as $notif)
                <div class="premium-card p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none transition-all duration-200 hover:border-blue-300 dark:hover:border-blue-700 flex flex-col sm:flex-row sm:items-start justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <!-- Icon Badge based on Type -->
                        <div class="shrink-0 w-12 h-12 rounded-2xl flex items-center justify-center {{ $notif->type === 'success' ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : ($notif->type === 'warning' ? 'bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800' : 'bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800') }}">
                            @if($notif->type === 'success')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @elseif($notif->type === 'warning')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="space-y-1.5 flex-1">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <h4 class="text-base font-black text-slate-900 dark:text-white">{{ $notif->title }}</h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
                                    {{ $notif->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed max-w-2xl">{{ $notif->message }}</p>
                            <span class="text-[10px] text-slate-400 font-bold block pt-1">
                                {{ $notif->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="shrink-0 flex items-center sm:self-center gap-3">
                        <a href="{{ route('client.notifications.read-and-redirect', $notif->id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black shadow-md shadow-blue-600/20 transition-all active:scale-95">
                            @if(str_contains(mb_strtolower($notif->title), 'legalitas') || str_contains(mb_strtolower($notif->title), 'verifikasi'))
                                <span>{{ __('Buka Verifikasi Legalitas') }}</span>
                            @elseif(str_contains(mb_strtolower($notif->title), 'tiket') || str_contains(mb_strtolower($notif->title), 'ticket'))
                                <span>{{ __('Buka Tiket') }}</span>
                            @elseif(str_contains(mb_strtolower($notif->title), 'pembayaran') || str_contains(mb_strtolower($notif->title), 'transaksi'))
                                <span>{{ __('Lihat Transaksi') }}</span>
                            @else
                                <span>{{ __('Buka Fitur Terkait') }}</span>
                            @endif
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="premium-card rounded-3xl p-14 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none text-center">
                    <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-3xl flex items-center justify-center mx-auto text-slate-300 dark:text-slate-600 shadow-sm mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </div>
                    <h4 class="text-base font-black text-slate-900 dark:text-white">{{ __('Belum ada notifikasi dalam riwayat Anda.') }}</h4>
                    <p class="text-xs text-slate-400 font-bold mt-1">{{ __('Semua pemberitahuan baru akan tampil di halaman ini.') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination Footer -->
        <div class="premium-card rounded-3xl px-6 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                {{ __('Showing') }}
                <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->firstItem() ?? 0) }}</span>
                -
                <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->lastItem() ?? 0) }}</span>
                {{ __('of') }}
                <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->total()) }}</span>
                {{ __('notifications') }}
            </div>
            <div class="pagination-wrapper">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
