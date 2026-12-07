@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'error' => 'bg-light-error-container text-light-on-error-container',
        'primary' => 'bg-light-primary text-light-on-primary',
        default => 'bg-neutral-badge text-on-neutral-badge',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 font-label text-label-md {$classes}"]) }} role="status">
    {{ $slot }}
</span>
