@props(['status'])

@php
    $config = match ($status) {
        'disetujui' => ['label' => 'Disetujui', 'classes' => 'bg-success-container text-on-success-container'],
        'ditolak' => ['label' => 'Ditolak', 'classes' => 'bg-error-container text-on-error-container'],
        default => ['label' => 'Menunggu', 'classes' => 'bg-warning-container text-on-warning-container'],
    };
@endphp

<span role="status" {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-1 rounded-full font-semibold text-xs whitespace-nowrap {$config['classes']}"]) }}>
    {{ $config['label'] }}
</span>
