@extends('dashboard.index')

@section('title', 'Dashboard administrator')

@php
    $reportsOpen = $summary['laporan_terbuka'];
    $action = $reportsOpen ? 'Tinjau laporan' : 'Kelola kategori';
    $target = route($reportsOpen ? 'admin.reports.index' : 'admin.categories.index');
    $stats = [
        ['users', 'Pengguna', array_sum($summary['pengguna']), route('admin.users.index')],
        ['box', 'Material tersedia', $summary['penawaran_aktif'], route('marketplace.index')],
        ['clipboard', 'Kebutuhan terbuka', $summary['kebutuhan_terbuka'], '#kebutuhan'],
        ['flag', 'Laporan terbuka', $reportsOpen, route('admin.reports.index')],
    ];
    $chart = 'Kebutuhan baru';
    $distribution = 'Peran pengguna';
    $actionIcon = $reportsOpen ? 'flag' : 'tag';
    $statuses = $summary['pengguna'];
    $links = [];
    foreach (App\Enums\UserRole::cases() as $role) {
        $links[$role->label()] = route('admin.users.index', ['role' => $role->value]);
    }
    $listTitle = 'Pengguna terbaru';
    $listUrl = route('admin.users.index');
@endphp

@section('rows')
    @forelse ($recent as $account)
        <a class="db-row" href="{{ route('admin.users.show', $account) }}">
            <span class="db-person"><b aria-hidden="true">{{ mb_strtoupper(mb_substr(preg_replace('/^Data contoh – /u', '', $account->name), 0, 1)) }}</b>
                <span>{{ $account->name }}<small>{{ $account->role->label() }}</small></span>
            </span>
            <time datetime="{{ $account->created_at?->toDateString() }}">{{ $account->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</time>
            <span @class(['db-pill', 'db-muted' => !$account->isActive()])>{{ $account->status->label() }}</span>
            <x-ikon nama="panah" />
        </a>
    @empty
        <p class="db-empty">Belum ada pengguna.</p>
    @endforelse
@endsection

@section('more')
    <section id="kebutuhan">
        <div class="db-heading"><h2>Kebutuhan per kategori (5 teratas)</h2></div>

        @forelse ($categories as $category)
            <div class="db-category"><strong>{{ $category->name }}</strong>
                <span>{{ $category->open_count }} terbuka dari {{ $category->needs_count }}</span>
            </div>
        @empty
            <p class="db-empty">Belum ada kebutuhan yang dicatat.</p>
        @endforelse
    </section>
    <section>
        <div class="db-heading"><h2>Permintaan pengadaan</h2><strong>{{ array_sum($summary['permintaan']) }} total</strong></div>
        @foreach ($summary['permintaan'] as $label => $count)
            <div class="db-progress">
                <span>{{ $label }}</span>
                <span aria-hidden="true"><i style="width: {{ $count * 100 / max(1, array_sum($summary['permintaan'])) }}%"></i></span>
                <strong>{{ $count }}</strong>
            </div>
        @endforeach
    </section>
    <div @class(['db-notes', 'border border-merah! bg-red-50!' => $summary['pengguna_nonaktif'] > 0])>
        <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}">Akun nonaktif ({{ $summary['pengguna_nonaktif'] }})</a>
        <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">Laporan yang sudah ditindaklanjuti <x-ikon nama="panah" /></a>
    </div>
@endsection
