<x-layouts.app title="Katalog Desain Kusen — Toko Kusen Nur Jaya">
    <div class="mb-gutter-lg flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="font-headline text-headline-lg text-light-on-surface mb-1">Katalog Desain Kusen</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Pilih desain, lihat harga per m², lalu pesan langsung.</p>
        </div>

        <form method="GET" action="{{ route('katalog.index') }}" class="flex flex-wrap items-center gap-2">
            @if($activeCategorySlug)
                <input type="hidden" name="kategori" value="{{ $activeCategorySlug }}">
            @endif
            <div class="relative flex items-center">
                <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-title-md text-light-on-surface-variant">search</span>
                <input type="search"
                       name="cari"
                       value="{{ $search }}"
                       placeholder="Cari model atau kayu..."
                       class="w-full sm:w-64 rounded border border-light-outline-variant bg-light-surface-container-lowest pl-9 pr-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
            </div>
            <button type="submit"
                    class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container transition-colors">
                Cari
            </button>
        </form>
    </div>

    @if($categories->isNotEmpty())
        <div class="mb-gutter-lg flex flex-wrap items-center gap-2">
            <a href="{{ route('katalog.index', $search !== '' ? ['cari' => $search] : []) }}"
               class="rounded px-3.5 py-1.5 font-label text-label-lg transition-colors duration-state-change ease-state-change {{ ! $activeCategorySlug ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('katalog.index', array_filter(['kategori' => $category->slug, 'cari' => $search ?: null])) }}"
                   class="rounded px-3.5 py-1.5 font-label text-label-lg transition-colors duration-state-change ease-state-change {{ $activeCategorySlug === $category->slug ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if($products->isEmpty())
        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-display-lg text-light-outline mb-2">inventory_2</span>
            <h2 class="font-headline text-title-lg text-light-on-surface">Desain Kusen Belum Ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-1 mb-4">
                Coba ubah filter kategori atau gunakan kata kunci lain, atau unggah desain Anda sendiri saat memesan.
            </p>
            <a href="{{ route('orders.create') }}"
               class="inline-flex items-center justify-center rounded bg-light-primary px-5 py-2.5 text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                Pesan Desain Custom
            </a>
        </div>
    @else
        <section aria-label="Daftar Desain Kusen" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </section>
    @endif

    <div class="mt-gutter-lg flex items-center gap-2 text-light-on-surface-variant">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
        <p class="font-body text-body-md">
            Tidak menemukan desain yang cocok? Anda juga bisa
            <a href="{{ route('orders.create', ['mode' => 'custom']) }}" class="font-label text-label-lg text-light-primary underline underline-offset-2 hover:text-light-primary-container">mengunggah desain sendiri</a>
            saat memesan.
        </p>
    </div>
</x-layouts.app>
