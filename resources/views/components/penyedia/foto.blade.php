@props(['bahan'])
@if ($bahan->foto)
    <img src="{{ $bahan->foto }}" alt="{{ $bahan->judul }}" loading="lazy" decoding="async">
@else
    <x-katalog.tanpa-foto />
@endif
