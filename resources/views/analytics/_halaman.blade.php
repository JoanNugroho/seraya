@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $hari = $demand['hari'];
    $contohKain = static function ($nama) use ($untukPenyedia) {
        $nama = mb_strtolower($nama);
        if (! $untukPenyedia && (str_contains($nama, 'denim') || str_contains($nama, 'jeans'))) {
            return asset('images/dashboard/denim-v58.webp');
        }
        $pola = ['denim' => 'kain-1', 'jeans' => 'kain-1', 'katun' => 'kain-3',
            'kanvas' => 'jenis-2', 'linen' => 'jenis-3', 'flanel' => 'jenis-1'];
        foreach ($pola as $kata => $gambar) {
            if (str_contains($nama, $kata)) {
                return asset('images/dashboard/'.$gambar.'.webp');
            }
        }
        return asset('images/dashboard/kain-'.(abs(crc32($nama)) % 5).'.webp');
    };
@endphp
<link rel="stylesheet" href="{{ asset('css/analitik-v56.css') }}">
@unless ($untukPenyedia)
    <link rel="stylesheet" href="{{ asset('css/analitik-v58.css') }}">
@endunless
<script defer src="{{ asset('js/analitik-v56.js') }}"></script>
<div class="laporan" data-analitik>
    <div class="atas">
        <a class="back" href="{{ route($untukPenyedia ? 'provider.dashboard' : 'admin.dashboard') }}">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m15 6-6 6 6 6"/></svg>Kembali ke dashboard
        </a>
    </div>
    <div class="mast">
        <div>
            @include('dashboard.judul', ['judul' => $untukPenyedia ? 'Kebutuhan pasar' : 'Analitik', 'denganBenang' => true])
            <p>{{ $untukPenyedia ? 'Temukan kebutuhan pengrajin yang sesuai dengan stokmu.' : 'Pantau kebutuhan kain, status pengadaan, dan pemanfaatan material.' }}</p>
        </div>
        @if ($untukPenyedia)
            <x-aksi-kain :href="route('provider.offers.create')"><span aria-hidden="true">＋</span> Tambah material</x-aksi-kain>
        @else
            <nav class="tabs" aria-label="Bagian analitik">
                <a href="#permintaan" aria-controls="bagian-permintaan" aria-current="page">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 20V9m7 11V4m7 16v-7" stroke-width="3"/></svg>Permintaan material
                </a>
                <a href="#dampak" aria-controls="bagian-dampak">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 3C15 6 4 3 4 14a7 7 0 0 0 12 4c4-4 4-7 4-15ZM3 21l11-11"/></svg>Dampak
                </a>
            </nav>
        @endif
    </div>
    <section id="bagian-permintaan" class="isi-laporan" aria-label="Permintaan material">
        @include($untukPenyedia ? 'analytics._pasar' : 'analytics._permintaan-admin')
    </section>
    @unless ($untukPenyedia)
        <section id="bagian-dampak" class="isi-laporan" aria-label="Dampak">
            @include('analytics._dampak')
        </section>
    @endunless
    <dialog id="detail" aria-labelledby="jdl">
        <div class="pop">
            <button id="tutup" type="button" aria-label="Tutup"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M6 18 18 6"/></svg></button>
            <h2 id="jdl"></h2>
            <div id="rincian"></div>
        </div>
    </dialog>
</div>
