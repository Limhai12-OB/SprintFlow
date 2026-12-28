@props([
    'name',
    'label' => null,
    'type' => 'text',
    'id' => null,
    'value' => null,
    'required' => false,
    'autocomplete' => null,
    'placeholder' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $errors->has($name);
    $errorId = $inputId.'-error';
    $fieldValue = $type === 'password' ? null : old($name, $value);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if ($required)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if (! is_null($fieldValue)) value="{{ $fieldValue }}" @endif
        @if ($required) required @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        aria-invalid="{{ $hasError ? 'true' : 'false' }}"
        @if ($hasError) aria-describedby="{{ $errorId }}" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-lg border px-3.5 py-2.5 text-sm text-ink bg-surface placeholder:text-ink-muted/70 transition-colors focus:outline-none focus:ring-2 '.($hasError
                ? 'border-danger focus:border-danger focus:ring-danger/20'
                : 'border-border focus:border-primary focus:ring-primary/20'),
        ]) }}
    >

    <x-input-error :id="$errorId" :messages="$errors->get($name)" />
</div>
