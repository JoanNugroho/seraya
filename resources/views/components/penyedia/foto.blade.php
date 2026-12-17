@props(['bahan'])
@if ($bahan->foto)
    <img src="{{ $bahan->foto }}" alt="{{ $bahan->judul }}" loading="lazy" decoding="async">
@else
    <span class="tanpa-foto">Belum ada foto</span>
@endif
