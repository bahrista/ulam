@props([
    'src' => null,
    'alt' => 'Ulam',
    'class' => 'w-full h-full object-cover',
    'fallbackTitle' => null,
])

@php
    $exists = \App\Support\UlamContent::assetExists($src);
@endphp

@if ($exists)
    <img
        src="{{ asset(ltrim($src, '/')) }}"
        alt="{{ $alt }}"
        {{ $attributes->merge(['class' => $class]) }}
        loading="lazy"
    />
@else
    <div {{ $attributes->merge(['class' => 'w-full h-full bg-gradient-to-br from-teal-dark via-teal-primary to-teal-primary/90 flex flex-col items-center justify-center p-6 text-center text-white']) }}>
        <svg class="w-10 h-10 mb-2.5 text-aqua" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15c2.5-2 5-2 7.5 0s5 2 7.5 0 3-1 3-1M3 19c2.5-2 5-2 7.5 0s5 2 7.5 0 3-1 3-1M4 10c2-4 5.5-6 8-6s6 2 8 6c-2 2.5-5.5 4-8 4s-6-1.5-8-4z" />
        </svg>
        <p class="font-display font-bold text-sm tracking-tight">{{ $fallbackTitle ?? $alt }}</p>
        <p class="text-xs text-aqua-pale mt-0.5">{{ __('site.common.image_unavailable') }}</p>
    </div>
@endif
