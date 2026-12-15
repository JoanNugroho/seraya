<div class="gudang">
    <header class="kepala-gudang">
        <div>
            <p class="cap-peran">Ruang penyedia</p>
            <h1>{{ $name }}</h1>
            <a class="db-action" href="{{ $target }}"><span aria-hidden="true">+</span> {{ $action }}</a>
        </div>
        <img src="{{ asset('images/dashboard/gulung.webp') }}" alt="" width="900" height="600" fetchpriority="high">
        <div class="angka-stok">
            @foreach (array_slice($stats, 0, 2) as [$icon, $label, $count, $href])
                <a href="{{ $href }}"><b>{{ $count }}</b>{{ $label }}</a>
            @endforeach
        </div>
    </header>
    <div class="kotak-masuk">
        <div class="db-heading">
            <h2>Permintaan masuk</h2>
            <span>{{ $tanggal }}</span>
        </div>
        <a class="tiket" href="{{ $permintaanMenunggu ? $stats[3][3] : $listUrl }}">
            <i><x-ikon :nama="$permintaanMenunggu ? 'inbox' : 'check'" /></i>
            <span>{{ $permintaanMenunggu ? $permintaanMenunggu.' permintaan menunggu jawabanmu' : 'Tidak ada permintaan yang menunggu jawaban' }}</span>
            <x-ikon nama="panah" />
        </a>
        @include('dashboard.recent')
    </div>
    @include('dashboard.material')
    <section class="db-panel aktivitas">
        <div class="db-heading">
            <h2>Aktivitas mingguan</h2>
            <a href="{{ $listUrl }}">{{ $stats[2][2] }} permintaan total <x-ikon nama="panah" /></a>
        </div>
        <ol aria-label="Permintaan masuk selama tujuh hari terakhir">
            @foreach ($weekly as $day)
                <li>
                    <b>{{ $day['count'] }}</b>
                    <span aria-hidden="true"><i style="height:{{ $day['count'] * 100 / max(1, $maximum) }}%"></i></span>
                    <time datetime="{{ $day['date']->toDateString() }}">{{ $day['date']->locale('id')->isoFormat('ddd') }}</time>
                </li>
            @endforeach
        </ol>
    </section>
</div>
