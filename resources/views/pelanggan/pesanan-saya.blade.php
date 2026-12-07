<x-layouts.app title="Pesanan Saya — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Pesanan Saya</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Pantau daftar pesanan kusen Anda, unggah bukti DP, atau hubungi admin via WhatsApp.</p>
        </div>
        <a href="{{ route('orders.create') }}"
           class="inline-flex items-center gap-2 rounded bg-light-primary px-5 py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Buat Pesanan Baru</span>
        </a>
    </div>

    @if($orders->isEmpty())
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-display-lg text-light-outline mb-2">receipt_long</span>
            <h2 class="font-headline text-title-lg text-light-on-surface">Belum Ada Pesanan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1 mb-5">
                Anda belum memiliki riwayat pemesanan kusen. Mulai pilih model di katalog atau unggah desain custom Anda.
            </p>
            <a href="{{ route('katalog.index') }}"
               class="inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                Lihat Katalog Desain
            </a>
        </section>
    @else
        <div x-data="{ dpModalOpen: false, dpOrderCode: '', dpActionUrl: '', dpRequiredAmount: 0 }">
            <section aria-label="Daftar Pesanan" class="flex flex-col gap-gutter-md">
                @foreach($orders as $order)
                    <article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                        <div class="flex items-start gap-4">
                            @if($order->thumbnail_url)
                                <img src="{{ $order->thumbnail_url }}" alt="{{ $order->design_title }}" class="h-20 w-24 rounded object-cover shrink-0">
                            @else
                                <div class="h-20 w-24 rounded bg-light-surface-container flex flex-col items-center justify-center text-light-primary shrink-0">
                                    <span class="material-symbols-outlined text-headline-md">architecture</span>
                                    <span class="font-label text-label-sm">Custom</span>
                                </div>
                            @endif

                            <div>
                                <div class="flex flex-wrap items-center gap-2.5 mb-1">
                                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $order->order_code }}</span>
                                    <x-status-badge :order="$order" />
                                    @if($order->is_rush_order)
                                        <x-badge variant="warning">Kilat</x-badge>
                                    @endif
                                </div>
                                <h2 class="font-title text-title-md text-light-on-surface">
                                    {{ $order->design_title }} ({{ $order->quantity }} Unit)
                                </h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    Kayu {{ $order->woodType?->name ?? '-' }} &middot; Ukuran {{ $order->height_cm }} &times; {{ $order->width_cm }} cm
                                    @if($order->status === \App\Models\Order::STATUS_MENUNGGU_DP)
                                        &middot; DP Minimal {{ $order->formatted_dp }}
                                    @elseif($order->dp_verified_at)
                                        &middot; DP Terverifikasi
                                    @elseif($order->status === \App\Models\Order::STATUS_SELESAI)
                                        &middot; Lunas &amp; Diterima
                                    @else
                                        &middot; Target selesai {{ $order->deadline_date?->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                                @if($order->status === \App\Models\Order::STATUS_DITOLAK && $order->rejection_reason)
                                    <p class="font-body text-body-sm text-light-error mt-1">Alasan penolakan: {{ $order->rejection_reason }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between lg:justify-end gap-gutter-lg border-t lg:border-t-0 pt-4 lg:pt-0 border-light-outline-variant">
                            <div class="text-left lg:text-right">
                                <p class="font-body text-body-sm text-light-on-surface-variant">
                                    {{ $order->status === \App\Models\Order::STATUS_MENUNGGU_KONFIRMASI ? 'Estimasi Total' : 'Total Pesanan' }}
                                </p>
                                <p class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $order->formatted_total }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if(in_array($order->status, [\App\Models\Order::STATUS_MENUNGGU_DP, \App\Models\Order::STATUS_VERIFIKASI_DP], true))
                                    <button type="button"
                                            @click="dpOrderCode = @js($order->order_code); dpActionUrl = @js(route('orders.uploadDp', $order)); dpRequiredAmount = {{ $order->dp_amount }}; dpModalOpen = true"
                                            class="inline-flex items-center gap-1.5 rounded bg-success px-4 py-2 text-on-success font-label text-label-lg hover:opacity-90 transition-opacity">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                                        <span>{{ $order->dp_proof_path ? 'Ganti Bukti DP' : 'Upload Bukti DP' }}</span>
                                    </button>
                                @endif

                                @if($order->status === \App\Models\Order::STATUS_SELESAI)
                                    <a href="{{ route('orders.create', ['pesan_ulang' => $order->order_code]) }}"
                                       class="inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container">
                                        <span class="font-label text-label-lg">Pesan Lagi</span>
                                    </a>
                                @endif

                                <a href="{{ $order->adminWhatsAppUrl() }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                                    <span class="font-label text-label-lg">Chat WhatsApp</span>
                                </a>

                                <a href="{{ route('orders.track', ['kode' => $order->order_code]) }}"
                                   class="inline-flex items-center justify-center rounded bg-light-primary px-4 py-2 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
                                    <span class="font-label text-label-lg">Lacak Status</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <!-- Modal Upload Bukti DP -->
            <x-modal name="dpModalOpen" title="Unggah Bukti Transfer DP">
                <form method="POST" :action="dpActionUrl" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-4 space-y-1">
                        <p class="font-body text-body-sm text-light-on-surface-variant">Pesanan: <strong class="font-mono text-light-on-surface" x-text="dpOrderCode"></strong></p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Transfer ke <strong>{{ $settings->bank_name }} {{ $settings->bank_account_number }}</strong> a.n. {{ $settings->bank_account_holder }}
                        </p>
                        <p class="font-label text-label-md text-light-primary">
                            Tagihan DP ({{ $settings->default_dp_percentage }}%):
                            <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(dpRequiredAmount)"></span>
                        </p>
                    </div>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Nominal Transfer DP (Rp)</span>
                        <input type="number"
                               name="dp_paid_amount"
                               :value="dpRequiredAmount"
                               min="10000"
                               required
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Foto / Screenshot Bukti Transfer</span>
                        <input type="file"
                               name="dp_proof"
                               accept=".jpg,.jpeg,.png,.webp"
                               required
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 text-body-sm text-light-on-surface">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP (maks. 3 MB).</span>
                    </label>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="dpModalOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                            Batal
                        </button>
                        <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                            Kirim Bukti DP
                        </button>
                    </div>
                </form>
            </x-modal>
        </div>
    @endif
</x-layouts.app>
