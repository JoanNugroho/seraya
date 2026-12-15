<div @class(['papan-penyedia', 'banyak-stok' => $materials->count() > 1])>
    <header class="papan-stok">
        <div class="nama-toko">
            <p class="cap-peran">Ruang penyedia</p>
            @include('dashboard.judul', ['judul' => $name])
            <a class="db-action" href="{{ $target }}"><span aria-hidden="true">＋</span> {{ $action }}</a>
        </div>
        <div class="gulungan" aria-hidden="true">
            <svg viewBox="0 0 440 205" fill="none">
                <path d="M1 148C96 230 118 108 72 112C17 116 104 221 277 157S415 20 390 30C347 47 398 110 439 69" stroke="#428074" stroke-width="2" stroke-dasharray="5 7" stroke-linecap="round"/>
                <path d="M109 19q1 21 21 22q-21 2-21 24q-2-21-23-24q22-1 23-22M350 132q1 13 15 15q-13 1-15 15q-2-14-15-15q15-2 15-15" fill="#d56b35"/>
            </svg>
            <img src="{{ asset('images/dashboard/gulung.webp') }}" alt="" width="900" height="600" fetchpriority="high">
        </div>
    </header>
    <div class="tanda-toko">
        <time datetime="{{ today()->toDateString() }}">{{ $tanggal }}</time>
        <div>
            @foreach (array_slice($stats, 0, 2) as [$icon, $label, $count, $href])
                <a href="{{ $href }}"><b>{{ $count }}</b>{{ $label }}</a>
            @endforeach
        </div>
    </div>
    <div class="pekan-toko">
        <h2>Aktivitas mingguan</h2>
        @if ($maximum > 0)
            <p>{{ array_sum(array_column($weekly, 'count')) }} permintaan dalam 7 hari terakhir</p>
            <ol aria-label="Jumlah permintaan per hari">
                @foreach ($weekly as $day)
                    <li>
                        <b>{{ $day['count'] }}</b>
                        <span aria-hidden="true"><i style="height:{{ $day['count'] * 100 / $maximum }}%"></i></span>
                        <time datetime="{{ $day['date']->toDateString() }}">{{ $day['date']->locale('id')->isoFormat('ddd') }}</time>
                    </li>
                @endforeach
            </ol>
        @else
            <p>Belum ada permintaan baru dalam 7 hari terakhir.</p>
        @endif
    </div>
    <section class="pesanan-toko db-list" data-rak>
        <div class="db-heading">
            <h2>Permintaan masuk</h2>
            <a href="{{ $listUrl }}">Lihat semua ({{ array_sum($statuses) }}) <x-ikon nama="panah" /></a>
        </div>
        <a @class(['jawab-toko', 'perlu-jawab' => $permintaanMenunggu]) href="{{ $permintaanMenunggu ? $stats[3][3] : route('provider.requests.index', ['status' => 'history']) }}">
            <x-ikon :nama="$permintaanMenunggu ? 'inbox' : 'check'" />
            {{ $permintaanMenunggu ? $permintaanMenunggu.' permintaan menunggu jawabanmu' : 'Tidak ada permintaan yang menunggu jawaban' }}
            <x-ikon nama="panah" />
        </a>
        @yield('rows')
    </section>
    <section class="rekap-toko">
        <div class="db-heading">
            <h3>Status permintaan</h3>
            <a href="{{ route('provider.requests.index', ['status' => 'history']) }}">Riwayat <x-ikon nama="panah" /></a>
        </div>
        <dl>
            @foreach ($statuses as $label => $count)
                <div><dt>{{ $label }}</dt><dd>{{ $count }}</dd></div>
            @endforeach
        </dl>
    </section>
    <div class="etalase-toko">
        @include('dashboard.material')
    </div>
</div>
