@props(['order'])

<x-badge :variant="$order->status_variant" {{ $attributes }}>
    {{ $order->status_label }}
</x-badge>
