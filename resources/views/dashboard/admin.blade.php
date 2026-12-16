<link rel="stylesheet" href="{{ asset('css/studio-v25.css') }}">
<header class="kepala-admin">
    <div>
        <p class="cap-peran">Administrator <span>·</span> <time datetime="{{ today()->toDateString() }}">{{ $tanggal }}</time></p>
        @include('dashboard.judul', ['judul' => 'Ringkasan platform'])
    </div>
    <a class="db-action" href="{{ route('admin.categories.index') }}"><x-ikon nama="tag" /> Kelola kategori</a>
</header>
<div class="buku-admin buku-ringkas">
    @include('dashboard.metrics')
    <section @class(['antri-admin', 'ada-aduan' => $reportsOpen])>
        <div class="db-heading">
            <h2><x-ikon nama="flag" /> Laporan terbuka <b>{{ $reportsOpen }}</b></h2>
            <a href="{{ $target }}">{{ $reportsOpen ? 'Tinjau laporan' : 'Lihat semua' }} <x-ikon nama="panah" /></a>
        </div>
        @forelse ($reports as $report)
            <a class="lapor-admin" href="{{ route('admin.reports.show', $report) }}">
                <span>{{ $report->offer?->title ?? 'Penawaran' }}<small>{{ $report->reason }}</small></span>
                <time datetime="{{ $report->created_at?->toDateString() }}">{{ $report->created_at?->locale('id')->isoFormat('D MMM') }}</time>
                <x-ikon nama="panah" />
            </a>
        @empty
            <div class="lapor-tenang">
                <div>
                    <strong>Tidak ada laporan terbuka</strong>
                    <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">Riwayat penanganan <x-ikon nama="panah" /></a>
                </div>
                <img src="{{ asset('images/dashboard/perca.webp') }}" alt="" width="900" height="600">
            </div>
        @endforelse
    </section>
    <details open class="db-details analisis-admin" id="rincian">
        <summary>
            <x-ikon nama="clipboard" />
            <span>Rincian kebutuhan dan pengadaan</span>
            <span class="lipat"> <x-ikon nama="panah" /></span>
        </summary>
        <div class="db-breakdown">@yield('more')</div>
    </details>
    <section class="daftar-admin db-list">
        <div class="db-heading">
            <h2>{{ $listTitle }} <b>{{ array_sum($statuses) }} total</b></h2>
            <a href="{{ $listUrl }}">Kelola pengguna <x-ikon nama="panah" /></a>
        </div>
        <nav aria-label="Pengguna menurut peran" class="peran-admin">
            @foreach ($statuses as $label => $count)
                <a href="{{ $links[$label] }}">{{ $label }} <b>{{ $count }}</b></a>
            @endforeach
        </nav>
        @yield('rows')
        <div @class(['kaki-admin', 'peringatan-akun border-merah! bg-red-50!' => $summary['pengguna_nonaktif'] > 0])>
            <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}">Akun nonaktif ({{ $summary['pengguna_nonaktif'] }}) <x-ikon nama="panah" /></a>
        </div>
    </section>
    <div class="rak-admin">
        @include('dashboard.material')
        <p><span>{{ $summary['penawaran_aktif'] }}</span> material tersedia di katalog</p>
    </div>
</div>
