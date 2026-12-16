<link rel="stylesheet" href="{{ asset('css/studio-v25.css') }}">
<div class="buku-proyek studio-ringkas">
    <header class="studio-karya">
        <div class="cari-proyek">
            <p class="cap-peran">Studio pengrajin</p>
            @include('dashboard.judul', ['judul' => $name.'!', 'salam' => 'Halo,'])
            <a href="{{ $target }}"><x-ikon nama="clipboard" /> {{ $action }} <x-ikon nama="panah" /></a>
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
    <section class="db-panel catatan">
        <div class="db-heading">
            <h2>Permintaan saya</h2>
            <a href="{{ route('buyer.procurement.index') }}">Lihat semua <x-ikon nama="panah" /></a>
        </div>
        <div class="hitung-proyek">
            <a href="{{ route('buyer.procurement.index') }}"><b>{{ $jumlahPermintaan }}</b> Terkirim</a>
            <a href="{{ route('buyer.procurement.index', ['status' => 'accepted']) }}"><b>{{ $accepted }}</b> Diterima</a>
        </div>
        @if ($maximum > 0)
            @include('dashboard.week')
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
