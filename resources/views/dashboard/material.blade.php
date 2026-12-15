<section data-rak class="db-gallery" id="material">
    <div class="db-heading">
        <h2>{{ $provider ? 'Penawaran saya' : 'Material terbaru' }}</h2>
        <div class="db-links">
            <a href="{{ route($provider ? 'provider.offers.index' : 'marketplace.index') }}">{{ $provider ? 'Kelola penawaran' : 'Buka katalog' }} <x-ikon nama="panah" /></a>
            @if ($materials->hasPages())
                <nav aria-label="Halaman material">
                @if ($materials->previousPageUrl())
                    <a href="{{ $materials->previousPageUrl() }}" aria-label="Material sebelumnya"><x-ikon nama="panah" class="rotate-180" /></a>
                @endif
                @if ($materials->nextPageUrl())
                    <a href="{{ $materials->nextPageUrl() }}" aria-label="Material berikutnya"><x-ikon nama="panah" /></a>
                @endif
                </nav>
            @endif
        </div>
    </div>
    <div data-jumlah="{{ $materials->count() }}" @class(['db-cards', 'db-single' => $materials->count() === 1])>
        @foreach ($materials as $offer)
            @php
                $photo = $offer->images->first();
                $detail = route($provider ? 'provider.offers.edit' : 'marketplace.show', $offer);
                $stock = rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',').' '.$offer->unit->label();
            @endphp
            <a class="db-item" title="{{ $offer->title }}" aria-label="{{ $offer->title }}, {{ $stock }}" data-panel-kartu="kain-{{ $offer->id }}" href="{{ $detail }}">
                <div class="db-art">
                    @if ($photo)
                        <img src="{{ $photo->url() }}" alt="" loading="lazy" decoding="async">
                    @else
                        @include('dashboard.fabric')
                    @endif
                </div>
                <div class="db-caption">
                    <strong>{{ $offer->title }}</strong>
                    @if ($provider)
                        <span>{{ $offer->status === \App\Enums\OfferStatus::Active && $offer->quantity_available <= 0 ? 'Stok habis' : $offer->status->label() }}</span>
                    @elseif ($admin)
                        <span>{{ $stock }}</span>
                    @else
                        <span>{{ $offer->location }}</span>
                        <b>{{ $offer->price === null ? 'Harga belum dicantumkan' : 'Rp'.number_format((float) $offer->price, 0, ',', '.').' / '.$offer->unit->label() }}</b>
                    @endif
                </div>
                @unless ($admin)
                    <span class="label-stok">{{ $stock }}</span>
                @endunless
            </a>
            <x-katalog.panel :offer="$offer" :kelola="$provider" />
        @endforeach
        @if ($materials->isEmpty())
            <p class="db-empty">{{ $provider ? 'Penawaranmu akan tampil di sini.' : 'Belum ada material di halaman ini.' }}</p>
        @endif
    </div>
</section>
