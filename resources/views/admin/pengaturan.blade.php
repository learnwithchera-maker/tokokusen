<x-layouts.admin title="Pengaturan Toko — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Pengaturan Toko</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Kelola nomor WhatsApp tujuan pesanan, informasi rekening DP, dan estimasi waktu pengerjaan.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-start">
        @csrf
        @method('PUT')

        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm space-y-4">
            <h2 class="font-headline text-title-lg text-light-on-surface">Profil &amp; WhatsApp Bengkel</h2>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Nama Usaha / Toko</span>
                <input type="text" name="shop_name" value="{{ old('shop_name', $settings->shop_name) }}" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp Admin</span>
                <input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                <span class="font-body text-body-sm text-light-on-surface-variant">Nomor tujuan saat pelanggan menekan tombol Kirim Pesanan ke WhatsApp.</span>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Alamat Bengkel</span>
                <textarea name="address" rows="3" class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">{{ old('address', $settings->address) }}</textarea>
            </label>
        </section>

        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm space-y-4">
            <h2 class="font-headline text-title-lg text-light-on-surface">Pembayaran DP &amp; Estimasi Produksi</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Bank</span>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nomor Rekening</span>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings->bank_account_number) }}" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md font-mono">
                </label>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-lg text-light-on-surface">Atas Nama Rekening</span>
                <input type="text" name="bank_account_holder" value="{{ old('bank_account_holder', $settings->bank_account_holder) }}" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Persentase DP (%)</span>
                    <input type="number" name="default_dp_percentage" value="{{ old('default_dp_percentage', $settings->default_dp_percentage) }}" min="10" max="100" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Estimasi Normal (Hari)</span>
                    <input type="number" name="normal_lead_days" value="{{ old('normal_lead_days', $settings->normal_lead_days) }}" min="1" max="60" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Batas Kilat (Hari)</span>
                    <input type="number" name="rush_threshold_days" value="{{ old('rush_threshold_days', $settings->rush_threshold_days) }}" min="1" max="14" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                    Simpan Pengaturan
                </button>
            </div>
        </section>
    </form>
</x-layouts.admin>
