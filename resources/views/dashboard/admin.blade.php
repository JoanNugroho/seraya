<header class="kepala-admin">
    <div>
        <p class="cap-peran"><x-ikon nama="grid" /> Administrator <span>·</span> {{ $tanggal }}</p>
        <h1>Ringkasan platform</h1>
    </div>
    <a class="db-action" href="{{ $target }}"><x-ikon :nama="$actionIcon" /> {{ $action }}</a>
</header>
@include('dashboard.metrics')
<div class="meja-admin">
    @include('dashboard.recent')
    <section class="db-panel antrean">
        <div class="db-heading">
            <h2>Antrean laporan</h2>
            <a href="{{ route('admin.reports.index') }}">Lihat semua <x-ikon nama="panah" /></a>
        </div>
        @forelse ($reports as $report)
            <a class="baris-laporan" href="{{ route('admin.reports.show', $report) }}">
                <i><x-ikon nama="flag" /></i>
                <span>{{ $report->offer?->title ?? 'Penawaran' }}<small>{{ $report->reason }}</small></span>
                <x-ikon nama="panah" />
            </a>
        @empty
            <div class="antrean-kosong">
                <img src="{{ asset('images/dashboard/perca.webp') }}" alt="" width="900" height="600">
                <strong>Tidak ada laporan terbuka</strong>
                <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">Riwayat penanganan <x-ikon nama="panah" /></a>
            </div>
        @endforelse
    </section>
</div>
@include('dashboard.material')
