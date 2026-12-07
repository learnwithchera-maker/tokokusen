<x-layouts.app title="Cek Status Pesanan — Toko Kusen Nur Jaya" maxWidth="max-w-4xl">
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Cek Status Pesanan</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Masukkan kode pesanan Anda untuk melihat progres pengerjaan kusen secara langsung.</p>
    </div>

    <!-- Search Card -->
    <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm mb-gutter-lg">
        <form method="GET" action="{{ route('orders.track') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1 flex items-center">
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3.5 text-title-md text-light-on-surface-variant">search</span>
                <input type="text"
                       name="kode"
                       value="{{ $kode }}"
                       aria-label="Kode Pesanan"
                       placeholder="Contoh: KSN-261110-M2PCD"
                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-4 py-2.5 font-mono text-mono-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded bg-light-primary px-6 py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container shrink-0">
                <span class="font-label text-label-lg">Lacak Pesanan</span>
            </button>
        </form>
    </section>

    @if($order)
        @php
            $stageOrder = [
                \App\Models\Order::STATUS_MENUNGGU_KONFIRMASI => 0,
                \App\Models\Order::STATUS_MENUNGGU_DP => 1,
                \App\Models\Order::STATUS_VERIFIKASI_DP => 1,
                \App\Models\Order::STATUS_DIKERJAKAN => 2,
                \App\Models\Order::STATUS_FINISHING => 2,
                \App\Models\Order::STATUS_SIAP_KIRIM => 3,
                \App\Models\Order::STATUS_SELESAI => 4,
            ];
            $currentLevel = $stageOrder[$order->status] ?? 0;
        @endphp

        <!-- Tracking Result Card -->
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-light-outline-variant pb-4 mb-6">
                <div>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Kode Pesanan</p>
                    <h2 class="font-mono text-headline-md text-light-on-surface tabular-nums">{{ $order->order_code }}</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant mt-1">
                        {{ $order->design_title }} ({{ $order->quantity }} unit) &middot; Kayu {{ $order->woodType?->name }} &middot; {{ $order->height_cm }} &times; {{ $order->width_cm }} cm &middot; Total {{ $order->formatted_total }}
                    </p>
                </div>
                <x-status-badge :order="$order" class="px-3 py-1" />
            </header>

            @if($order->status === \App\Models\Order::STATUS_DITOLAK)
                <div class="rounded-md bg-light-error-container border border-light-error/30 p-4 mb-6 text-light-on-error-container">
                    <p class="font-label text-label-lg">Pesanan Tidak Dapat Diproses</p>
                    <p class="font-body text-body-md mt-1">{{ $order->rejection_reason ?: 'Silakan hubungi admin untuk informasi penyesuaian pesanan.' }}</p>
                </div>
            @else
                <!-- Progress Stepper -->
                <ol class="flex flex-col gap-5 mb-6">
                    <!-- Step 1 -->
                    <li class="flex items-start gap-3.5">
                        @if($currentLevel >= 1)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-success-container text-on-success-container shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                            </span>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-primary text-light-on-primary shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">pending_actions</span>
                            </span>
                        @endif
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Pesanan Dikonfirmasi Toko</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                @if($order->confirmed_at)
                                    {{ $order->confirmed_at->translatedFormat('d M Y, H:i') }} WIB &middot; Notifikasi penerimaan terkirim ke WhatsApp
                                @else
                                    Menunggu konfirmasi ketersediaan &amp; jadwal pengerjaan oleh admin
                                @endif
                            </p>
                        </div>
                    </li>

                    <!-- Step 2 -->
                    <li class="flex items-start gap-3.5">
                        @if($order->dp_verified_at || $currentLevel >= 2)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-success-container text-on-success-container shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                            </span>
                        @elseif($currentLevel === 1)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-primary text-light-on-primary shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
                            </span>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-surface-container-high text-light-on-surface-variant shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">payments</span>
                            </span>
                        @endif
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Pembayaran DP Terverifikasi</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                @if($order->dp_verified_at)
                                    {{ $order->dp_verified_at->translatedFormat('d M Y, H:i') }} WIB &middot; DP {{ $settings->default_dp_percentage }}% ({{ \App\Models\Order::formatRupiah($order->dp_paid_amount ?? $order->dp_amount) }}) diterima
                                @elseif($order->status === \App\Models\Order::STATUS_VERIFIKASI_DP)
                                    Bukti DP telah diunggah, sedang diperiksa oleh admin
                                @else
                                    Tagihan DP minimal {{ $order->formatted_dp }}
                                @endif
                            </p>
                        </div>
                    </li>

                    <!-- Step 3 -->
                    <li class="flex items-start gap-3.5">
                        @if($currentLevel >= 3)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-success-container text-on-success-container shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                            </span>
                        @elseif($currentLevel === 2)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-primary text-light-on-primary shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">handyman</span>
                            </span>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-surface-container-high text-light-on-surface-variant shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">handyman</span>
                            </span>
                        @endif
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Proses Pemotongan &amp; Perakitan Kayu</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                @if($order->status === \App\Models\Order::STATUS_FINISHING)
                                    Kusen sedang masuk tahap penghalusan dan finishing akhir
                                @elseif($currentLevel === 2)
                                    Sedang dikerjakan oleh tim bengkel PD. Nur Jaya
                                @elseif($currentLevel > 2)
                                    Pengerjaan kayu &amp; perakitan telah rampung
                                @else
                                    Menunggu verifikasi DP untuk memulai produksi
                                @endif
                            </p>
                        </div>
                    </li>

                    <!-- Step 4 -->
                    <li class="flex items-start gap-3.5">
                        @if($currentLevel >= 4)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-success-container text-on-success-container shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                            </span>
                        @elseif($currentLevel === 3)
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-primary text-light-on-primary shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">local_shipping</span>
                            </span>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-light-surface-container-high text-light-on-surface-variant shrink-0">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">local_shipping</span>
                            </span>
                        @endif
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Finishing &amp; Siap Kirim</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">
                                @if($currentLevel >= 4)
                                    Selesai &amp; telah diterima pelanggan
                                @elseif($currentLevel === 3)
                                    Kusen siap diambil di bengkel atau dikirim ke alamat Anda
                                @else
                                    Estimasi selesai {{ $order->deadline_date?->translatedFormat('d M Y') }}
                                @endif
                            </p>
                        </div>
                    </li>
                </ol>
            @endif

            @if($order->statusLogs->isNotEmpty())
                <div class="mb-6 pt-5 border-t border-light-outline-variant">
                    <h3 class="font-label text-label-lg text-light-on-surface mb-3">Riwayat Pembaruan</h3>
                    <div class="space-y-2">
                        @foreach($order->statusLogs->sortByDesc('id') as $log)
                            <div class="flex flex-wrap items-baseline justify-between gap-2 text-body-sm">
                                <span class="font-body text-light-on-surface">
                                    <strong>{{ $log->title }}</strong>
                                    @if($log->description)
                                        &mdash; <span class="text-light-on-surface-variant">{{ $log->description }}</span>
                                    @endif
                                </span>
                                <span class="font-mono text-label-sm text-light-outline tabular-nums">{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <footer class="rounded bg-light-surface-container-low border border-light-outline-variant p-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">notifications_active</span>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Pembaruan status otomatis dikirim ke WhatsApp
                        <span class="font-label text-label-md text-light-on-surface tabular-nums">{{ $order->customer_whatsapp }}</span>
                    </p>
                </div>
                <a href="{{ $order->adminWhatsAppUrl() }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 text-light-on-surface hover:bg-light-surface-container transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                    <span class="font-label text-label-lg">Hubungi Admin</span>
                </a>
            </footer>
        </section>
    @elseif($searched)
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-8 text-center shadow-sm">
            <span class="material-symbols-outlined text-display-lg text-light-outline mb-2">search_off</span>
            <h2 class="font-headline text-title-lg text-light-on-surface">Kode Pesanan Tidak Ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1">
                Pastikan kode pesanan seperti <span class="font-mono text-light-on-surface">KSN-261110-M2PCD</span> diketik dengan benar.
            </p>
        </section>
    @endif
</x-layouts.app>
