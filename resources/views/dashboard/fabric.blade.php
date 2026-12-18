{{-- Dipanggil setelah memastikan tidak ada unggahan. Hanya penawaran bawaan yang boleh memakai contoh. --}}
@php
    $contoh = $offer->relationLoaded('provider') && $offer->provider
        ? App\Support\TampilanPenyedia::material($offer, $offer->provider)
        : null;
@endphp
@if ($contoh?->bawaan)
    @php
        // Katalog memakai denim pudar untuk sampel B, sesuai foto di kartu material.
        $sampel = $offer->provider->email === 'penyedia.b@contoh.seraya.test'
            ? asset('images/dashboard/kain-2.webp')
            : $contoh->foto;
    @endphp
    <img src="{{ $sampel }}" alt="Contoh kain {{ $offer->category?->name }}" loading="lazy" decoding="async">
@else
    <x-katalog.tanpa-foto />
@endif
