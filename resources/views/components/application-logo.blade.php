@props([
    'alt' => null,
    'variant' => 'mark',
])

@php
    $isLockup = $variant === 'lockup';
    $source = $isLockup
        ? 'images/branding/classmaster-lockup.png'
        : 'images/branding/classmaster-mark.png';
@endphp

<img
    src="{{ asset($source) }}"
    alt="{{ $alt ?? config('app.name') }}"
    width="{{ $isLockup ? 1200 : 512 }}"
    height="{{ $isLockup ? 400 : 512 }}"
    {{ $attributes->merge(['class' => 'object-contain']) }}
>
