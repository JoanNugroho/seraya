@props(['offer'])
@php
    $stok = rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',').' '.$offer->unit->label();
@endphp
<a {{ $attributes->class('kartu bahan') }} data-panel-kartu="kain-{{ $offer->id }}" href="{{ route('marketplace.show', $offer) }}">
    <x-katalog.foto :offer="$offer">
        <span class="stok-kain">{{ $stok }}</span>
    </x-katalog.foto>
    <div class="isi-kartu">
        <small>{{ $offer->category->name }} · {{ $offer->thickness->label() }} · {{ $offer->condition->label() }}</small>
        <h2>{{ $offer->title }}</h2>
        <span class="lokasi-kain">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.75"/></svg>
            {{ $offer->location }}
        </span>
        <div class="bawah-kartu">
            @if ($offer->price !== null)
                <span><strong>Rp{{ number_format((float) $offer->price, 0, ',', '.') }}</strong> / {{ $offer->unit->label() }}</span>
            @else
                <span>Harga belum dicantumkan</span>
            @endif
            <span class="buka-bahan"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 19 19 5M6 5H19V18"/></svg></span>
        </div>
    </div>
</a>
<x-katalog.panel :offer="$offer" />
