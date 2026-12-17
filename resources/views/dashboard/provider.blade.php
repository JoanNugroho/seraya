@include('dashboard.gaya-penyedia')
@php($name = App\Support\TampilanPenyedia::nama(auth()->user()))
<div class="meja-jahit">
    <header class="salam-toko">
        <div @class(["toko-panjang" => mb_strlen($name) > 16])>
            <p class="tanggal-toko"><time datetime="{{ today()->toDateString() }}">{{ $tanggal }}</time></p>
            @include('dashboard.judul', ['judul' => $name, 'denganBenang' => true])
        </div>
        <x-aksi-kain :href="$target"><span aria-hidden="true">＋</span> {{ $action }}</x-aksi-kain>
    </header>
    <div class="rak-toko">
        <section class="lembar-stok">
            <div>
                <h2>Stok material</h2>
                <div class="angka-kain">
                    @foreach (array_slice($stats, 0, 2) as [$icon, $label, $count, $href])
                        <a href="{{ $href }}"><b>{{ $count }}</b><span>{{ $label }} <x-ikon nama="panah" /></span></a>
                    @endforeach
                </div>
            </div>
            <div class="rol-kain" aria-hidden="true">
                <svg viewBox="0 0 440 205" fill="none">
                    <path d="M1 148C96 230 118 108 72 112C17 116 104 221 277 157S415 20 390 30C347 47 398 110 439 69" stroke="#428074" stroke-width="2" stroke-dasharray="5 7" stroke-linecap="round"/>
                    <path d="M109 19q1 21 21 22q-21 2-21 24q-2-21-23-24q22-1 23-22M350 132q1 13 15 15q-13 1-15 15q-2-14-15-15q15-2 15-15" fill="#d56b35"/>
                </svg>
                <img src="{{ asset('images/dashboard/gulung.webp') }}" alt="" width="900" height="600" fetchpriority="high">
            </div>
        </section>
        <div class="baki-contoh">
            @include('dashboard.material')
        </div>
    </div>
    <div class="buku-pesan">
        <section class="baki-pesanan db-list" data-rak>
            <div class="db-heading">
                <h2>Permintaan masuk</h2>
                <a href="{{ $listUrl }}">Lihat semua ({{ array_sum($statuses) }}) <x-ikon nama="panah" /></a>
            </div>
            <dl class="perca-status" aria-label="Status permintaan">
                @foreach ($statuses as $label => $count)
                    <div><dt>{{ $label }}</dt><dd>{{ $count }}</dd></div>
                @endforeach
            </dl>
            <div class="tindak-pesan">
                @if ($permintaanMenunggu)
                    <a href="{{ $stats[3][3] }}">{{ $permintaanMenunggu }} permintaan menunggu jawabanmu <x-ikon nama="panah" /></a>
                @else
                    <span><x-ikon nama="check" /> Belum ada permintaan tertunda</span>
                @endif
                <a href="{{ route('provider.requests.index', ['status' => 'history']) }}">Riwayat <x-ikon nama="panah" /></a>
                <a href="{{ route('provider.impact.index') }}">Dampak <x-ikon nama="panah" /></a>
                <a class="ke-pasar" href="{{ route('provider.demand') }}"><x-ikon nama="tag" /> Kebutuhan pasar <x-ikon nama="panah" /></a>
            </div>
            @if ($recent->isNotEmpty())
                @yield('rows')
            @endif
        </section>
        <section class="pekan-jahit">
            <h2>Aktivitas mingguan</h2>
            <p>{{ array_sum(array_column($weekly, 'count')) }} permintaan dalam 7 hari terakhir</p>
            <ol aria-label="Jumlah permintaan per hari">
                @foreach ($weekly as $day)
                    <li>
                        <b>{{ $day['count'] }}</b>
                        @include('dashboard.gulungan')
                        <time datetime="{{ $day['date']->toDateString() }}" title="{{ $day['date']->locale('id')->isoFormat('D MMMM YYYY') }}">{{ $day['date']->locale('id')->isoFormat('ddd') }}</time>
                    </li>
                @endforeach
            </ol>
        </section>
    </div>
</div>

@include('dashboard.gerak-penyedia')
