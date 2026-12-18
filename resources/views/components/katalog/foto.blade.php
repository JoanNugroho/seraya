@props(['offer'])
<div class="foto-kain">
    @if ($foto = $offer->images->first())
        <img src="{{ $foto->url() }}" alt="" loading="lazy" decoding="async">
    @elseif (request()->routeIs('marketplace.*'))
        <span class="sr-only">Belum ada foto.</span>
    @else
        @include('dashboard.fabric')
    @endif
    {{ $slot }}
</div>
