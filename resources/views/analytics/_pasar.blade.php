@php
    $daftar = collect($demand['per_kategori']);
    $adaStok = $daftar->where('punya_stok', true)->count();
    $maksTerbuka = max(1, $daftar->max('terbuka') ?? 0);
    $belum = $demand['belum_terpenuhi'];
    $satuan = fn (array $jumlah) => collect($jumlah)
        ->map(fn ($v, $k) => $fmt($v).' '.App\Enums\Unit::from($k)->label())->values()->all();
    $sisa = $satuan($belum['sisa']);
    $awal = [];
    foreach ($daftar as $baris) {
        foreach ($baris['jumlah'] as $unit => $jumlah) {
            $awal[$unit] = ($awal[$unit] ?? 0) + $jumlah;
        }
    }
    $kartu = [
        ['Belum terpenuhi', [(string) $belum['jumlah']], 'kebutuhan terbuka', 'dashboard/perca', 'info-pasar'],
        ['Masih dicari', $sisa ?: ['0'], 'sisa kebutuhan kain', 'rol/bata', 'info-sisa'],
        $untukPenyedia
            ? ['Cocok dengan stokmu', [$adaStok.' dari '.$daftar->count()], 'kategori material', 'dashboard/gulung', 'cocok']
            : ['Kategori dicari', [(string) $daftar->count()], 'jenis material', 'dashboard/gulung', 'kategori'],
    ];
@endphp
<template id="info-pasar" data-judul="Cara membaca data">
    <p>Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.</p>
    <p><b>Belum terpenuhi</b> menghitung kebutuhan terbuka yang belum memiliki permintaan berstatus diterima penuh.</p>
    <p><b>Jumlah terbuka</b> menunjukkan jumlah awal seluruh kebutuhan yang masih terbuka. <b>Masih dicari</b> memperhitungkan persetujuan sebagian. Setiap satuan dihitung terpisah.</p>
    <p>Kolom <b>Baru</b> dan kedua grafik mencakup {{ $hari }} hari terakhir.</p>
    @if ($untukPenyedia)
        <p>Stok cocok berarti kamu memiliki stok aktif dalam kategori yang sama. Periksa lagi jumlah dan spesifikasinya.</p>
    @endif
</template>
<template id="info-sisa" data-judul="Masih dicari">
    <p>Jumlah awal seluruh kebutuhan terbuka <b>{{ implode(' · ', $satuan($awal)) ?: '0' }}</b>.</p>
    <p>Sisa kebutuhan yang belum terpenuhi <b>{{ implode(' · ', $sisa) ?: '0' }}</b>. Jumlah ini sudah memperhitungkan persetujuan sebagian dari penyedia.</p>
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
    @unless ($untukPenyedia)
        @include('analytics._grafik')
    @endunless
    <section class="panel gridtable" id="kategori" tabindex="-1">
        <div class="kepala">
            <h2>Kebutuhan terbuka per kategori</h2>
            @if ($untukPenyedia)
                <button type="button" id="cek-stok" aria-pressed="false" aria-controls="baris-kategori">
                    <svg class="ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 5h18l-7 8v6l-4 2v-8Z"/></svg>
                    Stok cocok <b>{{ $adaStok }}</b>
                </button>
            @else
                @include('analytics._bantuan', ['tujuan' => 'info-pasar'])
            @endif
        </div>
        <table>
            <thead>
                <tr>
                    <th scope="col">Kategori</th><th scope="col">Kebutuhan terbuka</th>
                    <th scope="col">Jumlah terbuka</th><th scope="col">Baru ({{ $hari }} hari)</th>
                    @if ($untukPenyedia)<th scope="col">Stokmu</th>@endif
                </tr>
            </thead>
            <tbody id="baris-kategori">
            @foreach ($daftar as $i => $baris)
                @php
                    $nama = $baris['kategori'];
                    $stok = $baris['punya_stok'] ?? false;
                    $jumlah = $satuan($baris['jumlah']);
                @endphp
                <tr @class(['available' => $stok, 'unavailable' => $untukPenyedia && !$stok])>
                    <th scope="row">
                        <button type="button" class="item" data-tujuan="kategori-{{ $i }}">
                            <span class="sampel"><img src="{{ $contohKain($nama) }}" alt="" loading="lazy"></span>
                            <span>{{ $nama }}</span>
                        </button>
                        <template id="kategori-{{ $i }}" data-judul="{{ $nama }}">
                            <img class="cut" src="{{ $contohKain($nama) }}" alt="">
                            <p><b>{{ $baris['terbuka'] }} kebutuhan terbuka</b>@if ($jumlah) dengan total {{ implode(' · ', $jumlah) }}@endif.</p>
                            <p>{{ $baris['baru'] }} kebutuhan baru tercatat dalam {{ $hari }} hari terakhir.</p>
                            @if ($untukPenyedia)
                                <p>{{ $stok ? 'Kamu punya stok untuk kategori ini.' : 'Belum ada stok aktif untuk kategori ini.' }}</p>
                            @endif
                        </template>
                    </th>
                    <td data-label="Kebutuhan terbuka">
                        <div class="openbar">
                            <span class="track" aria-hidden="true"><span class="woven" style="--isi:{{ round(100 * $baris['terbuka'] / $maksTerbuka, 2) }}%"></span></span>
                            <b>{{ $baris['terbuka'] }}</b>
                        </div>
                    </td>
                    <td data-label="Jumlah terbuka"><span>@foreach ($jumlah ?: ['–'] as $nilai)<span class="unit">{{ $nilai }}</span>@endforeach</span></td>
                    <td data-label="Baru ({{ $hari }} hari)">{{ $baris['baru'] }}</td>
                    @if ($untukPenyedia)
                        <td class="stock" data-label="Stokmu">
                            <span>
                                @if ($stok)
                                    <svg class="ico" aria-hidden="true" viewBox="0 0 24 24"><path d="m4 12 5 5L20 6"/></svg>Kamu punya stok
                                @else
                                    Belum ada stok
                                @endif
                            </span>
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
        @if ($untukPenyedia && !$adaStok)
            <p class="legenda" id="stok-kosong" role="status" hidden>Belum ada kategori yang cocok dengan stok aktifmu. Matikan filter untuk melihat semua kategori.</p>
        @endif
    </section>
    @if ($untukPenyedia)
        @include('analytics._grafik')
    @endif
@endif
<div class="bawah"><button class="jelaskan" type="button" data-tujuan="info-pasar">Cara membaca data</button></div>
