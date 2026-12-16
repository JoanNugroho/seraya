@props([
    'href' => null,
    'variant' => 'utama', // utama | kedua | garis-terang | perca-merah | perca-lurik
    'size' => 'md',       // md | sm
])

@php
    $base = 'inline-flex items-center justify-center gap-2.5 rounded-full font-semibold leading-none no-underline transition-colors';
    $sizes = [
        'md' => 'min-h-[3.25rem] px-6.5 text-[1.0625rem]',
        'sm' => 'min-h-11 px-5 text-base',
    ];
    $variants = [
        'utama' => 'bg-merah-tombol text-white hover:bg-merah-tua',
        'kedua' => 'bg-white text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo',
        'garis-terang' => 'bg-transparent text-white ring-[1.5px] ring-white/50 ring-inset hover:ring-white',
        // Kain perca (gaya di resources/css/app.css, mirip tombol Beranda di halaman masuk)
        'perca-merah' => 'tombol-perca perca-merah',
        'perca-lurik' => 'tombol-perca perca-lurik',
    ];
    // Tombol perca tidak membulat: bentuknya dari potongan kain
    if (str_starts_with($variant, 'perca-')) {
        $base = str_replace('rounded-full ', '', $base);
    }
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['utama']);
@endphp

@php
    // Varian perca: potongan kain abstrak berjahit di belakang teks (components/kain-perca.blade.php)
    $jenisKain = ['perca-merah' => 'merah', 'perca-lurik' => 'lurik'][$variant] ?? null;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>@if ($jenisKain)<x-kain-perca :jenis="$jenisKain" />@endif{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>@if ($jenisKain)<x-kain-perca :jenis="$jenisKain" />@endif{{ $slot }}</button>
@endif
