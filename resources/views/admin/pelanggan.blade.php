<x-layouts.admin title="Pelanggan — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Daftar Pelanggan</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Riwayat pelanggan terdaftar beserta total pesanan dan kontak WhatsApp.</p>
        </div>

        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-2">
            <div class="relative flex items-center">
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-title-md text-light-on-surface-variant">search</span>
                <input type="search"
                       name="cari"
                       value="{{ $search }}"
                       placeholder="Cari nama, email, atau WA..."
                       class="w-64 rounded border border-light-outline-variant bg-light-surface-container-lowest pl-9 pr-3 py-2 text-body-md">
            </div>
            <button type="submit" class="rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                Cari
            </button>
        </form>
    </div>

    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                        <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Nama Pelanggan</span></th>
                        <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Kontak &amp; Alamat</span></th>
                        <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Total Pesanan</span></th>
                        <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Total Nilai Transaksi</span></th>
                        <th class="px-6 py-3.5 text-right"><span class="font-label text-label-md text-light-on-surface-variant">Hubungi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-6 py-4">
                                <p class="font-title text-title-md text-light-on-surface">{{ $customer->name }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $customer->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $customer->phone ?? '-' }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $customer->address ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 font-label text-label-lg text-light-on-surface tabular-nums">
                                {{ $customer->orders_count }} pesanan
                            </td>
                            <td class="px-6 py-4 font-label text-label-lg text-light-primary tabular-nums">
                                {{ \App\Models\Order::formatRupiah((int) ($customer->orders_sum_total_price ?? 0)) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($customer->phone)
                                    <a href="https://wa.me/{{ \App\Models\Order::normalizeWhatsAppNumber($customer->phone) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                        <span class="material-symbols-outlined text-body-md">chat</span>
                                        <span>Chat WA</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
