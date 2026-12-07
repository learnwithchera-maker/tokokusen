<x-layouts.admin title="Ukuran Standar — Toko Kusen Nur Jaya">
    <div x-data="{
        editOpen: false,
        editUrl: '',
        editSize: { name: '', category_id: '', height_cm: 210, width_cm: 90, notes: '', is_active: true },
    }">
        <div class="mb-gutter-lg">
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Ukuran Standar Kusen</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Preset dimensi standar ini muncul sebagai tombol isi cepat di halaman pemesanan pelanggan.</p>
        </div>

        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant shadow-sm overflow-hidden mb-gutter-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low">
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Nama Preset</span></th>
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Kategori</span></th>
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Dimensi (T &times; L)</span></th>
                            <th class="px-6 py-3.5"><span class="font-label text-label-md text-light-on-surface-variant">Status</span></th>
                            <th class="px-6 py-3.5 text-right"><span class="font-label text-label-md text-light-on-surface-variant">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @foreach($sizes as $size)
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-6 py-4">
                                    <p class="font-title text-title-md text-light-on-surface">{{ $size->name }}</p>
                                    @if($size->notes)
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $size->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-light-on-surface">{{ $size->category?->name ?? 'Umum' }}</td>
                                <td class="px-6 py-4 font-mono text-mono-md text-light-on-surface tabular-nums">{{ $size->height_cm }} &times; {{ $size->width_cm }} cm</td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$size->is_active ? 'success' : 'neutral'">
                                        {{ $size->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="editUrl = @js(route('admin.sizes.update', $size)); editSize = {{ Js::from([
                                                    'name' => $size->name,
                                                    'category_id' => $size->category_id ?? '',
                                                    'height_cm' => $size->height_cm,
                                                    'width_cm' => $size->width_cm,
                                                    'notes' => $size->notes ?? '',
                                                    'is_active' => $size->is_active,
                                                ]) }}; editOpen = true"
                                                class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container">
                                            Ubah
                                        </button>
                                        <form method="POST" action="{{ route('admin.sizes.destroy', $size) }}" onsubmit="return confirm('Hapus ukuran standar ini?')" class="inline">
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

        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 shadow-sm">
            <h2 class="font-headline text-title-lg text-light-on-surface mb-4">Tambah Ukuran Standar</h2>
            <form method="POST" action="{{ route('admin.sizes.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter-md">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Nama Ukuran</span>
                        <input type="text" name="name" required placeholder="Misal: Pintu Double Utama" class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Kategori</span>
                        <select name="category_id" class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
                            <option value="">Umum</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Tinggi (cm)</span>
                        <input type="number" name="height_cm" min="20" value="210" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Lebar (cm)</span>
                        <input type="number" name="width_cm" min="20" value="120" required class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md tabular-nums">
                    </label>
                </div>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Keterangan (Opsional)</span>
                    <input type="text" name="notes" placeholder="Catatan penggunaan ukuran" class="w-full rounded border border-light-outline-variant px-3.5 py-2.5 text-body-md">
                </label>
                <button type="submit" class="rounded bg-success px-5 py-2 font-label text-label-lg text-on-success hover:opacity-90">
                    Simpan Ukuran
                </button>
            </form>
        </section>

        <x-modal name="editOpen" title="Ubah Ukuran Standar">
            <form method="POST" :action="editUrl" class="space-y-4">
                @csrf
                @method('PUT')
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Ukuran</span>
                    <input type="text" name="name" x-model="editSize.name" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Kategori</span>
                    <select name="category_id" x-model="editSize.category_id" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                        <option value="">Umum</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Tinggi (cm)</span>
                        <input type="number" name="height_cm" x-model="editSize.height_cm" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-lg text-light-on-surface">Lebar (cm)</span>
                        <input type="number" name="width_cm" x-model="editSize.width_cm" min="20" required class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md tabular-nums">
                    </label>
                </div>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-lg text-light-on-surface">Keterangan</span>
                    <input type="text" name="notes" x-model="editSize.notes" class="w-full rounded border border-light-outline-variant px-3.5 py-2 text-body-md">
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" x-model="editSize.is_active" class="rounded border-light-outline-variant text-light-primary">
                    <span class="font-body text-body-sm text-light-on-surface">Aktifkan di form pemesanan</span>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editOpen = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg">Batal</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Simpan</button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layouts.admin>
