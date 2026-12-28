@props([
    'stock' => 0,
    'detailed' => false,
])

@php
    $classes = match (true) {
        $stock === 0 => 'bg-error-container text-on-error-container',
        $stock === 1 => 'bg-warning-container text-on-warning-container',
        default => 'bg-success-container text-on-success-container',
    };

    $label = $detailed
        ? ($stock > 0 ? "Tersedia • Stok: {$stock} Eksemplar" : 'Stok Habis • 0 Eksemplar')
        : "Stok: {$stock}";
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center font-semibold text-xs px-2.5 py-1 rounded-full tabular-nums whitespace-nowrap {$classes}"]) }}>
    {{ $label }}
</span>
