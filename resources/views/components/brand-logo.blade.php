@props(['size' => 'md'])

@php
    $sizes = [
        'sm' => 'w-8 h-8 rounded-lg',
        'md' => 'w-11 h-11 rounded-[10px]',
    ];
    $iconSizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-6 h-6',
    ];
@endphp

<div {{ $attributes->merge(['class' => ($sizes[$size] ?? $sizes['md']).' bg-primary flex items-center justify-center shadow-sm shrink-0']) }}>
    <svg class="{{ $iconSizes[$size] ?? $iconSizes['md'] }} text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M4 17l6-6-6-6" />
        <path d="M12 19h8" />
        <path d="M12 5h8" />
        <path d="M14 12h6" />
    </svg>
</div>
