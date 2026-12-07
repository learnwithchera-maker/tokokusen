<x-layouts.admin title="Pesanan &amp; Verifikasi DP — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Kelola Pesanan &amp; Verifikasi DP</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Terima atau tolak pesanan masuk dengan satu klik; notifikasi otomatis dikirim ke WhatsApp pelanggan.</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="mb-gutter-md flex flex-wrap items-center gap-2">
        @php
            $tabs = [
                'semua' => 'Semua (' . $counts['semua'] . ')',
                'perlu_konfirmasi' => 'Perlu Konfirmasi (' . $counts['perlu_konfirmasi'] . ')',
                'verifikasi_dp' => 'Verifikasi DP (' . $counts['verifikasi_dp'] . ')',
                'dikerjakan' => 'Dikerjakan (' . $counts['dikerjakan'] . ')',
                'siap_kirim' => 'Siap Kirim / Selesai (' . $counts['siap_kirim'] . ')',
                'ditolak' => 'Ditolak (' . $counts['ditolak'] . ')',
            ];
        @endphp

        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
               class="rounded px-3.5 py-1.5 font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $filter === $key ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div x-data="{
        rejectOpen: false,
        rejectUrl: '',
        rejectCode: '',
        dpOpen: false,
        dpUrl: '',
        dpCode: '',
        dpProofUrl: '',
        dpNominal: '',
        dpCustomer: '',
        statusOpen: false,
        statusUrl: '',
        statusCode: '',
        statusValue: 'finishing',
        workerNote: '',
    }">
        <!-- Orders Table -->
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Kode &amp; Pelanggan</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Desain &amp; Ukuran</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Tenggat</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Total</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Status</span></th>
                            <th class="px-5 py-3.5 text-right"><span class="font-label text-label-md text-light-on-surface-variant">Aksi Cepat</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse($orders as $order)
                            @php
                                $daysLeft = $order->deadline_date ? today()->diffInDays($order->deadline_date, false) : null;
                                $isUrgent = $daysLeft !== null && $daysLeft <= $settings->rush_threshold_days && ! in_array($order->status, [\App\Models\Order::STATUS_SELESAI, \App\Models\Order::STATUS_DITOLAK], true);
                            @endphp
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4 align-top">
                                    <p class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $order->order_code }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $order->customer_name }} &middot; {{ $order->customer_whatsapp }}</p>
                                    @if($order->customer_notes)
                                        <p class="font-body text-label-sm text-light-secondary mt-1">Catatan: {{ $order->customer_notes }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <p class="font-body text-body-md text-light-on-surface">{{ $order->design_title }} ({{ $order->quantity }} unit)</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">Kayu {{ $order->woodType?->name ?? '-' }} &middot; {{ $order->height_cm }} &times; {{ $order->width_cm }} cm</p>
                                    @if($order->custom_design_url)
                                        <a href="{{ $order->custom_design_url }}" target="_blank" class="inline-flex items-center gap-1 font-label text-label-sm text-light-primary hover:underline mt-1">
                                            <span class="material-symbols-outlined text-body-sm">attachment</span>
                                            <span>Lihat Berkas Desain Custom</span>
                                        </a>
                                    @endif
                                    @if($order->worker_note)
                                        <p class="font-body text-label-sm text-light-on-surface-variant mt-1">Tukang: {{ $order->worker_note }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    @if($isUrgent)
                                        <span class="font-body text-body-sm text-light-error font-semibold tabular-nums">
                                            {{ $daysLeft <= 0 ? 'Hari Ini!' : $daysLeft . ' Hari Lagi' }}
                                        </span>
                                        <p class="font-body text-label-sm text-light-on-surface-variant">{{ $order->deadline_date?->translatedFormat('d M Y') }}</p>
                                    @else
                                        <span class="font-body text-body-sm text-light-on-surface tabular-nums">{{ $order->deadline_date?->translatedFormat('d M Y') }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <span class="font-label text-label-lg text-light-on-surface tabular-nums">{{ $order->formatted_total }}</span>
                                    <p class="font-body text-label-sm text-light-on-surface-variant">DP: {{ $order->formatted_dp }}</p>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <x-status-badge :order="$order" />
                                </td>
                                <td class="px-5 py-4 align-top text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        @if($order->status === \App\Models\Order::STATUS_MENUNGGU_KONFIRMASI)
                                            <form method="POST" action="{{ route('admin.orders.accept', $order) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="rounded bg-success px-3 py-1.5 text-on-success font-label text-label-md hover:opacity-90">
                                                    Terima &amp; WA
                                                </button>
                                            </form>
                                            <button type="button"
                                                    @click="rejectUrl = @js(route('admin.orders.reject', $order)); rejectCode = @js($order->order_code); rejectOpen = true"
                                                    class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-error font-label text-label-md hover:bg-light-error-container">
                                                Tolak
                                            </button>
                                        @elseif($order->status === \App\Models\Order::STATUS_MENUNGGU_DP)
                                            <a href="{{ $order->customerWhatsAppUrl("Halo {$order->customer_name}, kami mengingatkan tagihan DP {$order->formatted_dp} untuk pesanan {$order->order_code}. Silakan transfer ke {$settings->bank_name} {$settings->bank_account_number}.") }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-on-surface font-label text-label-md hover:bg-light-surface-container">
                                                Tagih DP via WA
                                            </a>
                                            <button type="button"
                                                    @click="rejectUrl = @js(route('admin.orders.reject', $order)); rejectCode = @js($order->order_code); rejectOpen = true"
                                                    class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-error font-label text-label-md hover:bg-light-error-container">
                                                Batalkan
                                            </button>
                                        @elseif($order->status === \App\Models\Order::STATUS_VERIFIKASI_DP)
                                            <button type="button"
                                                    @click="dpUrl = @js(route('admin.orders.verifyDp', $order)); dpCode = @js($order->order_code); dpProofUrl = @js($order->dp_proof_url ?? ''); dpNominal = @js(\App\Models\Order::formatRupiah($order->dp_paid_amount ?? $order->dp_amount)); dpCustomer = @js($order->customer_name); dpOpen = true"
                                                    class="rounded bg-light-primary px-3 py-1.5 text-light-on-primary font-label text-label-md hover:bg-light-primary-container">
                                                Verifikasi DP
                                            </button>
                                        @elseif(in_array($order->status, [\App\Models\Order::STATUS_DIKERJAKAN, \App\Models\Order::STATUS_FINISHING], true))
                                            <button type="button"
                                                    @click="statusUrl = @js(route('admin.orders.updateStatus', $order)); statusCode = @js($order->order_code); statusValue = @js($order->status === \App\Models\Order::STATUS_DIKERJAKAN ? 'finishing' : 'siap_kirim'); workerNote = @js($order->worker_note ?? ''); statusOpen = true"
                                                    class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-on-surface font-label text-label-md hover:bg-light-surface-container">
                                                Update Status
                                            </button>
                                        @elseif($order->status === \App\Models\Order::STATUS_SIAP_KIRIM)
                                            <button type="button"
                                                    @click="statusUrl = @js(route('admin.orders.updateStatus', $order)); statusCode = @js($order->order_code); statusValue = 'selesai'; workerNote = @js($order->worker_note ?? ''); statusOpen = true"
                                                    class="rounded bg-success px-3 py-1.5 text-on-success font-label text-label-md hover:opacity-90">
                                                Tandai Selesai
                                            </button>
                                            <a href="{{ $order->customerWhatsAppUrl("Halo {$order->customer_name}, pesanan kusen {$order->order_code} ({$order->design_title}) sudah selesai dan SIAP KIRIM / DIAMBIL di {$settings->shop_name}.") }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-on-surface font-label text-label-md hover:bg-light-surface-container">
                                                Kirim Notif WA
                                            </a>
                                        @else
                                            <a href="{{ $order->customerWhatsAppUrl("Halo {$order->customer_name}, terkait pesanan {$order->order_code} di {$settings->shop_name}.") }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 text-light-on-surface font-label text-label-md hover:bg-light-surface-container">
                                                Chat WA
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center font-body text-body-md text-light-on-surface-variant">
                                    Tidak ada pesanan pada kategori status ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal Tolak Pesanan -->
        <x-modal name="rejectOpen" title="Tolak Pesanan">
            <form method="POST" :action="rejectUrl" class="space-y-4">
                @csrf
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Pesanan <strong class="font-mono text-light-on-surface" x-text="rejectCode"></strong> akan ditolak dan stok template (jika sudah terpotong) akan dikembalikan otomatis.
                </p>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Alasan Penolakan</span>
                    <textarea name="rejection_reason"
                              rows="3"
                              required
                              placeholder="Misal: Tenggat waktu 2 hari belum memungkinkan karena antrean penuh, silakan geser 4 hari."
                              class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"></textarea>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="rejectOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                        Batal
                    </button>
                    <button type="submit" class="rounded bg-light-error px-5 py-2 font-label text-label-lg text-light-on-error hover:opacity-90">
                        Konfirmasi Tolak &amp; Siapkan WA
                    </button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Verifikasi DP -->
        <x-modal name="dpOpen" title="Verifikasi Bukti Transfer DP">
            <div class="space-y-4">
                <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-4 space-y-1">
                    <p class="font-body text-body-sm text-light-on-surface-variant">Kode Pesanan: <strong class="font-mono text-light-on-surface" x-text="dpCode"></strong></p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Pelanggan: <strong class="text-light-on-surface" x-text="dpCustomer"></strong></p>
                    <p class="font-label text-label-lg text-light-primary">Nominal Dilaporkan: <span x-text="dpNominal"></span></p>
                </div>

                <template x-if="dpProofUrl">
                    <div class="overflow-hidden rounded border border-light-outline-variant bg-light-surface-container">
                        <img :src="dpProofUrl" alt="Bukti Transfer DP" class="w-full max-h-72 object-contain mx-auto">
                    </div>
                </template>

                <form method="POST" :action="dpUrl" class="space-y-4">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Catatan Verifikasi (Opsional)</span>
                        <input type="text" name="notes" placeholder="Catatan jika bukti perlu diunggah ulang" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                    </label>
                    <div class="flex flex-wrap justify-end gap-2">
                        <button type="submit" name="action" value="reject" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg text-light-error hover:bg-light-error-container">
                            Tolak Bukti
                        </button>
                        <button type="submit" name="action" value="approve" class="rounded bg-success px-5 py-2 font-label text-label-lg text-on-success hover:opacity-90">
                            Sah &amp; Mulai Kerjakan
                        </button>
                    </div>
                </form>
            </div>
        </x-modal>

        <!-- Modal Update Status Pengerjaan -->
        <x-modal name="statusOpen" title="Perbarui Progres Pengerjaan">
            <form method="POST" :action="statusUrl" class="space-y-4">
                @csrf
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Pesanan: <strong class="font-mono text-light-on-surface" x-text="statusCode"></strong>
                </p>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Tahap Pengerjaan</span>
                    <select name="status" x-model="statusValue" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md">
                        <option value="dikerjakan">Dikerjakan (Pemotongan &amp; Perakitan)</option>
                        <option value="finishing">Finishing (Pengamplasan &amp; Pelitur)</option>
                        <option value="siap_kirim">Siap Kirim / Diambil</option>
                        <option value="selesai">Selesai &amp; Lunas</option>
                    </select>
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Penugasan Tukang / Pekerja Borongan (Opsional)</span>
                    <input type="text"
                           name="worker_note"
                           x-model="workerNote"
                           placeholder="Misal: Ditangani Pak Ujang (Borongan)"
                           class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md">
                </label>

                <label x-show="statusValue === 'selesai'" class="flex items-center gap-2 rounded bg-success-container/50 p-3 cursor-pointer">
                    <input type="hidden" name="record_settlement" value="0">
                    <input type="checkbox" name="record_settlement" value="1" checked class="rounded border-light-outline-variant text-success focus:ring-success">
                    <span class="font-body text-body-sm text-light-on-surface">Catat otomatis sisa pelunasan ke Laporan Keuangan</span>
                </label>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="statusOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                        Batal
                    </button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                        Simpan Progres
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
