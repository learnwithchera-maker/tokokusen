<x-layouts.admin title="Jenis Kayu &amp; Harga — Toko Kusen Nur Jaya">
    <div x-data="{
        editOpen: false,
        editUrl: '',
        editWood: { name: '', price_per_m2: 0, color_hex: '#A36A2E', description: '' },
    }">
        <div class="mb-gutter-lg">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Jenis Kayu &amp; Harga</h1>
        </div>

        <!-- Wood Types Table Card (Matches Stitch Admin_A10_Kayu_Harga) -->
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden mb-gutter-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Kayu</span></th>
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Harga per m&sup2;</span></th>
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Status</span></th>
                            <th class="px-6 py-3.5 text-right"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach($woodTypes as $wood)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="h-4 w-4 rounded-full shrink-0 border border-light-outline-variant" style="background-color: {{ $wood->color_hex }}"></span>
                                        <span class="font-body text-body-md text-light-on-surface">{{ $wood->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-body text-body-md text-light-on-surface tabular-nums">{{ $wood->formatted_price }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$wood->is_active ? 'success' : 'error'">
                                        {{ $wood->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editUrl = @js(route('admin.woods.update', $wood)); editWood = {{ Js::from([
                                                    'name' => $wood->name,
                                                    'price_per_m2' => $wood->price_per_m2,
                                                    'color_hex' => $wood->color_hex,
                                                    'description' => $wood->description ?? '',
                                                ]) }}; editOpen = true"
                                                class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                            Ubah
                                        </button>

                                        <form method="POST" action="{{ route('admin.woods.toggle', $wood) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                                {{ $wood->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.woods.destroy', $wood) }}" onsubmit="return confirm('Hapus jenis kayu {{ $wood->name }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-light-error px-3.5 py-1.5 font-label text-label-md text-light-on-error hover:opacity-90">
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

        <!-- Bottom Card: Tambah Jenis Kayu (Matches Stitch Admin_A10_Kayu_Harga) -->
        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
            <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Tambah Jenis Kayu</h2>
            <form method="POST" action="{{ route('admin.woods.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Nama kayu</span>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               placeholder="Contoh: Bengkirai"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Harga per m&sup2; (Rp)</span>
                        <input type="number"
                               name="price_per_m2"
                               value="{{ old('price_per_m2') }}"
                               min="10000"
                               required
                               placeholder="350000"
                               class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Warna</span>
                        <input type="color"
                               name="color_hex"
                               value="{{ old('color_hex', '#A36A2E') }}"
                               class="h-11 w-full cursor-pointer rounded border border-light-outline-variant bg-light-surface-container-lowest p-1">
                    </label>
                </div>

                <div>
                    <button type="submit" class="rounded bg-success px-5 py-2 font-label text-label-lg text-on-success hover:opacity-90 transition-opacity">
                        Simpan
                    </button>
                </div>
            </form>
        </section>

        <!-- Modal Edit Wood Type -->
        <x-modal name="editOpen" title="Ubah Jenis Kayu">
            <form method="POST" :action="editUrl" class="space-y-4">
                @csrf
                @method('PUT')
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Kayu</span>
                    <input type="text" name="name" x-model="editWood.name" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Harga per m&sup2; (Rp)</span>
                    <input type="number" name="price_per_m2" x-model="editWood.price_per_m2" min="10000" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Warna Sampel</span>
                    <input type="color" name="color_hex" x-model="editWood.color_hex" class="h-11 w-full cursor-pointer rounded border border-light-outline-variant p-1">
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Simpan Perubahan</button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
