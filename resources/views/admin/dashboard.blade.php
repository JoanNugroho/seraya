@extends('dashboard.index')

@section('title', 'Dashboard administrator')

@php
    $reportsOpen = $summary['laporan_terbuka'];
    $target = route('admin.reports.index');
    $stats = [['users', 'Pengguna', array_sum($summary['pengguna']), route('admin.users.index')]];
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
    @php
        $status = $summary['permintaan'];
        $total = array_sum($status);
        $warna = [
            'pending' => '#eeb450', 'partially_accepted' => '#4baba5', 'accepted' => '#205665',
            'rejected' => '#d66d58', 'cancelled' => '#9fadb9',
        ];
        $offset = 0;
        $gambar = static function (string $nama): string {
            $nama = mb_strtolower($nama);
            foreach (['denim' => 'denim-v58', 'jeans' => 'denim-v58', 'katun' => 'kain-3',
                'linen' => 'jenis-3', 'kanvas' => 'jenis-2', 'flanel' => 'jenis-1'] as $kata => $foto) {
                if (str_contains($nama, $kata)) {
                    return $foto;
                }
            }
            return 'perca';
        };
    @endphp
    <section id="kebutuhan" @class(['banyak' => $categories->count() > 1])>
        <h2>Kebutuhan per kategori</h2>
        @forelse ($categories as $category)
            @php
                $foto = $gambar($category->name);
                $persen = round(100 * $category->open_count / max(1, $category->needs_count), 1);
            @endphp
            <div class="category">
                <div class="cloth">
                    <svg viewBox="0 0 250 180" aria-hidden="true"><path d="M-10 138q20 36 101 17t112-73Q248 3 256 66" stroke="#50808d" stroke-dasharray="4 5" stroke-width="1.3"/><path fill="#db873a" stroke="none" d="M33 17q2 14 13 15-12 1-13 15-1-14-13-15 12-1 13-15"/><path fill="#257583" stroke="none" d="M52 12q0 7 7 8-7 0-7 8-1-7-8-8 7-1 8-8"/></svg>
                    <img src="{{ asset('images/dashboard/'.$foto.'.webp') }}" alt="" loading="lazy">
                </div>
                <div class="copy">
                    <h3>{{ $category->name }}</h3>
                    <p><b>{{ $category->open_count }} dari {{ $category->needs_count }}</b> kebutuhan terbuka</p>
                    <div class="progress">
                        <span aria-hidden="true" style="--isi-bar:{{ $persen }}%"></span>
                        {{ str_replace('.', ',', (string) $persen) }}%
                    </div>
                    @if ($loop->count === 1)
                        <a href="{{ route('admin.analytics') }}#permintaan">Lihat analitik <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
                    @endif
                </div>
            </div>
        @empty
            <p class="kosong">Belum ada kebutuhan yang dicatat.</p>
        @endforelse
        @if ($categories->count() !== 1)
            <a href="{{ route('admin.analytics') }}#permintaan">Lihat analitik <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
        @endif
    </section>
    <section>
        <h2>Permintaan pengadaan</h2>
        <div class="requests">
            <div class="donut" aria-live="polite" aria-atomic="true">
                <svg viewBox="0 0 200 200" aria-hidden="true">
                    @if (! $total)
                        <circle cx="100" cy="100" r="82" stroke="#dceaea" stroke-width="29"/>
                    @endif
                    @foreach (App\Enums\ProcurementStatus::cases() as $jenis)
                        @php $jumlah = $status[$jenis->label()]; @endphp
                        @continue(! $jumlah)
                        @php $bagian = 100 * $jumlah / $total; @endphp
                        <circle data-segmen="{{ $jenis->value }}" cx="100" cy="100" r="82" pathLength="100"
                            transform="rotate(-90 100 100)" stroke="{{ $warna[$jenis->value] }}" stroke-width="29"
                            stroke-linecap="butt" stroke-dasharray="{{ $bagian }} {{ 100 - $bagian }}" stroke-dashoffset="{{ -$offset }}"/>
                        @php $offset += $bagian; @endphp
                    @endforeach
                    <g stroke="#f3fffa" stroke-width="1.35" opacity=".84" stroke-dasharray="3.3 5" pointer-events="none">
                        <circle cx="100" cy="100" r="91"/><circle cx="100" cy="100" r="73"/>
                    </g>
                </svg>
                <div><strong>{{ $total }}</strong><span>permintaan</span></div>
            </div>
            <div class="legend" role="group" aria-label="Status permintaan">
                @foreach (App\Enums\ProcurementStatus::cases() as $jenis)
                    @php $jumlah = $status[$jenis->label()]; @endphp
                    <button type="button" aria-pressed="false" data-jenis="{{ $jenis->value }}"
                        data-persen="{{ round(100 * $jumlah / max(1, $total), 1) }}"
                        style="--c:{{ $warna[$jenis->value] }}" @class(['has' => $jumlah > 0]) @disabled(! $total)>
                        <i aria-hidden="true"></i><span>{{ $jenis->label() }}</span><b>{{ $jumlah }}</b>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endsection
