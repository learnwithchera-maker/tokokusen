<x-layouts.admin title="Dashboard Admin — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Dashboard</h1>
        <a href="{{ route('admin.finance.index') }}"
           class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container transition-colors">
            <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">account_balance_wallet</span>
            <span>Lihat Laporan Keuangan</span>
        </a>
    </div>

    <!-- 4-Column KPI Summary Strip -->
    <section aria-label="Ringkasan Pesanan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md mb-gutter-lg">
        <x-kpi-card title="Perlu Konfirmasi" :value="$perluKonfirmasi" icon="pending_actions" iconColor="text-warning" />
        <x-kpi-card title="Verifikasi DP" :value="$verifikasiDp" icon="payments" iconColor="text-light-primary" />
        <x-kpi-card title="Dalam Pengerjaan" :value="$dalamPengerjaan" icon="handyman" iconColor="text-light-secondary" />
        <x-kpi-card title="Selesai" :value="$selesai" icon="task_alt" iconColor="text-success" />
    </section>

    <!-- 2-Column Main Split: Pesanan Terbaru (2/3) & Stok Menipis (1/3) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
        <!-- Pesanan Terbaru -->
        <section class="lg:col-span-2 rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
            <header class="mb-4 flex items-center justify-between">
                <h2 class="font-headline text-title-lg text-light-on-surface">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-light-primary hover:text-light-primary-container font-label text-label-lg">
                    Lihat Semua
                </a>
            </header>

            @if($recentOrders->isEmpty())
                <p class="py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada pesanan masuk.</p>
            @else
                <div class="divide-y divide-light-outline-variant">
                    @foreach($recentOrders as $order)
                        <a href="{{ route('admin.orders.index') }}" class="py-3.5 flex items-center justify-between gap-4 hover:bg-light-surface-container-low/60 transition-colors rounded px-1 -mx-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $order->order_code }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">&middot; {{ $order->customer_name }}</span>
                                @if($order->is_rush_order && ! in_array($order->status, [\App\Models\Order::STATUS_SELESAI, \App\Models\Order::STATUS_DITOLAK], true))
                                    <x-badge variant="warning">Kilat</x-badge>
                                @endif
                            </div>
                            <x-status-badge :order="$order" class="px-3 py-1 shrink-0" />
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Right Column: Stok Menipis & Ringkasan Keuangan -->
        <div class="space-y-gutter-lg">
            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                <header class="mb-4 flex items-center justify-between">
                    <h2 class="font-headline text-title-lg text-light-on-surface">Stok Menipis</h2>
                    <a href="{{ route('admin.catalog.index') }}" class="text-light-primary hover:text-light-primary-container font-label text-label-lg">
                        Kelola
                    </a>
                </header>

                @if($lowStockProducts->isEmpty())
                    <p class="py-4 font-body text-body-sm text-light-on-surface-variant">Semua stok desain template dalam kondisi aman.</p>
                @else
                    <div class="divide-y divide-light-outline-variant">
                        @foreach($lowStockProducts as $product)
                            <div class="py-3.5 flex items-center justify-between gap-4">
                                <span class="font-body text-body-md text-light-on-surface">{{ $product->name }}</span>
                                <x-badge :variant="$product->stock <= 0 ? 'error' : 'warning'" class="px-3 py-1 tabular-nums shrink-0">
                                    {{ $product->stock }} unit
                                </x-badge>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                <header class="mb-3 flex items-center justify-between">
                    <h2 class="font-headline text-title-lg text-light-on-surface">Keuangan Bulan Ini</h2>
                    <a href="{{ route('admin.finance.index') }}" class="text-light-primary hover:text-light-primary-container font-label text-label-lg">
                        Rincian
                    </a>
                </header>
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Pemasukan</span>
                        <span class="font-label text-label-lg text-success tabular-nums">{{ \App\Models\Order::formatRupiah($pemasukanBulanIni) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Pengeluaran</span>
                        <span class="font-label text-label-lg text-light-error tabular-nums">{{ \App\Models\Order::formatRupiah($pengeluaranBulanIni) }}</span>
                    </div>
                    <div class="pt-2 border-t border-light-outline-variant flex items-center justify-between">
                        <span class="font-label text-label-md text-light-on-surface">Selisih Bersih</span>
                        <span class="font-headline text-title-md text-light-primary tabular-nums">{{ \App\Models\Order::formatRupiah($pemasukanBulanIni - $pengeluaranBulanIni) }}</span>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts.admin>
