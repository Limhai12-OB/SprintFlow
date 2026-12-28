@props(['type' => 'info', 'title' => null])

@php
    $styles = [
        'success' => [
            'wrapper' => 'bg-success-bg/70 border-success/20 text-success',
            'icon' => 'check-circle',
        ],
        'warning' => [
            'wrapper' => 'bg-warning-bg/70 border-warning/20 text-warning',
            'icon' => 'alert-triangle',
        ],
        'error' => [
            'wrapper' => 'bg-danger-bg/70 border-danger/20 text-danger',
            'icon' => 'alert-circle',
        ],
        'info' => [
            'wrapper' => 'bg-primary-container border-primary/20 text-primary-container-text',
            'icon' => 'info',
        ],
    ];
    $style = $styles[$type] ?? $styles['info'];
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'flex items-start gap-2.5 rounded-lg border px-4 py-3 text-sm '.$style['wrapper']]) }}>
    <x-icon :name="$style['icon']" class="w-4 h-4 shrink-0 mt-0.5" />
    <div class="space-y-0.5 min-w-0">
        @if ($title)
            <p class="font-medium">{{ $title }}</p>
        @endif
        <div>{{ $slot }}</div>
    </div>
</div>
