<x-layouts.admin title="Katalog &amp; Stok — Toko Kusen Nur Jaya">
    <div x-data="{
        activeTab: @js(request('tab', 'produk')),
        addProductOpen: false,
        editProductOpen: false,
        editProductUrl: '',
        editProduct: { name: '', category_id: '', wood_type_id: '', default_height_cm: 210, default_width_cm: 90, stock: 0, min_stock_threshold: 5, description: '', is_active: true },
        addCategoryOpen: false,
        editCategoryOpen: false,
        editCategoryUrl: '',
        editCategory: { name: '', description: '', is_active: true },
    }">
        <div class="mb-gutter-lg flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Kelola Katalog, Stok &amp; Kategori</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">Atur desain template kusen, stok unit siap produksi, unggah foto produk, dan kelola kategori.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="addCategoryOpen = true"
                        class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container">
                    <span class="material-symbols-outlined text-title-md">category</span>
                    <span>Tambah Kategori</span>
                </button>
                <button type="button"
                        @click="addProductOpen = true"
                        class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">
                    <span class="material-symbols-outlined text-title-md">add</span>
                    <span>Tambah Desain Kusen</span>
                </button>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mb-gutter-md flex items-center gap-2">
            <button type="button"
                    @click="activeTab = 'produk'"
                    :class="activeTab === 'produk' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container'"
                    class="rounded px-4 py-1.5 font-label text-label-lg transition-colors">
                Desain &amp; Stok ({{ $products->count() }})
            </button>
            <button type="button"
                    @click="activeTab = 'kategori'"
                    :class="activeTab === 'kategori' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container'"
                    class="rounded px-4 py-1.5 font-label text-label-lg transition-colors">
                Kategori Kusen ({{ $categories->count() }})
            </button>
        </div>

        <!-- Tab Produk & Stok -->
        <section x-show="activeTab === 'produk'" class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Desain Produk</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Kategori &amp; Kayu</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Harga / m&sup2;</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Stok Unit</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Status</span></th>
                            <th class="px-5 py-3.5 text-right"><span class="font-label text-label-md text-light-on-surface-variant">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse($products as $product)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-14 rounded object-cover shrink-0 border border-light-outline-variant">
                                        @else
                                            <div class="h-12 w-14 rounded bg-light-surface-container flex items-center justify-center text-light-on-surface-variant shrink-0">
                                                <span class="material-symbols-outlined">door_front</span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-title text-title-md text-light-on-surface">{{ $product->name }}</p>
                                            <p class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">Default: {{ $product->default_height_cm }} &times; {{ $product->default_width_cm }} cm</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-body text-body-md text-light-on-surface">{{ $product->category?->name ?? '-' }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">Kayu {{ $product->woodType?->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="font-label text-label-lg text-light-on-surface tabular-nums">{{ $product->formatted_price }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.catalog.products.adjustStock', $product) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number"
                                               name="stock"
                                               value="{{ $product->stock }}"
                                               min="0"
                                               class="w-20 rounded border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-1 text-body-md text-light-on-surface tabular-nums">
                                        <button type="submit" class="rounded border border-light-outline-variant bg-light-surface-container-low px-2.5 py-1 font-label text-label-md text-light-primary hover:bg-light-surface-container">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $badgeVariant = match ($product->stock_status) {
                                            'habis' => 'error',
                                            'terbatas' => 'warning',
                                            default => 'success',
                                        };
                                    @endphp
                                    <div class="flex flex-col items-start gap-1">
                                        <x-badge :variant="$badgeVariant">{{ $product->stock_status_label }}</x-badge>
                                        @if(! $product->is_active)
                                            <x-badge variant="neutral">Disembunyikan</x-badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editProductUrl = @js(route('admin.catalog.products.update', $product)); editProduct = {{ Js::from([
                                                    'name' => $product->name,
                                                    'category_id' => $product->category_id,
                                                    'wood_type_id' => $product->wood_type_id,
                                                    'default_height_cm' => $product->default_height_cm,
                                                    'default_width_cm' => $product->default_width_cm,
                                                    'stock' => $product->stock,
                                                    'min_stock_threshold' => $product->min_stock_threshold,
                                                    'description' => $product->description ?? '',
                                                    'is_active' => $product->is_active,
                                                ]) }}; editProductOpen = true"
                                                class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('admin.catalog.products.destroy', $product) }}" onsubmit="return confirm('Hapus atau nonaktifkan desain ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-light-error px-3 py-1.5 font-label text-label-md text-light-on-error hover:opacity-90">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada desain produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Tab Kategori -->
        <section x-show="activeTab === 'kategori'" x-cloak class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Nama Kategori</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Deskripsi</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Jumlah Produk</span></th>
                            <th class="px-5 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Status</span></th>
                            <th class="px-5 py-3.5 text-right"><span class="font-label text-label-md text-light-on-surface-variant">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach($categories as $category)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-5 py-4">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $category->name }}</p>
                                    <p class="font-mono text-label-sm text-light-on-surface-variant">{{ $category->slug }}</p>
                                </td>
                                <td class="px-5 py-4 font-body text-body-sm text-light-on-surface-variant">{{ $category->description ?? '-' }}</td>
                                <td class="px-5 py-4 font-label text-label-lg text-light-on-surface tabular-nums">{{ $category->products_count }} desain</td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$category->is_active ? 'success' : 'error'">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editCategoryUrl = @js(route('admin.catalog.categories.update', $category)); editCategory = {{ Js::from([
                                                    'name' => $category->name,
                                                    'description' => $category->description ?? '',
                                                    'is_active' => $category->is_active,
                                                ]) }}; editCategoryOpen = true"
                                                class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('admin.catalog.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-light-error px-3 py-1.5 font-label text-label-md text-light-on-error hover:opacity-90">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal Tambah Produk -->
        <x-modal name="addProductOpen" title="Tambah Desain Kusen Baru" maxWidth="max-w-2xl">
            <form method="POST" action="{{ route('admin.catalog.products.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Nama Desain Kusen</span>
                        <input type="text" name="name" required placeholder="Contoh: Kusen Pintu Lengkung Jati" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Kategori</span>
                        <select name="category_id" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Jenis Kayu</span>
                        <select name="wood_type_id" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                            @foreach($woodTypes as $wood)
                                <option value="{{ $wood->id }}">{{ $wood->name }} ({{ $wood->formatted_price }}/m&sup2;)</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Tinggi Standar (cm)</span>
                        <input type="number" name="default_height_cm" value="210" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Lebar Standar (cm)</span>
                        <input type="number" name="default_width_cm" value="90" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Stok Awal (Unit)</span>
                        <input type="number" name="stock" value="10" min="0" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Batas Peringatan Stok Menipis</span>
                        <input type="number" name="min_stock_threshold" value="5" min="0" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Foto Produk Kusen</span>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-light-outline-variant px-3 py-2 text-body-sm">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Disimpan ke storage/app/public/products (JPG, PNG, WebP maks. 2 MB).</span>
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Deskripsi Singkat</span>
                        <textarea name="description" rows="2" placeholder="Keterangan model dan keunggulan desain" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md"></textarea>
                    </label>

                    <label class="sm:col-span-2 inline-flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-light-outline-variant text-light-primary">
                        <span class="font-body text-body-sm text-light-on-surface">Tampilkan desain ini di katalog pelanggan</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="addProductOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-success px-5 py-2 font-label text-label-lg text-on-success">Simpan Produk</button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Edit Produk -->
        <x-modal name="editProductOpen" title="Ubah Desain Kusen" maxWidth="max-w-2xl">
            <form method="POST" :action="editProductUrl" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Nama Desain Kusen</span>
                        <input type="text" name="name" x-model="editProduct.name" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Kategori</span>
                        <select name="category_id" x-model="editProduct.category_id" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Jenis Kayu</span>
                        <select name="wood_type_id" x-model="editProduct.wood_type_id" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                            @foreach($woodTypes as $wood)
                                <option value="{{ $wood->id }}">{{ $wood->name }} ({{ $wood->formatted_price }}/m&sup2;)</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Tinggi Standar (cm)</span>
                        <input type="number" name="default_height_cm" x-model="editProduct.default_height_cm" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Lebar Standar (cm)</span>
                        <input type="number" name="default_width_cm" x-model="editProduct.default_width_cm" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Stok Unit</span>
                        <input type="number" name="stock" x-model="editProduct.stock" min="0" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Batas Stok Menipis</span>
                        <input type="number" name="min_stock_threshold" x-model="editProduct.min_stock_threshold" min="0" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Ganti Foto Produk (Opsional)</span>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded border border-light-outline-variant px-3 py-2 text-body-sm">
                    </label>

                    <label class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Deskripsi Singkat</span>
                        <textarea name="description" x-model="editProduct.description" rows="2" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md"></textarea>
                    </label>

                    <label class="sm:col-span-2 inline-flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" x-model="editProduct.is_active" class="rounded border-light-outline-variant text-light-primary">
                        <span class="font-body text-body-sm text-light-on-surface">Tampilkan desain ini di katalog pelanggan</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editProductOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Simpan Perubahan</button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Tambah Kategori -->
        <x-modal name="addCategoryOpen" title="Tambah Kategori Kusen">
            <form method="POST" action="{{ route('admin.catalog.categories.store') }}" class="space-y-4">
                @csrf
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Kategori</span>
                    <input type="text" name="name" required placeholder="Contoh: Pintu Garasi" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Deskripsi (Opsional)</span>
                    <textarea name="description" rows="2" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md"></textarea>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="addCategoryOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-success px-5 py-2 font-label text-label-lg text-on-success">Simpan Kategori</button>
                </div>
            </form>
        </x-modal>

        <!-- Modal Edit Kategori -->
        <x-modal name="editCategoryOpen" title="Ubah Kategori Kusen">
            <form method="POST" :action="editCategoryUrl" class="space-y-4">
                @csrf
                @method('PUT')
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Kategori</span>
                    <input type="text" name="name" x-model="editCategory.name" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Deskripsi</span>
                    <textarea name="description" x-model="editCategory.description" rows="2" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md"></textarea>
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" x-model="editCategory.is_active" class="rounded border-light-outline-variant text-light-primary">
                    <span class="font-body text-body-sm text-light-on-surface">Aktifkan kategori di katalog</span>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editCategoryOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Simpan</button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
