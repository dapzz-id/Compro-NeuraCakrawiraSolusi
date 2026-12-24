<x-app-layout>
    <div class="py-6" x-data="{
        txToDelete: '',
        copyLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(__('Tautan pembayaran berhasil disalin!')), 'success');
                }
            });
        }
    }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if ($errors->any())
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl">
                    <ul class="list-disc list-inside text-red-600 dark:text-red-400 text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Custom Transaksi') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Buat tautan pembayaran khusus untuk jasa, konsultasi, atau tagihan kustom.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.transactions.index') }}" class="px-5 py-3.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl text-xs font-black uppercase tracking-widest text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                        {{ __('Semua Transaksi') }}
                    </a>
                    <button type="button" @click="$dispatch('open-modal', 'create-custom-tx')" class="flex items-center gap-2 px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        {{ __('Buat Custom Transaksi') }}
                    </button>
                </div>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 px-4 sm:px-0">
                <div class="premium-card p-5 md:p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Total Tautan') }}</span>
                    <div class="mt-2 text-2xl md:text-3xl font-black text-slate-900 dark:text-white">{{ locale_num($totalLinks) }}</div>
                </div>
                <div class="premium-card p-5 md:p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <span class="text-[10px] font-black uppercase tracking-widest text-emerald-500">{{ __('Tautan Aktif') }}</span>
                    <div class="mt-2 text-2xl md:text-3xl font-black text-slate-900 dark:text-white">{{ locale_num($activeLinks) }}</div>
                </div>
                <div class="premium-card p-5 md:p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <span class="text-[10px] font-black uppercase tracking-widest text-blue-500">{{ __('Pembayaran Lunas') }}</span>
                    <div class="mt-2 text-2xl md:text-3xl font-black text-slate-900 dark:text-white">{{ locale_num($paidCustomCount) }}</div>
                </div>
                <div class="premium-card p-5 md:p-6 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-500">{{ __('Pendapatan Custom') }}</span>
                    <div class="mt-2 text-xl md:text-2xl font-black text-slate-900 dark:text-white">Rp {{ number_format($paidCustomRevenue, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header & Filters -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.custom-transactions.index', array_filter(['q' => $q, 'status' => $status])) }}"
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ empty($access) ? 'bg-slate-900 text-white dark:bg-blue-600' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                            {{ __('Semua Akses') }}
                        </a>
                        <a href="{{ route('admin.custom-transactions.index', array_filter(['q' => $q, 'access' => 'public', 'status' => $status])) }}"
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ $access === 'public' ? 'bg-emerald-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                            {{ __('Publik') }}
                        </a>
                        <a href="{{ route('admin.custom-transactions.index', array_filter(['q' => $q, 'access' => 'login', 'status' => $status])) }}"
                           class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ $access === 'login' ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                            {{ __('Wajib Login') }}
                        </a>

                        <div class="h-5 w-px bg-slate-200 dark:bg-slate-700 mx-1 hidden sm:block"></div>

                        <form method="GET" action="{{ route('admin.custom-transactions.index') }}" class="inline-flex">
                            @if($q)<input type="hidden" name="q" value="{{ $q }}">@endif
                            @if($access)<input type="hidden" name="access" value="{{ $access }}">@endif
                            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 focus:outline-none">
                                <option value="">{{ __('Semua Status') }}</option>
                                <option value="active" @selected($status === 'active')>{{ __('Aktif') }}</option>
                                <option value="inactive" @selected($status === 'inactive')>{{ __('Nonaktif') }}</option>
                            </select>
                        </form>
                    </div>

                    <x-table-search
                        :action="route('admin.custom-transactions.index')"
                        :placeholder="__('Cari judul atau kode...')"
                        :autocomplete-url="route('admin.custom-transactions.index')"
                    />
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[920px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('Keperluan / Judul') }}</th>
                                <th class="px-6 py-4">{{ __('Kode & Link') }}</th>
                                <th class="px-6 py-4">{{ __('Nominal') }}</th>
                                <th class="px-6 py-4">{{ __('Akses') }}</th>
                                <th class="px-6 py-4">{{ __('Kuota') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($customTransactions as $ct)
                                <tr class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $ct->title }}</div>
                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                                {{ $ct->categoryLabel() }}
                                            </span>
                                            @if($ct->assignedUser)
                                                <span class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400">
                                                    • {{ $ct->assignedUser->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs font-black text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 px-2.5 py-1 rounded-lg">
                                                {{ $ct->code }}
                                            </span>
                                            <button type="button" @click="copyLink('{{ $ct->publicUrl() }}')" title="{{ __('Salin Tautan') }}" class="p-1.5 rounded-lg bg-slate-100 dark:bg-slate-700 text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-black text-slate-900 dark:text-white text-sm">
                                            Rp {{ number_format($ct->totalAmount(), 0, ',', '.') }}
                                        </div>
                                        <div class="text-[10px] font-semibold text-slate-400 mt-0.5">
                                            {{ $ct->include_ppn ? __('Termasuk PPN 11%') : __('Tanpa PPN') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($ct->requires_login)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:border-indigo-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                                {{ __('Wajib Login') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                {{ __('Publik') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                            {{ $ct->uses_count }} / {{ $ct->max_uses ?? '∞' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        @if(!$ct->is_active)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600">
                                                {{ __('Nonaktif') }}
                                            </span>
                                        @elseif($ct->isExpired())
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest bg-rose-50 text-rose-700 border border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800">
                                                {{ __('Kedaluwarsa') }}
                                            </span>
                                        @elseif($ct->isQuotaReached())
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800">
                                                {{ __('Kuota Penuh') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                                                {{ __('Aktif') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.custom-transactions.show', $ct) }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-bold hover:bg-blue-100 transition-colors">
                                                {{ __('Detail') }}
                                            </a>
                                            <form action="{{ route('admin.custom-transactions.toggle', $ct) }}" method="POST" class="no-confirm inline">
                                                @csrf
                                                <button type="submit" class="px-3 py-2 rounded-lg text-xs font-bold border transition-colors cursor-pointer {{ $ct->is_active ? 'bg-amber-50 dark:bg-amber-900/30 border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300 hover:bg-amber-100' : 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100' }}">
                                                    {{ $ct->is_active ? __('Nonaktifkan') : __('Aktifkan') }}
                                                </button>
                                            </form>
                                            <button type="button" @click="txToDelete = '{{ $ct->id }}'; $dispatch('open-modal', 'delete-custom-tx')" class="px-3 py-2 rounded-lg bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-bold hover:bg-rose-100 transition-colors cursor-pointer">
                                                {{ __('Delete') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ __('Belum ada custom transaksi') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ __('Buat tautan pembayaran kustom pertama Anda untuk mulai menerima pembayaran jasa atau tagihan.') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ __('Showing') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($customTransactions->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($customTransactions->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($customTransactions->total()) }}</span>
                        {{ __('custom transactions') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $customTransactions->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Custom Transaction Modal -->
        <x-premium-modal name="create-custom-tx" :title="__('Buat Custom Transaksi')" maxWidth="3xl" :raw="true">
            <form action="{{ route('admin.custom-transactions.store') }}" method="POST" class="flex flex-col flex-1"
                  x-data="{
                      pricingMode: 'direct',
                      directAmount: 100000,
                      items: [{ name: '', qty: 1, price: 0 }],
                      includePpn: false,
                      requiresLogin: '0',
                      unlimitedUses: false,
                      expDate: '',
                      expTime: '23:59',
                      addItem() { this.items.push({ name: '', qty: 1, price: 0 }); },
                      removeItem(idx) { if (this.items.length > 1) this.items.splice(idx, 1); },
                      subtotal() {
                          if (this.pricingMode === 'items') {
                              return this.items.reduce((sum, it) => sum + (Math.max(1, Number(it.qty || 1)) * Math.max(0, Number(it.price || 0))), 0);
                          }
                          return Math.max(0, Number(this.directAmount || 0));
                      },
                      ppn() { return this.includePpn ? Math.round(this.subtotal() * 0.11) : 0; },
                      total() { return this.subtotal() + this.ppn(); },
                      formatIdr(val) { return 'Rp ' + Math.round(val).toLocaleString('id-ID'); }
                  }">
                @csrf
                <input type="hidden" name="pricing_mode" :value="pricingMode">

                <div class="p-6 space-y-6 overflow-y-auto max-h-[75vh]">
                    <!-- Purpose & Category -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Untuk Pembayaran Apa / Judul') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" required value="{{ old('title') }}" placeholder="{{ __('Contoh: Jasa Pembuatan Website Company Profile') }}" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Kategori') }} <span class="text-rose-500">*</span></label>
                            <select name="category" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 outline-none">
                                <option value="service">{{ __('Jasa / Layanan') }}</option>
                                <option value="consultation">{{ __('Konsultasi') }}</option>
                                <option value="development">{{ __('Pengembangan Sistem') }}</option>
                                <option value="maintenance">{{ __('Maintenance & Support') }}</option>
                                <option value="other">{{ __('Lainnya') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Deskripsi / Rincian Pekerjaan') }}</label>
                        <textarea name="description" rows="3" placeholder="{{ __('Jelaskan cakupan pekerjaan, termin pembayaran, atau keterangan untuk pembayar...') }}" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 outline-none">{{ old('description') }}</textarea>
                    </div>

                    <!-- Pricing Mode Switch -->
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-700 dark:text-slate-200">{{ __('Penentuan Harga') }}</span>
                            <div class="inline-flex p-1 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                <button type="button" @click="pricingMode = 'direct'" :class="pricingMode === 'direct' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">{{ __('Harga Langsung') }}</button>
                                <button type="button" @click="pricingMode = 'items'" :class="pricingMode === 'items' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">{{ __('Rincian Item') }}</button>
                            </div>
                        </div>

                        <div x-show="pricingMode === 'direct'">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Nominal Harga (Rp)') }} <span class="text-rose-500">*</span></label>
                            <input type="number" name="amount" x-model="directAmount" min="1000" step="100" :required="pricingMode === 'direct'" :disabled="pricingMode !== 'direct'" class="w-full px-4 py-2.5 text-sm font-bold bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 outline-none">
                        </div>

                        <div x-show="pricingMode === 'items'" class="space-y-3" style="display: none;">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-6">
                                        <input type="text" :name="`line_items[${index}][name]`" x-model="item.name" :required="pricingMode === 'items'" :disabled="pricingMode !== 'items'" placeholder="{{ __('Nama jasa / item') }}" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" :name="`line_items[${index}][qty]`" x-model="item.qty" min="1" :disabled="pricingMode !== 'items'" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-3">
                                        <input type="number" :name="`line_items[${index}][price]`" x-model="item.price" min="0" step="100" :disabled="pricingMode !== 'items'" placeholder="{{ __('Harga satuan') }}" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-1 text-right">
                                        <button type="button" @click="removeItem(index)" class="p-2 text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-lg cursor-pointer">&times;</button>
                                    </div>
                                </div>
                            </template>
                            <button type="button" @click="addItem()" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline cursor-pointer">+ {{ __('Tambah Baris Item') }}</button>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-3 border-t border-slate-200 dark:border-slate-700">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="include_ppn" value="1" x-model="includePpn" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span>{{ __('Tambahkan PPN 11%') }}</span>
                            </label>
                            <div class="text-right">
                                <div class="text-[11px] text-slate-500" x-show="includePpn">
                                    {{ __('Subtotal') }}: <span class="font-bold" x-text="formatIdr(subtotal())"></span> • PPN 11%: <span class="font-bold" x-text="formatIdr(ppn())"></span>
                                </div>
                                <div class="text-sm font-black text-blue-600 dark:text-blue-400">
                                    {{ __('Total Tagihan') }}: <span x-text="formatIdr(total())"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Access Control -->
                    <div class="space-y-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('Kontrol Akses Pembayar') }}</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3" :class="requiresLogin === '0' ? 'border-emerald-500 bg-emerald-50/50 dark:bg-emerald-900/20' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="requires_login" value="0" x-model="requiresLogin" class="mt-1 text-emerald-600">
                                <div>
                                    <div class="text-xs font-black text-slate-900 dark:text-white">{{ __('Publik (Tanpa Login)') }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ __('Siapa saja yang memiliki tautan dapat langsung membayar dengan mengisi nama & email.') }}</div>
                                </div>
                            </label>
                            <label class="p-4 rounded-2xl border cursor-pointer transition-all flex items-start gap-3" :class="requiresLogin === '1' ? 'border-indigo-500 bg-indigo-50/50 dark:bg-indigo-900/20' : 'border-slate-200 dark:border-slate-700'">
                                <input type="radio" name="requires_login" value="1" x-model="requiresLogin" class="mt-1 text-indigo-600">
                                <div>
                                    <div class="text-xs font-black text-slate-900 dark:text-white">{{ __('Wajib Login Akun') }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ __('Pembayar wajib masuk ke akun Neura terlebih dahulu sebelum mengakses tagihan.') }}</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Target Client & Options -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Khusus Klien Tertentu (Opsional)') }}</label>
                            <select name="assigned_user_id" @change="if ($event.target.value) requiresLogin = '1'" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 outline-none">
                                <option value="">{{ __('Semua Pengguna / Umum') }}</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">{{ __('Jika dipilih, hanya klien ini yang dapat membayar & tagihan muncul di dashboard klien.') }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Kode Link Kustom (Opsional)') }}</label>
                            <input type="text" name="code" placeholder="{{ __('Otomatis jika dikosongkan (misal: JASA-WEB-01)') }}" class="w-full px-4 py-2.5 text-sm font-mono bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl focus:border-blue-500 outline-none">
                        </div>
                    </div>

                    <!-- Quota, Expiry & Toggles -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('Batas Penggunaan') }}</label>
                                <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer">
                                    <input type="checkbox" name="unlimited_uses" value="1" x-model="unlimitedUses" class="rounded border-slate-300 text-blue-600">
                                    <span>{{ __('Tanpa Batas') }}</span>
                                </label>
                            </div>
                            <input type="number" name="max_uses" value="1" min="1" :disabled="unlimitedUses" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl disabled:opacity-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Batas Waktu / Kedaluwarsa (Opsional)') }}</label>
                            <input type="hidden" name="expires_at" :value="expDate ? (expDate + 'T' + (expTime || '23:59')) : ''">
                            <div class="grid grid-cols-5 gap-2">
                                <input type="date" x-model="expDate" min="{{ now()->format('Y-m-d') }}" class="col-span-3 px-3.5 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                                <input type="text" x-model="expTime" :disabled="!expDate" :required="!!expDate" :pattern="expDate ? '^([01][0-9]|2[0-3]):[0-5][0-9]$' : '.*'" maxlength="5" inputmode="numeric" placeholder="23:59" title="{{ __('Format 24 jam (00:00 - 23:59)') }}" class="col-span-2 px-3.5 py-2.5 text-sm font-mono text-center bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl disabled:opacity-50">
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">{{ __('Format 24 jam (00:00 - 23:59). Bisa hari ini, minimal lebih dari 3 jam dari sekarang.') }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-6 pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="allow_credit_balance" value="1" checked class="rounded border-slate-300 text-blue-600">
                            <span>{{ __('Izinkan Bayar Pakai Saldo Kredit') }}</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="collect_customer_notes" value="1" checked class="rounded border-slate-300 text-blue-600">
                            <span>{{ __('Sertakan Kolom Catatan Pembayar') }}</span>
                        </label>
                        <input type="hidden" name="is_active" value="1">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'create-custom-tx')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors shadow-sm cursor-pointer">
                        {{ __('Simpan & Buat Link') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>

        <!-- Delete Confirmation Modal -->
        <x-premium-modal name="delete-custom-tx" :title="__('Confirm Delete')" maxWidth="md" :raw="true">
            <form :action="'{{ url('admin/custom-transactions') }}/' + txToDelete" method="POST" class="flex flex-col flex-1">
                @csrf
                @method('DELETE')
                <div class="p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ __('Hapus tautan custom transaksi ini? Riwayat transaksi yang sudah tercatat akan tetap aman.') }}</p>
                </div>
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'delete-custom-tx')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-rose-600 rounded-xl hover:bg-rose-700 cursor-pointer">
                        {{ __('Delete') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>
    </div>
</x-app-layout>
