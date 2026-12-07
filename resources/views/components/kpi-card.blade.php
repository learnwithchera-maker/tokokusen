@props([
    'title',
    'value',
    'icon' => 'analytics',
    'iconColor' => 'text-light-primary',
])

<article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-5 shadow-sm">
    <header class="mb-2 flex items-center justify-between">
        <h2 class="font-body text-body-sm text-light-on-surface-variant">{{ $title }}</h2>
        <span class="material-symbols-outlined text-title-md {{ $iconColor }}" aria-hidden="true">{{ $icon }}</span>
    </header>
    <p class="font-display text-display-lg text-light-on-surface tabular-nums">{{ $value }}</p>
</article>
