<x-app-layout>
    <div class="py-6" x-data="{
        copyLink(url) {
            navigator.clipboard.writeText(url).then(() => {
                if (typeof window.showToast === 'function') {
                    window.showToast(@json(__('Tautan pembayaran berhasil disalin!')), 'success');
                }
            });
        }
    }">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if ($errors->any())
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl">
                    <ul class="list-disc list-inside text-red-600 dark:text-red-400 text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Back & Actions -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-4 sm:px-0">
                <a href="{{ route('admin.custom-transactions.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="text-sm font-bold">{{ __('Kembali ke Daftar Custom Transaksi') }}</span>
                </a>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="$dispatch('open-modal', 'edit-custom-tx')" class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition-colors cursor-pointer">
                        {{ __('Edit') }}
                    </button>
                    <form action="{{ route('admin.custom-transactions.toggle', $customTransaction) }}" method="POST" class="no-confirm inline">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold border transition-colors cursor-pointer {{ $customTransaction->is_active ? 'bg-amber-50 dark:bg-amber-900/30 border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300' : 'bg-emerald-50 dark:bg-emerald-900/30 border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300' }}">
                            {{ $customTransaction->is_active ? __('Nonaktifkan') : __('Aktifkan') }}
                        </button>
                    </form>
                    <form action="{{ route('admin.custom-transactions.destroy', $customTransaction) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-bold hover:bg-rose-100 cursor-pointer">
                            {{ __('Delete') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Shareable Payment Link Banner -->
            <div class="premium-card p-6 md:p-8 rounded-3xl bg-slate-900 text-white shadow-xl">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-blue-400">{{ __('Tautan Pembayaran Siap Dibagikan') }}</span>
                        <h3 class="text-2xl font-black mt-1">{{ $customTransaction->title }}</h3>
                        <p class="text-xs font-mono text-slate-300 mt-2 break-all bg-white/10 px-3.5 py-2 rounded-xl border border-white/10">{{ $customTransaction->publicUrl() }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <button type="button" @click="copyLink('{{ $customTransaction->publicUrl() }}')" class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-wider transition-all cursor-pointer">
                            {{ __('Salin Link') }}
                        </button>
                        <a href="{{ $customTransaction->publicUrl() }}" target="_blank" rel="noopener noreferrer" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-black uppercase tracking-wider border border-white/20 transition-all">
                            {{ __('Buka Halaman Bayar') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Detail Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left: Breakdown -->
                <div class="lg:col-span-2 premium-card p-6 md:p-8 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-6">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Rincian Pembayaran') }}</span>
                        <h4 class="text-lg font-black text-slate-900 dark:text-white mt-1">{{ $customTransaction->categoryLabel() }}</h4>
                        @if($customTransaction->description)
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-3 whitespace-pre-line leading-relaxed">{{ $customTransaction->description }}</p>
                        @endif
                    </div>

                    @if(!empty($customTransaction->line_items))
                        <div class="space-y-3">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Daftar Item') }}</span>
                            @foreach($customTransaction->line_items as $item)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50">
                                    <div>
                                        <div class="font-bold text-slate-900 dark:text-white text-sm">{{ $item['name'] }}</div>
                                        <div class="text-xs text-slate-400">{{ $item['qty'] }}x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                    </div>
                                    <div class="font-black text-slate-900 dark:text-white text-sm">
                                        Rp {{ number_format($item['qty'] * $item['price'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="pt-4 border-t border-slate-100 dark:border-slate-700 space-y-2 text-sm">
                        <div class="flex justify-between text-slate-500">
                            <span>{{ __('Subtotal') }}</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($customTransaction->amount, 0, ',', '.') }}</span>
                        </div>
                        @if($customTransaction->include_ppn)
                            <div class="flex justify-between text-slate-500">
                                <span>{{ __('PPN (11%)') }}</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($customTransaction->ppnAmount(), 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between items-center pt-2 text-lg font-black text-slate-900 dark:text-white">
                            <span>{{ __('Total Tagihan') }}</span>
                            <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($customTransaction->totalAmount(), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Settings -->
                <div class="premium-card p-6 md:p-8 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-4 text-sm">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Konfigurasi Akses & Aturan') }}</span>
                    <div class="space-y-3 pt-2">
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Kode') }}</span>
                            <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $customTransaction->code }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Akses') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $customTransaction->requires_login ? __('Wajib Login') : __('Publik (Tanpa Login)') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Target Klien') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white text-right">{{ $customTransaction->assignedUser?->name ?? __('Umum') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Kuota') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $customTransaction->uses_count }} / {{ $customTransaction->max_uses ?? '∞' }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Saldo Kredit') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $customTransaction->allow_credit_balance ? __('Diizinkan') : __('Tidak') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Kedaluwarsa') }}</span>
                            <span class="font-bold text-slate-900 dark:text-white">{{ $customTransaction->expires_at ? $customTransaction->expires_at->format('d M Y, H:i') : __('Tidak Ada') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-slate-500">{{ __('Status') }}</span>
                            <span class="font-black uppercase text-xs {{ $customTransaction->isPayable() ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $customTransaction->isPayable() ? __('Siap Dibayar') : __('Tidak Tersedia') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment History -->
            <div class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                    <h4 class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-200">{{ __('Riwayat Pembayaran dari Tautan Ini') }}</h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[750px]">
                        <thead>
                            <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-3.5">{{ __('Order ID') }}</th>
                                <th class="px-6 py-3.5">{{ __('Pembayar') }}</th>
                                <th class="px-6 py-3.5">{{ __('Catatan') }}</th>
                                <th class="px-6 py-3.5">{{ __('Total') }}</th>
                                <th class="px-6 py-3.5">{{ __('Status') }}</th>
                                <th class="px-6 py-3.5 text-right">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
                            @forelse($transactions as $tx)
                                <tr>
                                    <td class="px-6 py-4 font-mono text-xs font-bold text-slate-800 dark:text-slate-200">{{ $tx->order_id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $tx->payerName() }}</div>
                                        <div class="text-xs text-slate-400">{{ $tx->payerEmail() }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-500 max-w-xs truncate">{{ $tx->customer_notes ?? '-' }}</td>
                                    <td class="px-6 py-4 font-black text-slate-900 dark:text-white">Rp {{ number_format($tx->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $tx->status === 'paid' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' }}">
                                            {{ __($tx->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.transactions.show', $tx) }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('Detail') }}</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400 italic">{{ __('Belum ada transaksi pembayaran pada tautan ini.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($transactions->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Edit Modal -->
        <x-premium-modal name="edit-custom-tx" :title="__('Edit Custom Transaksi')" maxWidth="3xl" :raw="true">
            <form action="{{ route('admin.custom-transactions.update', $customTransaction) }}" method="POST" class="flex flex-col flex-1"
                  x-data="{
                      pricingMode: @js(!empty($customTransaction->line_items) ? 'items' : 'direct'),
                      directAmount: @js((float) $customTransaction->amount),
                      items: @js(!empty($customTransaction->line_items) ? $customTransaction->line_items : [['name' => '', 'qty' => 1, 'price' => 0]]),
                      includePpn: @js((bool) $customTransaction->include_ppn),
                      requiresLogin: @js($customTransaction->requires_login ? '1' : '0'),
                      unlimitedUses: @js($customTransaction->max_uses === null),
                      expDate: @js($customTransaction->expires_at?->format('Y-m-d') ?? ''),
                      expTime: @js($customTransaction->expires_at?->format('H:i') ?? '23:59'),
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
                @method('PATCH')
                <input type="hidden" name="pricing_mode" :value="pricingMode">

                <div class="p-6 space-y-5 overflow-y-auto max-h-[75vh]">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Untuk Pembayaran Apa / Judul') }} <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" required value="{{ $customTransaction->title }}" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Kategori') }}</label>
                            <select name="category" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                                <option value="service" @selected($customTransaction->category === 'service')>{{ __('Jasa / Layanan') }}</option>
                                <option value="consultation" @selected($customTransaction->category === 'consultation')>{{ __('Konsultasi') }}</option>
                                <option value="development" @selected($customTransaction->category === 'development')>{{ __('Pengembangan Sistem') }}</option>
                                <option value="maintenance" @selected($customTransaction->category === 'maintenance')>{{ __('Maintenance & Support') }}</option>
                                <option value="other" @selected($customTransaction->category === 'other')>{{ __('Lainnya') }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Deskripsi') }}</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">{{ $customTransaction->description }}</textarea>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-wider text-slate-700 dark:text-slate-200">{{ __('Penentuan Harga') }}</span>
                            <div class="inline-flex p-1 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                <button type="button" @click="pricingMode = 'direct'" :class="pricingMode === 'direct' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer">{{ __('Harga Langsung') }}</button>
                                <button type="button" @click="pricingMode = 'items'" :class="pricingMode === 'items' ? 'bg-blue-600 text-white' : 'text-slate-600 dark:text-slate-300'" class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer">{{ __('Rincian Item') }}</button>
                            </div>
                        </div>

                        <div x-show="pricingMode === 'direct'">
                            <input type="number" name="amount" x-model="directAmount" min="1000" step="100" :required="pricingMode === 'direct'" :disabled="pricingMode !== 'direct'" class="w-full px-4 py-2.5 text-sm font-bold bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 rounded-xl">
                        </div>

                        <div x-show="pricingMode === 'items'" class="space-y-3" style="display: none;">
                            <template x-for="(item, index) in items" :key="index">
                                <div class="grid grid-cols-12 gap-2 items-center">
                                    <div class="col-span-6">
                                        <input type="text" :name="`line_items[${index}][name]`" x-model="item.name" :required="pricingMode === 'items'" :disabled="pricingMode !== 'items'" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" :name="`line_items[${index}][qty]`" x-model="item.qty" min="1" :disabled="pricingMode !== 'items'" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-3">
                                        <input type="number" :name="`line_items[${index}][price]`" x-model="item.price" min="0" step="100" :disabled="pricingMode !== 'items'" class="w-full px-3 py-2 text-xs bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    </div>
                                    <div class="col-span-1 text-right">
                                        <button type="button" @click="removeItem(index)" class="p-2 text-rose-500 cursor-pointer">&times;</button>
                                    </div>
                                </div>
                            </template>
                            <button type="button" @click="addItem()" class="text-xs font-bold text-blue-600 hover:underline cursor-pointer">+ {{ __('Tambah Baris Item') }}</button>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-slate-200 dark:border-slate-700">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="include_ppn" value="1" x-model="includePpn" class="rounded border-slate-300 text-blue-600">
                                <span>{{ __('Tambahkan PPN 11%') }}</span>
                            </label>
                            <div class="text-sm font-black text-blue-600 dark:text-blue-400">
                                {{ __('Total Tagihan') }}: <span x-text="formatIdr(total())"></span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="p-3.5 rounded-2xl border cursor-pointer flex items-start gap-3" :class="requiresLogin === '0' ? 'border-emerald-500 bg-emerald-50/50 dark:bg-emerald-900/20' : 'border-slate-200 dark:border-slate-700'">
                            <input type="radio" name="requires_login" value="0" x-model="requiresLogin" class="mt-1">
                            <span class="text-xs font-bold text-slate-900 dark:text-white">{{ __('Publik (Tanpa Login)') }}</span>
                        </label>
                        <label class="p-3.5 rounded-2xl border cursor-pointer flex items-start gap-3" :class="requiresLogin === '1' ? 'border-indigo-500 bg-indigo-50/50 dark:bg-indigo-900/20' : 'border-slate-200 dark:border-slate-700'">
                            <input type="radio" name="requires_login" value="1" x-model="requiresLogin" class="mt-1">
                            <span class="text-xs font-bold text-slate-900 dark:text-white">{{ __('Wajib Login Akun') }}</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Khusus Klien Tertentu') }}</label>
                            <select name="assigned_user_id" @change="if ($event.target.value) requiresLogin = '1'" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                                <option value="">{{ __('Semua Pengguna / Umum') }}</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" @selected($customTransaction->assigned_user_id === $client->id)>{{ $client->name }} ({{ $client->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Kode Link') }}</label>
                            <input type="text" name="code" value="{{ $customTransaction->code }}" class="w-full px-4 py-2.5 text-sm font-mono bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300">{{ __('Batas Penggunaan') }}</label>
                                <label class="inline-flex items-center gap-1.5 text-xs font-semibold cursor-pointer">
                                    <input type="checkbox" name="unlimited_uses" value="1" x-model="unlimitedUses" class="rounded border-slate-300 text-blue-600">
                                    <span>{{ __('Tanpa Batas') }}</span>
                                </label>
                            </div>
                            <input type="number" name="max_uses" value="{{ $customTransaction->max_uses ?? 1 }}" min="1" :disabled="unlimitedUses" class="w-full px-4 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl disabled:opacity-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">{{ __('Kedaluwarsa') }}</label>
                            <input type="hidden" name="expires_at" :value="expDate ? (expDate + 'T' + (expTime || '23:59')) : ''">
                            <div class="grid grid-cols-5 gap-2">
                                <input type="date" x-model="expDate" class="col-span-3 px-3.5 py-2.5 text-sm bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl">
                                <input type="text" x-model="expTime" :disabled="!expDate" :required="!!expDate" :pattern="expDate ? '^([01][0-9]|2[0-3]):[0-5][0-9]$' : '.*'" maxlength="5" inputmode="numeric" placeholder="23:59" title="{{ __('Format 24 jam (00:00 - 23:59)') }}" class="col-span-2 px-3.5 py-2.5 text-sm font-mono text-center bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl disabled:opacity-50">
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">{{ __('Format 24 jam (00:00 - 23:59). Jika diubah, minimal lebih dari 3 jam dari sekarang.') }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-6">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="allow_credit_balance" value="1" @checked($customTransaction->allow_credit_balance) class="rounded border-slate-300 text-blue-600">
                            <span>{{ __('Izinkan Saldo Kredit') }}</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="collect_customer_notes" value="1" @checked($customTransaction->collect_customer_notes) class="rounded border-slate-300 text-blue-600">
                            <span>{{ __('Kolom Catatan Pembayar') }}</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked($customTransaction->is_active) class="rounded border-slate-300 text-blue-600">
                            <span>{{ __('Aktif') }}</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="$dispatch('close-modal', 'edit-custom-tx')" class="px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl cursor-pointer">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-700 cursor-pointer">
                        {{ __('Simpan Perubahan') }}
                    </button>
                </div>
            </form>
        </x-premium-modal>
    </div>
</x-app-layout>
