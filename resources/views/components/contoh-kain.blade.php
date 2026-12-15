@props(['kategori', 'indeks' => 0, 'utama' => false])
@php
    $nama = Str::lower($kategori ?? '');
    $gambar = match (true) {
        str_contains($nama, 'drill') => 'jenis-0',
        str_contains($nama, 'flanel') => 'jenis-1',
        str_contains($nama, 'kanvas') => 'jenis-2',
        str_contains($nama, 'linen') => 'jenis-3',
        Str::contains($nama, ['denim', 'jeans']) => ['kain-1', 'kain-4', 'kain-2'][$indeks % 3],
        str_contains($nama, 'katun') => $indeks % 2 ? 'kain-3' : 'kain-0',
        default => 'perca',
    };
@endphp
<img src="{{ asset('images/dashboard/'.$gambar.'.webp') }}" alt="" @if ($utama) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
