<x-layouts.admin title="Laporan Keuangan — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Laporan Keuangan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Rekap pemasukan DP &amp; pelunasan pesanan serta pengeluaran bahan kayu dan upah pekerja borongan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 no-print">
            <a href="{{ route('admin.finance.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                <span class="material-symbols-outlined text-title-md">download</span>
                <span>Ekspor CSV</span>
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-title-md">print</span>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- 4-Column Financial KPI Strip -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md mb-gutter-lg">
        <x-kpi-card title="Total Pemasukan" :value="\App\Models\Order::formatRupiah($totalPemasukan)" icon="trending_up" iconColor="text-success" />
        <x-kpi-card title="Total Pengeluaran" :value="\App\Models\Order::formatRupiah($totalPengeluaran)" icon="trending_down" iconColor="text-light-error" />
        <x-kpi-card title="Laba Bersih" :value="\App\Models\Order::formatRupiah($labaBersih)" icon="account_balance_wallet" iconColor="text-light-primary" />
        <x-kpi-card title="Sisa Piutang Pesanan" :value="\App\Models\Order::formatRupiah($piutangPesanan)" icon="receipt_long" iconColor="text-warning" />
    </section>

    <!-- Filter Bar -->
    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-4 shadow-sm mb-gutter-lg no-print">
        <form method="GET" action="{{ route('admin.finance.index') }}" class="flex flex-wrap items-end gap-3">
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Dari Tanggal</span>
                <input type="date" name="dari" value="{{ $from }}" class="rounded border border-light-outline-variant px-3 py-2 text-body-md">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Sampai Tanggal</span>
                <input type="date" name="sampai" value="{{ $to }}" class="rounded border border-light-outline-variant px-3 py-2 text-body-md">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label text-label-md text-light-on-surface-variant">Jenis Transaksi</span>
                <select name="jenis" class="rounded border border-light-outline-variant px-3 py-2 text-body-md">
                    <option value="semua" @selected($type === 'semua')>Semua Jenis</option>
                    <option value="pemasukan" @selected($type === 'pemasukan')>Pemasukan Saja</option>
                    <option value="pengeluaran" @selected($type === 'pengeluaran')>Pengeluaran Saja</option>
                </select>
            </label>
            <button type="submit" class="rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                Terapkan Filter
            </button>
            @if($from || $to || $type !== 'semua')
                <a href="{{ route('admin.finance.index') }}" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                    Reset
                </a>
            @endif
        </form>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
        <!-- Transactions Ledger (2/3) -->
        <section class="lg:col-span-2 rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
            <header class="px-5 py-4 border-b border-light-outline-variant bg-light-surface-container-low flex items-center justify-between">
                <h2 class="font-headline text-title-lg text-light-on-surface">Buku Kas Transaksi</h2>
                <span class="font-body text-body-sm text-light-on-surface-variant">{{ $transactions->count() }} catatan</span>
            </header>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low/60">
                            <th class="px-5 py-3"><span class="font-label text-label-md text-light-on-surface-variant">Tanggal</span></th>
                            <th class="px-5 py-3"><span class="font-label text-label-md text-light-on-surface-variant">Keterangan &amp; Kategori</span></th>
                            <th class="px-5 py-3"><span class="font-label text-label-md text-light-on-surface-variant">Nominal</span></th>
                            <th class="px-5 py-3 text-right no-print"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse($transactions as $trx)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    <p class="font-body text-body-sm text-light-on-surface tabular-nums">{{ $trx->transaction_date?->translatedFormat('d M Y') }}</p>
                                    <p class="font-mono text-label-sm text-light-outline">{{ $trx->transaction_code }}</p>
                                </td>
                                <td class="px-5 py-3.5 align-top">
                                    <p class="font-body text-body-md text-light-on-surface">{{ $trx->description }}</p>
                                    <div class="flex flex-wrap items-center gap-2 mt-1">
                                        <x-badge :variant="$trx->type === 'pemasukan' ? 'success' : 'error'">
                                            {{ $trx->category }}
                                        </x-badge>
                                        <span class="font-body text-label-sm text-light-on-surface-variant">{{ ucfirst($trx->payment_method) }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    <span class="font-label text-label-lg tabular-nums {{ $trx->type === 'pemasukan' ? 'text-success' : 'text-light-error' }}">
                                        {{ $trx->type === 'pemasukan' ? '+' : '-' }} {{ $trx->formatted_amount }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 align-top text-right no-print">
                                    <form method="POST" action="{{ route('admin.finance.destroy', $trx) }}" onsubmit="return confirm('Hapus catatan transaksi {{ $trx->transaction_code }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-light-outline-variant px-2.5 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center font-body text-body-md text-light-on-surface-variant">
                                    Belum ada transaksi keuangan pada rentang filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Manual Entry Form (1/3) -->
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm no-print">
            <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Catat Transaksi Bengkel</h2>
            <form method="POST" action="{{ route('admin.finance.store') }}" class="space-y-3.5">
                @csrf
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Jenis Transaksi</span>
                    <select name="type" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                        <option value="pengeluaran">Pengeluaran (Bahan / Upah Borongan)</option>
                        <option value="pemasukan">Pemasukan (Penjualan Langsung / Lainnya)</option>
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Kategori</span>
                    <input type="text"
                           name="category"
                           list="finance-categories"
                           required
                           placeholder="Misal: Upah Pekerja Borongan"
                           class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                    <datalist id="finance-categories">
                        <option value="Bahan Baku Kayu"></option>
                        <option value="Upah Pekerja Borongan"></option>
                        <option value="Cat & Finishing"></option>
                        <option value="Operasional Bengkel"></option>
                        <option value="Penjualan Tunai"></option>
                        <option value="Lainnya"></option>
                    </datalist>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Keterangan</span>
                    <input type="text" name="description" required placeholder="Contoh: Belanja 4 kubik kayu jati" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Nominal (Rp)</span>
                    <input type="number" name="amount" min="1000" required placeholder="500000" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                </label>

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Tanggal</span>
                        <input type="date" name="transaction_date" value="{{ now()->toDateString() }}" required class="w-full rounded border border-light-outline-variant px-3 py-2 text-body-md">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Metode</span>
                        <select name="payment_method" required class="w-full rounded border border-light-outline-variant px-3 py-2 text-body-md">
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </label>
                </div>

                <button type="submit" class="w-full rounded bg-success px-4 py-2.5 font-label text-label-lg text-on-success hover:opacity-90">
                    Simpan Catatan Keuangan
                </button>
            </form>
        </section>
    </div>
</x-layouts.admin>
