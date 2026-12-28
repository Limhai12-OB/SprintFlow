@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-1 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-hover shadow-sm',
        'secondary' => 'bg-surface text-ink border border-border hover:bg-surface-muted shadow-xs',
        'danger' => 'bg-danger text-white hover:opacity-90 shadow-sm',
        'ghost' => 'text-ink-muted hover:bg-surface-muted hover:text-ink',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2.5 text-sm',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
