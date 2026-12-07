@php
    $productsPayload = $products->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'slug' => $p->slug,
        'category' => $p->category?->name ?? '-',
        'wood_type_id' => $p->wood_type_id,
        'wood_name' => $p->woodType?->name ?? '-',
        'price_per_m2' => (int) $p->price_per_m2,
        'stock' => (int) $p->stock,
        'stock_status' => $p->stock_status,
        'stock_label' => $p->stock_status_label,
        'default_height_cm' => (int) $p->default_height_cm,
        'default_width_cm' => (int) $p->default_width_cm,
        'image_url' => $p->image_url,
    ])->values();

    $woodsPayload = $woodTypes->map(fn ($w) => [
        'id' => $w->id,
        'name' => $w->name,
        'price_per_m2' => (int) $w->price_per_m2,
    ])->values();

    $resolvedMode = old('design_source', request('mode') === 'custom' ? 'custom' : $initialMode);
@endphp

<x-layouts.app title="Pesan Kusen — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg">
        <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Pesan Kusen Custom</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Pilih desain template toko atau unggah desain Anda sendiri, lalu masukkan ukuran kusen.</p>
    </div>

    <form method="POST"
          action="{{ route('orders.store') }}"
          enctype="multipart/form-data"
          x-data="orderCalculator({
              mode: @js($resolvedMode),
              products: @js($productsPayload),
              woods: @js($woodsPayload),
              selectedProductId: @js((int) old('product_id', $selectedProduct?->id ?? 0)),
              woodTypeId: @js((int) old('wood_type_id', $initialWoodId ?? 0)),
              heightCm: @js((int) old('height_cm', $initialHeight)),
              widthCm: @js((int) old('width_cm', $initialWidth)),
              quantity: @js((int) old('quantity', $initialQuantity)),
              deadlineDate: @js(old('deadline_date', $defaultDeadline)),
              dpPercentage: @js((int) $settings->default_dp_percentage),
              rushThresholdDays: @js((int) $settings->rush_threshold_days),
          })">
        @csrf

        <input type="hidden" name="design_source" x-model="mode">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-start">
            <div class="lg:col-span-2 flex flex-col gap-gutter-lg">
                <!-- Step 1: Pilih Sumber Desain -->
                <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                    <h2 class="font-headline text-title-lg text-light-on-surface mb-4">1. Pilih Sumber Desain</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md mb-4">
                        <button type="button"
                                @click="mode = 'template'"
                                :class="mode === 'template' ? 'border-2 border-light-primary bg-light-surface-container-low' : 'border border-light-outline-variant bg-light-surface-container-lowest hover:border-light-primary'"
                                class="flex items-start gap-3 rounded-md p-4 text-left transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-lg mt-0.5"
                                  :class="mode === 'template' ? 'text-light-primary' : 'text-light-on-surface-variant'"
                                  aria-hidden="true">grid_view</span>
                            <div>
                                <p class="font-title text-title-md text-light-on-surface">Desain Template Toko</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Pilih model siap produksi, stok berkurang otomatis</p>
                            </div>
                        </button>

                        <button type="button"
                                @click="mode = 'custom'"
                                :class="mode === 'custom' ? 'border-2 border-light-primary bg-light-surface-container-low' : 'border border-light-outline-variant bg-light-surface-container-lowest hover:border-light-primary'"
                                class="flex items-start gap-3 rounded-md p-4 text-left transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-lg mt-0.5"
                                  :class="mode === 'custom' ? 'text-light-primary' : 'text-light-on-surface-variant'"
                                  aria-hidden="true">upload_file</span>
                            <div>
                                <p class="font-title text-title-md text-light-on-surface">Unggah Desain Sendiri</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Kirim foto sketsa atau gambar referensi Anda</p>
                            </div>
                        </button>
                    </div>

                    <!-- Template Selector -->
                    <div x-show="mode === 'template'" class="space-y-3">
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-md text-light-on-surface-variant">Pilih Model Kusen dari Katalog</span>
                            <select name="product_id"
                                    x-model.number="selectedProductId"
                                    @change="onProductChange()"
                                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" @disabled($product->stock <= 0)>
                                        {{ $product->name }} — Kayu {{ $product->woodType?->name }} (Stok: {{ $product->stock }} unit)
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <template x-if="currentProduct">
                            <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-4 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <template x-if="currentProduct.image_url">
                                        <img :src="currentProduct.image_url" :alt="currentProduct.name" class="h-14 w-16 rounded object-cover">
                                    </template>
                                    <div>
                                        <p class="font-title text-title-md text-light-on-surface" x-text="currentProduct.name"></p>
                                        <p class="font-body text-body-sm text-light-on-surface-variant">
                                            Kayu <span x-text="currentProduct.wood_name"></span> &middot; <span x-text="formatRupiah(currentProduct.price_per_m2) + '/m²'"></span>
                                        </p>
                                    </div>
                                </div>
                                <span role="status"
                                      :class="currentProduct.stock_status === 'habis' ? 'bg-light-error-container text-light-on-error-container' : (currentProduct.stock_status === 'terbatas' ? 'bg-warning-container text-on-warning-container' : 'bg-success-container text-on-success-container')"
                                      class="inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-md">
                                    <span x-text="'Stok: ' + currentProduct.stock + ' unit (' + currentProduct.stock_label + ')'"></span>
                                </span>
                            </div>
                        </template>
                    </div>

                    <!-- Custom Upload Dropzone -->
                    <div x-show="mode === 'custom'" x-cloak class="rounded border-2 border-dashed border-light-outline-variant bg-light-surface-container-low p-6 text-center">
                        <span class="material-symbols-outlined text-headline-lg text-light-primary mb-2" aria-hidden="true">cloud_upload</span>
                        <p class="font-title text-title-md text-light-on-surface mb-1">Unggah sketsa atau foto desain kusen</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant mb-3">Format JPG, PNG, atau PDF (maks. 5 MB)</p>

                        <input type="file"
                               id="custom_design_input"
                               name="custom_design"
                               accept=".jpg,.jpeg,.png,.pdf"
                               @change="customFileName = $event.target.files[0]?.name || ''"
                               class="sr-only">
                        <label for="custom_design_input"
                               class="cursor-pointer inline-flex items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 text-light-on-surface hover:bg-light-surface-container">
                            <span class="font-label text-label-lg">Pilih Berkas Desain</span>
                        </label>
                        <p x-show="customFileName" x-text="'Berkas terpilih: ' + customFileName" class="mt-2 font-label text-label-md text-success"></p>
                    </div>
                </section>

                <!-- Step 2: Ukuran Dimensi & Material -->
                <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 class="font-headline text-title-lg text-light-on-surface">2. Ukuran Dimensi &amp; Material</h2>
                        @if($standardSizes->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-body text-body-sm text-light-on-surface-variant">Isi cepat:</span>
                                @foreach($standardSizes as $size)
                                    <button type="button"
                                            @click="heightCm = {{ $size->height_cm }}; widthCm = {{ $size->width_cm }}"
                                            class="rounded-full border border-light-outline-variant bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm text-light-on-surface hover:border-light-primary hover:bg-light-surface-container transition-colors">
                                        {{ $size->name }} ({{ $size->height_cm }}&times;{{ $size->width_cm }})
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Tinggi Kusen (cm)</span>
                            <input type="number"
                                   name="height_cm"
                                   x-model.number="heightCm"
                                   min="20"
                                   max="500"
                                   required
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Standar pintu: 200–220 cm</span>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Lebar Kusen (cm)</span>
                            <input type="number"
                                   name="width_cm"
                                   x-model.number="widthCm"
                                   min="20"
                                   max="500"
                                   required
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Standar pintu: 80–100 cm</span>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Jenis Kayu</span>
                            <select name="wood_type_id"
                                    x-model.number="woodTypeId"
                                    required
                                    class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                                @foreach($woodTypes as $wood)
                                    <option value="{{ $wood->id }}">
                                        Kayu {{ $wood->name }} ({{ $wood->formatted_price }}/m²)
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Jumlah (Unit)</span>
                            <input type="number"
                                   name="quantity"
                                   x-model.number="quantity"
                                   min="1"
                                   max="500"
                                   required
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Minimal pemesanan 1 unit kusen</span>
                        </label>

                        <label class="sm:col-span-2 flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Target Selesai / Tenggat Pengerjaan</span>
                            <input type="date"
                                   name="deadline_date"
                                   x-model="deadlineDate"
                                   min="{{ now()->toDateString() }}"
                                   required
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <span class="font-body text-body-sm text-light-on-surface-variant">
                                Estimasi pengerjaan normal 4–7 hari kerja. Pesanan kilat akan dikonfirmasi admin via WhatsApp.
                            </span>
                            <div x-show="isRushOrder" x-cloak class="mt-1 rounded border border-warning/40 bg-warning-container px-3 py-2 text-on-warning-container font-body text-body-sm flex items-center gap-2">
                                <span class="material-symbols-outlined text-title-md shrink-0">bolt</span>
                                <span>Terdeteksi <strong>Pesanan Kilat</strong> (&le; {{ $settings->rush_threshold_days }} hari). Admin akan meninjau ketersediaan tenaga borongan via WhatsApp.</span>
                            </div>
                        </label>

                        <label class="sm:col-span-2 flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Catatan Tambahan (Opsional)</span>
                            <textarea name="customer_notes"
                                      rows="2"
                                      placeholder="Misal: warna finishing natural jati, arah bukaan pintu ke kanan, atau lokasi pengiriman"
                                      class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">{{ old('customer_notes') }}</textarea>
                        </label>
                    </div>
                </section>

                <!-- Step 3: Kontak WhatsApp Pemesan -->
                <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
                    <h2 class="font-headline text-title-lg text-light-on-surface mb-4">3. Kontak WhatsApp Pemesan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Nama Pemesan</span>
                            <input type="text"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()?->name) }}"
                                   required
                                   placeholder="Nama lengkap pemesan"
                                   class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Nama lengkap penerima atau penanggung jawab</span>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-lg text-light-on-surface">Nomor WhatsApp</span>
                            <div class="relative flex items-center">
                                <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-title-md text-light-on-surface-variant">call</span>
                                <input type="tel"
                                       name="customer_whatsapp"
                                       value="{{ old('customer_whatsapp', auth()->user()?->phone) }}"
                                       required
                                       inputmode="numeric"
                                       placeholder="0812-3456-7890"
                                       class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                            </div>
                        </label>
                    </div>
                </section>
            </div>

            <!-- Right Column: Sticky Ringkasan Pesanan -->
            <aside class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm lg:sticky lg:top-6">
                <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Ringkasan Pesanan</h2>

                <div class="flex flex-col gap-3 border-b border-light-outline-variant pb-4 mb-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-body text-body-md text-light-on-surface-variant">Desain</span>
                        <span class="font-label text-label-lg text-light-on-surface text-right" x-text="designTitle"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-body text-body-md text-light-on-surface-variant">Ukuran</span>
                        <span class="font-mono text-mono-md text-light-on-surface tabular-nums" x-text="(heightCm || 0) + ' × ' + (widthCm || 0) + ' cm'"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-body text-body-md text-light-on-surface-variant">Luas Estimasi</span>
                        <span class="font-body text-body-md text-light-on-surface tabular-nums" x-text="formattedArea + ' m² × ' + (quantity || 0) + ' unit'"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-body text-body-md text-light-on-surface-variant">Material</span>
                        <span class="font-body text-body-md text-light-on-surface" x-text="'Kayu ' + (currentWood ? currentWood.name : '-')"></span>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-1">
                    <span class="font-title text-title-md text-light-on-surface">Estimasi Total</span>
                    <span class="font-headline text-headline-md text-light-primary tabular-nums" x-text="formatRupiah(totalPrice)"></span>
                </div>
                <div class="flex items-center justify-between mb-4">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Perkiraan DP ({{ $settings->default_dp_percentage }}%)</span>
                    <span class="font-label text-label-md text-light-on-surface tabular-nums" x-text="formatRupiah(dpAmount)"></span>
                </div>

                <div class="rounded bg-light-surface-container-low border border-light-outline-variant p-3 mb-5 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-title-md text-success shrink-0 mt-0.5" aria-hidden="true">inventory_2</span>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Stok desain template akan berkurang otomatis setelah pesanan dikonfirmasi oleh toko.
                    </p>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-3 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chat</span>
                    <span class="font-label text-label-lg">Kirim Pesanan ke WhatsApp</span>
                </button>

                <p class="font-body text-body-sm text-light-on-surface-variant text-center mt-3">
                    Notifikasi penerimaan atau penolakan pesanan dikirim otomatis ke WhatsApp Anda.
                </p>
            </aside>
        </div>
    </form>

    @push('scripts')
    <script>
        function orderCalculator(initial) {
            return {
                mode: initial.mode || 'template',
                products: initial.products || [],
                woods: initial.woods || [],
                selectedProductId: initial.selectedProductId || 0,
                woodTypeId: initial.woodTypeId || 0,
                heightCm: initial.heightCm || 210,
                widthCm: initial.widthCm || 90,
                quantity: initial.quantity || 1,
                deadlineDate: initial.deadlineDate || '',
                dpPercentage: initial.dpPercentage || 50,
                rushThresholdDays: initial.rushThresholdDays || 3,
                customFileName: '',

                get currentProduct() {
                    return this.products.find(p => Number(p.id) === Number(this.selectedProductId)) || null;
                },
                get currentWood() {
                    return this.woods.find(w => Number(w.id) === Number(this.woodTypeId)) || null;
                },
                get designTitle() {
                    if (this.mode === 'custom') {
                        return this.customFileName ? 'Custom (' + this.customFileName + ')' : 'Desain Custom Pelanggan';
                    }
                    return this.currentProduct ? this.currentProduct.name : 'Desain Template Toko';
                },
                get areaM2() {
                    const h = Math.max(0, Number(this.heightCm) || 0);
                    const w = Math.max(0, Number(this.widthCm) || 0);
                    return Math.round(((h / 100) * (w / 100)) * 100) / 100;
                },
                get formattedArea() {
                    return this.areaM2.toFixed(2).replace('.', ',');
                },
                get totalPrice() {
                    const price = this.currentWood ? Number(this.currentWood.price_per_m2) : 0;
                    const qty = Math.max(0, Number(this.quantity) || 0);
                    return Math.round(this.areaM2 * qty * price);
                },
                get dpAmount() {
                    return Math.round(this.totalPrice * (this.dpPercentage / 100));
                },
                get isRushOrder() {
                    if (!this.deadlineDate) return false;
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    const target = new Date(this.deadlineDate + 'T00:00:00');
                    const diffDays = Math.round((target - today) / (1000 * 60 * 60 * 24));
                    return diffDays >= 0 && diffDays <= this.rushThresholdDays;
                },
                onProductChange() {
                    if (!this.currentProduct) return;
                    if (this.currentProduct.wood_type_id) {
                        this.woodTypeId = this.currentProduct.wood_type_id;
                    }
                    if (this.currentProduct.default_height_cm) {
                        this.heightCm = this.currentProduct.default_height_cm;
                    }
                    if (this.currentProduct.default_width_cm) {
                        this.widthCm = this.currentProduct.default_width_cm;
                    }
                },
                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(value || 0));
                }
            };
        }
    </script>
    @endpush
</x-layouts.app>
