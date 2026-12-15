<section class="db-panel db-list" data-rak>
    <div class="db-heading"><h2>{{ $listTitle }}</h2><a href="{{ $listUrl }}">Lihat semua <x-ikon nama="panah" /></a></div>
    @if ($recent->isNotEmpty())
        <div class="db-row db-columns" aria-hidden="true">
            <span>{{ $admin ? 'Nama' : 'Material' }}</span>
            <span>{{ $admin ? 'Terdaftar' : 'Jumlah' }}</span>
            <span>Status</span>
        </div>
    @endif
    @yield('rows')
</section>
