@php
    $daftar = collect($demand['per_kategori']);
    $belum = $demand['belum_terpenuhi'];
    $ukuran = fn ($nilai, $unit) => $fmt($nilai).' '.App\Enums\Unit::from($unit)->label();
    $satuan = fn (array $jumlah) => collect($jumlah)->map($ukuran)->values()->all();
    $total = [];
    foreach ($daftar as $baris) {
        foreach ($baris['jumlah'] as $unit => $jumlah) {
            foreach (['jumlah', 'menunggu', 'disetujui', 'sisa'] as $key) {
                $total[$unit][$key] = ($total[$unit][$key] ?? 0) + $baris[$key][$unit];
            }
        }
    }
    $catatan = 'per satuan';
    if (count($total) === 1) {
        $unit = array_key_first($total);
        $awal = $ukuran($total[$unit]['jumlah'], $unit);
        $catatan = mb_strlen($awal) <= 7 ? 'dari total '.$awal : 'lihat rincian';
    } elseif (! $total) {
        $catatan = 'kebutuhan aktif';
    }
    $terbuka = $daftar->where('terbuka', '>', 0);
    $kartu = [
        ['Belum terpenuhi', [(string) $belum['jumlah']], 'kebutuhan terbuka', 'dashboard/perca', 'info-pasar'],
        ['Masih dicari', $satuan($belum['sisa']) ?: ['0'], $catatan, 'rol/bata', 'info-sisa'],
        ['Kategori dicari', [(string) $terbuka->count()], 'kategori material', 'dashboard/gulung', 'kategori'],
    ];
@endphp
<template id="info-pasar" data-judul="Cara membaca data">
    <p>Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.</p>
    <p><b>Belum terpenuhi</b> menghitung kebutuhan terbuka yang belum disetujui penuh. <b>Kategori dicari</b> menghitung kategori dengan kebutuhan terbuka.</p>
    <p><b>Jumlah awal</b> adalah total kain yang diminta saat kebutuhan dibuat. Bagian yang disetujui atau masih menunggu jawaban penyedia sudah dialokasikan. Sisanya <b>masih dicari</b>.</p>
    <p><b>{{ $hari }} hari terakhir</b> berlaku untuk kebutuhan baru, termasuk yang sudah ditutup, dan permintaan pengadaan. Satu permintaan bisa mencakup beberapa material.</p>
    <p>Setiap satuan dihitung terpisah. Buka rincian kategori untuk melihat pembagiannya.</p>
</template>
<template id="info-sisa" data-judul="Sisa kebutuhan kain">
    @forelse ($total as $unit => $angka)
        <p>Dari {{ $ukuran($angka['jumlah'], $unit) }} yang dibutuhkan, penyedia menyetujui {{ $ukuran($angka['disetujui'], $unit) }}@if ($angka['menunggu'] > 0) <span>dan {{ $ukuran($angka['menunggu'], $unit) }} masih menunggu jawaban</span>@endif.</p>
        <div class="formula">{{ $ukuran($angka['jumlah'], $unit) }} − {{ $ukuran($angka['disetujui'], $unit) }} @if ($angka['menunggu'] > 0) − {{ $ukuran($angka['menunggu'], $unit) }} @endif = <strong>{{ $ukuran($angka['sisa'], $unit) }}</strong></div>
    @empty
        <p>Belum ada kebutuhan terbuka.</p>
    @endforelse
    <p>Jumlah yang disetujui penyedia dan yang diterima pengrajin bisa berbeda. Lihat tab Dampak untuk data penerimaan.</p>
</template>
@if ($daftar->isEmpty())
    <x-empty-state>Belum ada kebutuhan yang tercatat di SERAYA.</x-empty-state>
    @if (array_sum($demand['permintaan_per_status']))
        @include('analytics._grafik')
    @endif
@else
    <div class="metrics">
        @include('analytics._angka')
    </div>
    @include('analytics._grafik')
    <section class="panel per-kategori" id="kategori" tabindex="-1">
        <div class="kepala">
            <h2>Kebutuhan terbuka per kategori</h2>
            <button type="button" data-tujuan="info-pasar" class="baca"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.3"/></svg> Cara membaca data</button>
        </div>
        @forelse ($terbuka as $i => $baris)
            @php $nama = $baris['kategori']; @endphp
            <div class="rincian-baris">
                <button type="button" class="nama-kategori" data-tujuan="kategori-{{ $i }}">
                    <span class="mini"><img loading="lazy" src="{{ $contohKain($nama) }}" alt=""></span>
                    <span><b>{{ $nama }}</b><small>{{ $baris['terbuka'] }} kebutuhan terbuka</small></span>
                </button>
                <span class="awal">
                    <small>Jumlah awal</small>
                    @foreach ($satuan($baris['jumlah']) as $nilai)
                        <b class="unit">{{ $nilai }}</b>
                    @endforeach
                </span>
                <span class="aktif"><small>Baru dalam {{ $hari }} hari</small><b>{{ $baris['baru'] }} kebutuhan</b></span>
                <button type="button" class="status-stok" data-tujuan="kategori-{{ $i }}">
                    @foreach ($baris['jumlah'] as $unit => $jumlah)
                        @php
                            $sisa = $baris['sisa'][$unit];
                            $alokasi = $baris['disetujui'][$unit] + $baris['menunggu'][$unit];
                            $persen = $jumlah > 0 ? round($alokasi * 100 / $jumlah, 4) : 0;
                        @endphp
                        <span class="rasio">
                            <span><i></i><b>{{ $ukuran($alokasi, $unit) }}</b> {{ $baris['menunggu'][$unit] > 0 ? 'dialokasikan' : 'disetujui' }}</span>
                            <span><i></i><b>{{ $ukuran($sisa, $unit) }}</b> masih dicari</span>
                        </span>
                        <span class="meter-stok" aria-hidden="true"><i style="--bagian:{{ $persen }}%;--pemisah:{{ $persen > 0 && $persen < 100 ? 3 : 0 }}px"></i></span>
                    @endforeach
                </button>
                <button type="button" class="rincian" data-tujuan="kategori-{{ $i }}" aria-label="Lihat rincian {{ $nama }}"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
            </div>
        @empty
            <p class="legenda">Belum ada kebutuhan terbuka.</p>
        @endforelse
    </section>
    @foreach ($daftar as $i => $baris)
        <template id="kategori-{{ $i }}" data-judul="{{ $baris['kategori'] }}">
            <div class="denim-detail"><img src="{{ $contohKain($baris['kategori']) }}" alt=""></div>
            <p>{{ $baris['baru'] }} kebutuhan baru dalam {{ $hari }} hari terakhir. Saat ini ada {{ $baris['terbuka'] }} kebutuhan terbuka.</p>
            @if ($baris['terbuka'])
                <dl class="tally">
                    @foreach (['jumlah' => 'Jumlah awal', 'disetujui' => 'Disetujui penyedia', 'menunggu' => 'Menunggu jawaban', 'sisa' => 'Masih dicari'] as $key => $label)
                        @continue($key === 'menunggu' && ! array_sum($baris[$key]))
                        <div><dt>{{ $label }}</dt><dd>{{ implode(' · ', $satuan($baris[$key])) }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </template>
    @endforeach
@endif
