@props([
    'href' => null,
    'variant' => 'utama', // utama | kedua | garis-terang
    'size' => 'md',       // md | sm
])

@php
    $base = 'inline-flex items-center justify-center gap-2.5 rounded-full font-semibold leading-none no-underline transition-colors';
    $sizes = [
        'md' => 'min-h-[52px] px-6.5 text-[17px]',
        'sm' => 'min-h-11 px-5 text-base',
    ];
    $variants = [
        'utama' => 'bg-merah-tombol text-white hover:bg-merah-tua',
        'kedua' => 'bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo',
        'garis-terang' => 'bg-transparent text-white ring-[1.5px] ring-white/50 ring-inset hover:ring-white',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['utama']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
