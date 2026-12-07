<x-layouts.app title="Panduan Pemesanan — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Panduan Pemesanan Kusen</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Informasi langkah pemesanan, cara mengukur kusen, jenis kayu, dan aturan pembayaran DP di PD. Nur Jaya.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
        <div class="lg:col-span-2 space-y-gutter-lg">
            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Alur Pemesanan Mudah</h2>
                <ol class="space-y-4">
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-light-primary text-light-on-primary font-label text-label-md shrink-0">1</span>
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Pilih Desain Template atau Unggah Sketsa Sendiri</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Pilih model kusen dari katalog kami agar stok terpotong otomatis, atau unggah gambar desain pribadi Anda.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-light-primary text-light-on-primary font-label text-label-md shrink-0">2</span>
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Tentukan Dimensi (cm), Jenis Kayu &amp; Tenggat</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Masukkan tinggi dan lebar dalam sentimeter. Sistem otomatis menghitung luas m&sup2; dan estimasi total harga.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-light-primary text-light-on-primary font-label text-label-md shrink-0">3</span>
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Konfirmasi &amp; Pembayaran DP {{ $settings->default_dp_percentage }}%</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Admin akan mengonfirmasi jadwal melalui WhatsApp. Setelah transfer DP diverifikasi, tukang langsung mengerjakan pesanan Anda.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-success text-on-success font-label text-label-md shrink-0">4</span>
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Pantau Progres &amp; Terima Pesanan</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Gunakan kode pesanan <span class="font-mono">KSN-...</span> di menu Cek Status kapan saja untuk melihat perkembangan perakitan dan finishing.</p>
                        </div>
                    </li>
                </ol>
            </section>

            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Referensi Jenis Kayu &amp; Harga per m&sup2;</h2>
                <div class="divide-y divide-light-outline-variant">
                    @foreach($woodTypes as $wood)
                        <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="h-4 w-4 rounded-full border border-light-outline-variant shrink-0" style="background-color: {{ $wood->color_hex }}"></span>
                                <div>
                                    <p class="font-title text-title-md text-light-on-surface">Kayu {{ $wood->name }}</p>
                                    @if($wood->description)
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $wood->description }}</p>
                                    @endif
                                </div>
                            </div>
                            <span class="font-label text-label-lg text-light-primary tabular-nums">{{ $wood->formatted_price }}/m&sup2;</span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="space-y-gutter-lg">
            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                <h2 class="font-headline text-title-lg text-light-on-surface mb-3">Ukuran Standar Populer</h2>
                <div class="divide-y divide-light-outline-variant">
                    @foreach($standardSizes as $size)
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-label text-label-md text-light-on-surface">{{ $size->name }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $size->category?->name ?? 'Umum' }}</p>
                            </div>
                            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $size->height_cm }} &times; {{ $size->width_cm }} cm</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm space-y-3">
                <h2 class="font-headline text-title-lg text-light-on-surface">Kontak &amp; Rekening Toko</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $settings->address }}</p>
                <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-3 text-body-sm">
                    <p class="font-label text-label-md text-light-on-surface">{{ $settings->bank_name }}</p>
                    <p class="font-mono text-light-on-surface">{{ $settings->bank_account_number }}</p>
                    <p class="text-light-on-surface-variant">a.n. {{ $settings->bank_account_holder }}</p>
                </div>
                <a href="{{ route('orders.create') }}"
                   class="w-full inline-flex items-center justify-center rounded bg-light-primary px-4 py-2.5 text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                    Mulai Pesan Kusen
                </a>
            </section>
        </aside>
    </div>
</x-layouts.app>
