@props([
    'variant' => 'neutral',
])

@php
    $pillClass = match ($variant) {
        'teal', 'primary' => 'admin-pill--teal',
        'success', 'green' => 'admin-pill--green',
        'warning', 'amber' => 'admin-pill--amber',
        'orange' => 'admin-pill--orange',
        'danger', 'red', 'destructive' => 'admin-pill--red',
        'sub' => 'admin-pill--sub',
        default => 'admin-pill--neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'admin-pill ' . $pillClass]) }}>
    {{ $slot }}
</span>
