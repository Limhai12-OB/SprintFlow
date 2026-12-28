@props(['variant' => 'neutral'])

@php
    $variants = [
        'primary' => 'bg-primary-container text-primary-container-text border-primary/15',
        'neutral' => 'bg-surface-muted text-ink-muted border-border',
        'success' => 'bg-success-bg text-success border-success/15',
        'warning' => 'bg-warning-bg text-warning border-warning/15',
        'danger' => 'bg-danger-bg text-danger border-danger/15',
        'info' => 'bg-info-bg text-info border-info/15',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium '.($variants[$variant] ?? $variants['neutral'])]) }}>
    {{ $slot }}
</span>
