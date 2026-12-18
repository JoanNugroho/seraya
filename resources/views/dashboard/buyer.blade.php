<link rel="stylesheet" href="{{ asset('css/studio-v25.css') }}">
<link rel="stylesheet" href="{{ asset('css/permintaan-v65.css') }}">
<div class="buku-proyek studio-ringkas">
    <header class="studio-karya">
        <svg class="bingkai-studio" aria-hidden="true" focusable="false" fill="none">
            <rect x="1" y="1" stroke="#be7456" stroke-width="1.25" stroke-dasharray="6 6" stroke-linecap="round"/>
        </svg>
        <div class="cari-proyek">
            <p class="cap-peran">Studio pengrajin</p>
            @include('dashboard.judul', ['judul' => $name.'!', 'salam' => 'Halo,'])
            <x-aksi-kain :href="$target"><x-ikon nama="clipboard" /> {{ $action }} <x-ikon nama="panah" /></x-aksi-kain>
        </div>
        <div class="pajangan" aria-hidden="true">
            <svg viewBox="0 0 450 240" fill="none">
                <path d="M4 193C125 240 88 77 46 106S116 277 326 169 408 2 375 40 367 119 438 58" stroke="#ad6b47" stroke-width="2" stroke-dasharray="5 6" stroke-linecap="round"/>
                <path d="M87 32Q89 54 111 56Q89 59 87 80Q84 59 64 56Q84 54 87 32" fill="#d34636"/>
                <path d="M118 22Q119 34 131 35Q119 36 118 48Q117 36 105 35Q117 34 118 22" fill="#ec9b29"/>
                <path d="M376 147Q379 169 398 172Q379 174 376 197Q373 174 354 172Q373 169 376 147" fill="#2f696f"/>
            </svg>
            <img src="{{ asset('images/dashboard/tas.webp') }}" alt="" width="900" height="600" fetchpriority="high">
        </div>
            <form action="{{ route('marketplace.index') }}" method="GET" role="search">
                <label for="cari-bahan">Cari kain di katalog</label>
                <div>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.9"><circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/></svg>
                    <input type="search" id="cari-bahan" name="q" placeholder="Mis. katun biru">
                    <button type="submit">Cari</button>
                </div>
            </form>
    </header>
    <section class="db-panel db-list" data-rak>
        <div class="db-heading">
            <h2>{{ $listTitle }}</h2>
            <a href="{{ $listUrl }}">Lihat semua ({{ $jumlahKebutuhan }}) <x-ikon nama="panah" /></a>
        </div>
        <nav class="hitung-proyek" aria-label="Status kebutuhan">
            @foreach (App\Enums\NeedStatus::cases() as $state)
                <a href="{{ route('buyer.needs.index', ['status' => $state->value]) }}">
                    <b>{{ $statuses[$state->label()] }}</b> {{ $state->label() }}
                </a>
            @endforeach
        </nav>
        @yield('rows')
        <p class="cara-cocok">Pilih kebutuhan untuk melihat kain yang cocok.</p>
    </section>
    <section class="db-panel catatan" id="pesanan">
        <div class="db-heading">
            <h2>Permintaan saya</h2>
            <a href="{{ route('buyer.procurement.index') }}">Lihat semua <x-ikon nama="panah" /></a>
        </div>
        <div class="stats65">
            <a class="lift65" href="{{ route('buyer.procurement.index') }}">
                <i><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 3 3 10l8 3 3 8zM11 13 21 3"/></svg></i>
                <b>{{ $jumlahPermintaan }}</b> Terkirim
            </a>
            <a class="lift65" href="{{ route('buyer.procurement.index', ['status' => 'accepted']) }}">
                <i><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9 9 9 0 0 1 9 9ZM8 12l3 3 5-6"/></svg></i>
                <b>{{ $accepted }}</b> Diterima
            </a>
        </div>
        @if ($maximum > 0)
            @php
                // Titik dan garis memakai skala yang sama, dari nol sampai jumlah harian tertinggi.
                $line = '';
                foreach ($weekly as $index => $day) {
                    $x = 100 * $index;
                    $y = 60 * (1 - $day['count'] / $maximum);
                    $mid = $x - 50;
                    $line .= $index ? " C $mid $previous $mid $y $x $y" : "M 0 $y";
                    $previous = $y;
                }
            @endphp
            <div class="plot65 lift65">
                <div class="plothead">
                    <strong>{{ $chart }}</strong>
                    <span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16v15H4zM4 10h16M8 3v5m8-5v5"/></svg><output>7 hari terakhir</output></span>
                </div>
                <div class="curve65" role="group" aria-label="Permintaan terkirim selama 7 hari terakhir">
                    <svg viewBox="0 0 600 60" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="gradasi-permintaan" x2="0" y2="1">
                                <stop stop-color="#5fbba9" stop-opacity=".5"/>
                                <stop offset="1" stop-color="#91cbbd" stop-opacity=".07"/>
                            </linearGradient>
                        </defs>
                        <path d="{{ $line }} V60 H0 Z" fill="url(#gradasi-permintaan)"/>
                        <path class="draw" pathLength="1" d="{{ $line }}" vector-effect="non-scaling-stroke"
                              fill="none" stroke="#20776e" stroke-width="2.7"/>
                    </svg>
                    @foreach ($weekly as $day)
                        @php($date = $day['date']->locale('id'))
                        <button type="button" style="--v:{{ $day['count'] / $maximum }}"
                                data-note="{{ $date->isoFormat('dddd, D MMM') }} · {{ $day['count'] }} terkirim"
                                aria-label="{{ $date->isoFormat('dddd, D MMMM') }}, {{ $day['count'] }} permintaan">
                            <span>{{ $day['count'] }}</span><em></em>{{ $date->isoFormat('ddd') }}
                        </button>
                    @endforeach
                </div>
            </div>
            <script>
                (() => {
                    const plot = document.querySelector('#pesanan .plot65');
                    const output = plot.querySelector('output');
                    const initial = output.textContent;
                    for (const point of plot.querySelectorAll('button')) {
                        const show = () => output.textContent = point.dataset.note;
                        const reset = () => output.textContent = initial;
                        point.addEventListener('pointerenter', show);
                        point.addEventListener('focus', show);
                        point.addEventListener('click', show);
                        point.addEventListener('pointerleave', reset);
                        point.addEventListener('blur', reset);
                    }
                })();
            </script>
        @else
            <div class="tanpa-kiriman">
                <x-ikon nama="inbox" />
                <p>Belum ada permintaan terkirim dalam 7 hari terakhir.</p>
            </div>
        @endif
        @yield('tindak')
    </section>
</div>
@include('dashboard.material')

<style>
    body.dasbor[data-peran=buyer] > header {border-bottom:0}
    body.dasbor[data-peran=buyer] > header::after {content:none; background:none}

    body.dasbor[data-peran=buyer] .db .studio-ringkas header.studio-karya {
        --sudut-studio:clamp(1rem,1.6vw,1.5rem);
        position:relative;
        border:0;
        border-radius:var(--sudut-studio);
        padding:clamp(1.15rem,1.8vw,1.65rem) clamp(1.25rem,2.3vw,2rem);
        background:transparent;
    }
    /* Tanpa viewBox agar panjang jahitan tetap sama pada layar sempit dan lebar. */
    .studio-karya > .bingkai-studio {
        position:absolute;
        inset:0;
        width:100%;
        height:100%;
        pointer-events:none;
    }
    .bingkai-studio rect {
        width:calc(100% - 2px);
        height:calc(100% - 2px);
        rx:var(--sudut-studio);
    }
    @media (49rem < width <= 66rem) {
        .db .studio-ringkas header.studio-karya {
            grid-template-columns:minmax(0,1fr) minmax(0,.64fr) minmax(0,1.26fr);
        }
        .db .studio-ringkas header.studio-karya form {padding:1rem}
        body.dasbor[data-peran=buyer] .db .studio-ringkas header a.aksi-kain {
            padding-inline:.85rem;
            font-size:1rem;
        }
    }
    @media (max-width:49rem) {
        body.dasbor[data-peran=buyer] .db .studio-ringkas header.studio-karya {padding:1rem}
    }
    @media (max-width:25rem) {
        body.dasbor[data-peran=buyer] .db .studio-ringkas header.studio-karya {padding:.8rem;grid-template-columns:minmax(0,1.65fr) minmax(0,1fr)}
        body.dasbor[data-peran=buyer] .db .studio-ringkas header.studio-karya form {padding:.85rem}
    }
    @media (max-width:23rem) {
        body.dasbor[data-peran=buyer] .db .studio-ringkas header.studio-karya {
            grid-template-columns:minmax(0,2fr) minmax(0,1fr);
            column-gap:.25rem;
        }
        body.dasbor[data-peran=buyer] .db .studio-ringkas header .cap-peran {font-size:1.25rem}
        body.dasbor[data-peran=buyer] .db .studio-ringkas header a.aksi-kain {padding-inline:.8rem;font-size:.94rem}
    }
    .db .studio-ringkas header .pajangan {
        z-index:0;
        pointer-events:none;
    }
    /* Bidang sentuh tetap diam saat tas berayun. */
    .studio-karya .pajangan::after {
        content:"";position:absolute;inset:0;margin:auto;
        width:min(46%,11rem);height:min(100%,16rem);
        pointer-events:auto;touch-action:manipulation;
    }
    .studio-karya .pajangan img {transform-origin:50% 16%}
    .studio-karya .pajangan path:not(:first-child) {transform-box:fill-box;transform-origin:center}
    @media (prefers-reduced-motion:no-preference) {
        .studio-karya .tas-berayun img {animation:ayun-tas .8s ease-in-out}
        .studio-karya .tas-berayun path:first-child {animation:jahitan-tas .8s ease-out}
        .studio-karya .tas-berayun path:not(:first-child) {animation:kilau-tas .55s ease-in-out}
        .studio-karya .tas-berayun path:nth-child(3) {animation-delay:.09s}
        .studio-karya .tas-berayun path:last-child {animation-delay:.18s}
    }
    @keyframes ayun-tas {
        0%,100% {rotate:0deg;translate:0 -50%}
        25% {rotate:-5deg;translate:0 calc(-50% - 6px)}
        55% {rotate:3deg;translate:0 calc(-50% - 3px)}
        80% {rotate:-1deg;translate:0 -50%}
    }
    @keyframes jahitan-tas {to {stroke-dashoffset:-33}}
    @keyframes kilau-tas {45% {scale:1.22;rotate:16deg;fill:#f7b84f}}
</style>
<script>
    (() => {
        const area = document.querySelector('.studio-ringkas .studio-karya .pajangan');
        const tas = area.querySelector('img');
        const diam = matchMedia('(prefers-reduced-motion: reduce)');
        function ayun() {
            if (!diam.matches) area.classList.add('tas-berayun');
        }
        area.addEventListener('pointerenter', e => {
            if (e.pointerType === 'mouse') ayun();
        });
        area.addEventListener('pointerdown', ayun, {passive:true});
        for (const event of ['animationend', 'animationcancel']) {
            tas.addEventListener(event, e => {
                if (e.animationName === 'ayun-tas') area.classList.remove('tas-berayun');
            });
        }
    })();
</script>
