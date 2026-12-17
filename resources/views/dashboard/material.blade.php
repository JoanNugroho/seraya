@unless ($provider)
    <link rel="stylesheet" href="{{ asset('css/sulam-v24.css') }}">
@endunless
<section data-rak class="db-gallery" id="material">
    <div class="db-heading">
        <h2>{{ $provider ? 'Penawaran saya' : 'Material terbaru' }}</h2>
        <div class="db-links">
            <a href="{{ route($provider ? 'provider.offers.index' : 'marketplace.index') }}">{{ $provider ? 'Kelola' : 'Buka katalog' }} <x-ikon nama="panah" /></a>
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
                $bahan = $provider ? App\Support\TampilanPenyedia::material($offer, auth()->user()) : null;
                $detail = route($provider ? 'provider.offers.edit' : 'marketplace.show', $offer);
                $stock = rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',').' '.$offer->unit->label();
            @endphp
            <a class="db-item" data-panel-kartu="kain-{{ $offer->id }}" href="{{ $detail }}">
                <div class="db-art">
                    @if ($provider)
                        <x-penyedia.foto :bahan="$bahan" />
                    @elseif ($photo)
                        <img src="{{ $photo->url() }}" alt="" loading="lazy" decoding="async">
                    @else
                        @include('dashboard.fabric')
                    @endif
                </div>
                <div class="db-caption">
                    @if ($provider)
                        <span class="jenis-contoh">{{ $offer->category?->name }}</span>
                    @endif
                    <strong>{{ $bahan->judul ?? $offer->title }}</strong>
                    @if ($provider && filled($bahan->deskripsi))
                        <p class="ringkas">{{ Str::limit($bahan->deskripsi, 180) }}</p>
                    @endif
                    @if ($provider)
                        <span class="keadaan-kain">{{ $offer->status === \App\Enums\OfferStatus::Active && $offer->quantity_available <= 0 ? 'Stok habis' : $offer->status->label() }}</span>
                        <b class="harga-contoh">{{ $offer->price === null ? 'Harga belum dicantumkan' : 'Rp'.number_format((float) $offer->price, 0, ',', '.').' / '.$offer->unit->label() }} <x-ikon nama="panah" /></b>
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
            @if ($provider)
                <x-penyedia.panel :offer="$offer" :bahan="$bahan" />
            @else
                <x-katalog.panel :offer="$offer" />
            @endif
        @endforeach
        @if ($materials->isEmpty())
            @if ($provider)
                <a class="contoh-kosong" href="{{ route('provider.offers.create') }}">
                    <img src="{{ asset('images/dashboard/perca.webp') }}" alt="" width="900" height="600">
                    <span>Tambahkan penawaran pertama <x-ikon nama="panah" /></span>
                </a>
            @else
                <p class="db-empty">Belum ada material di halaman ini.</p>
            @endif
        @endif
    </div>
</section>
