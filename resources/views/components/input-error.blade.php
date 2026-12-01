@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-base font-medium text-rose-800 space-y-1', 'role' => 'alert']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
