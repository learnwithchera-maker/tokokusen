@props(['product'])

@php
    $badgeVariant = match ($product->stock_status) {
        'habis' => 'error',
        'terbatas' => 'warning',
        default => 'success',
    };
@endphp

<article class="h-full flex flex-col justify-between rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-4 shadow-sm transition-shadow duration-state-change ease-state-change {{ $product->stock > 0 ? 'hover:shadow-md' : '' }}">
    <div>
        <div class="mb-3 overflow-hidden rounded bg-light-surface-container">
            @if($product->image_url)
                <img src="{{ $product->image_url }}"
                     alt="{{ $product->name }} {{ $product->woodType?->name }}"
                     class="h-44 w-full object-cover {{ $product->stock <= 0 ? 'opacity-80' : '' }}">
            @else
                <div class="h-44 w-full flex flex-col items-center justify-center text-light-on-surface-variant bg-light-surface-container">
                    <span class="material-symbols-outlined text-display-lg">door_front</span>
                    <span class="font-body text-body-sm mt-1">Foto Produk</span>
                </div>
            @endif
        </div>
        <header class="mb-2">
            <h2 class="font-title text-title-md text-light-on-surface">{{ $product->name }}</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Kayu {{ $product->woodType?->name ?? '-' }} &middot; {{ $product->category?->name ?? '-' }}
            </p>
        </header>
        <div class="mb-4 flex flex-col items-start gap-2">
            <p class="font-title text-title-md text-light-on-surface tabular-nums">{{ $product->formatted_price }}</p>
            <x-badge :variant="$badgeVariant">{{ $product->stock_status_label }}</x-badge>
        </div>
    </div>

    <footer>
        @if($product->stock > 0)
            <a href="{{ route('orders.create', ['desain' => $product->slug]) }}"
               class="w-full inline-flex items-center justify-center rounded bg-light-primary px-4 py-2 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="font-label text-label-lg">Pesan Desain Ini</span>
            </a>
        @endif
    </footer>
</article>
