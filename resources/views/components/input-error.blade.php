@props(['messages' => [], 'id' => null])

@if ($messages)
    <ul @if ($id) id="{{ $id }}" @endif role="alert" {{ $attributes->merge(['class' => 'text-xs text-danger space-y-1 mt-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
