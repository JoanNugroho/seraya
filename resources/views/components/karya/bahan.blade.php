@props(['offer', 'provider' => null])
@php($foto = App\Support\TampilanPenyedia::material($offer, $provider ?? $offer->provider)->foto)
@if ($foto)
    <img src="{{ $foto }}" alt="" loading="lazy">
@else
    <x-contoh-kain :kategori="$offer->category?->name" :indeks="$offer->id" />
@endif
