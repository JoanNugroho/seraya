@props([
    'href' => null,
    'variant' => 'utama', // utama | kedua | garis-terang | perca-merah | perca-lurik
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
    // Potongan kain abstrak untuk varian perca: bentuk kain, tekstur, dan jahitan di sepanjang tepinya.
    // Garis lurik hanya di dekat tepi atas dan bawah, supaya bagian tengah di belakang tulisan polos dan terbaca.
    $kain = [
        'perca-merah' => [
            'bentuk' => 'M9 13C31 1 66 9 99 5C134 1 169-1 192 11C201 21 197 39 194 50C171 61 132 54 101 58C66 62 31 61 10 52C1 42-1 24 9 13Z',
            'tekstur' => '<pattern id="tekstur-perca-merah" width="5" height="5" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 0V5" stroke="white" stroke-opacity=".12" stroke-width="1.6"/></pattern>',
        ],
        'perca-lurik' => [
            'bentuk' => 'M5 19C22 5 58 13 90 5C121-2 160 10 196 5C200 24 192 37 198 56C161 51 130 60 96 55C61 50 31 61 3 54C9 41 0 32 5 19Z',
            'tekstur' => '<pattern id="tekstur-perca-lurik" width="200" height="60" patternUnits="userSpaceOnUse"><path d="M0 9H200M0 51H200" stroke="#2F5E6B" stroke-opacity=".35" stroke-width="1.5"/><path d="M0 12.5H200M0 47.5H200" stroke="#E53935" stroke-opacity=".4" stroke-width="1.5"/><path d="M0 15.5H200M0 44.5H200" stroke="#2F5E6B" stroke-opacity=".2"/></pattern>',

        ],
    ][$variant] ?? null;
@endphp

@if ($kain)
    @php
        $perca = '<svg class="kain-perca" viewBox="0 0 200 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs>'.$kain['tekstur'].'</defs>'
            .'<path class="kain" d="'.$kain['bentuk'].'"/>'
            .'<path d="'.$kain['bentuk'].'" fill="url(#tekstur-'.$variant.')"/>'
            .'<path class="jahitan" transform="translate(100 30) scale(.93 .74) translate(-100 -30)" d="'.$kain['bentuk'].'"/></svg>';
    @endphp
@endif

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{!! $kain ? $perca : '' !!}{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>{!! $kain ? $perca : '' !!}{{ $slot }}</button>
@endif
