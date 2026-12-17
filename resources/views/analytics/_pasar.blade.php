{{--
    Ringkasan permintaan material. Perlu $demand (lihat DemandIntelligenceService::summary).
    $untukPenyedia (bawaan false) menambah kolom dan angka stok penyedia; $judul = tingkat judul bagian (h2/h3).
    Tiap kategori digambar sebagai potongan kain: panjangnya sebanding dengan jumlah kebutuhan terbuka,
    warnanya teal kalau penyedia punya stok di kategori itu. Gaya di resources/css/kebutuhan-pasar.css.
--}}
@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $daftarSatuan = fn (array $jumlah) => collect($jumlah)->map(fn ($v, $k) => $fmt($v).' '.App\Enums\Unit::from($k)->label())->values()->all();
    $maksTerbuka = max(1, collect($demand['per_kategori'])->max('terbuka') ?? 0);
    $maksDicari = max(1, collect($demand['paling_dicari'])->max('jumlah') ?? 0);
    $totalPermintaan = array_sum($demand['permintaan_per_status']);
    $belum = $demand['belum_terpenuhi'];
    $hari = $demand['hari'];
    $untukPenyedia = $untukPenyedia ?? false;
    $judul = $judul ?? 'h2';
    $adaStok = collect($demand['per_kategori'])->where('punya_stok', true)->count();
    $nadaStatus = [
        'pending' => 'menunggu', 'partially_accepted' => 'sebagian', 'accepted' => 'diterima',
        'rejected' => 'ditolak', 'cancelled' => 'batal',
    ];
@endphp

<div class="pasar">
    <p class="pasar-catatan">
        Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.
        Tiap satuan dihitung sendiri, tanpa konversi. Kebutuhan baru dan permintaan dihitung dari {{ $hari }} hari terakhir.
    </p>

    @if ($demand['per_kategori'] === [])
        <x-empty-state>Belum ada kebutuhan yang tercatat di SERAYA.</x-empty-state>
    @else
        <section aria-labelledby="judul-belum" class="pasar-ringkas">
            <{{ $judul }} id="judul-belum" class="sr-only">Belum terpenuhi</{{ $judul }}>
            <div class="pasar-angka pasar-angka-utama">
                <p class="pasar-label">Belum terpenuhi</p>
                <p class="pasar-besar">{{ $belum['jumlah'] }}</p>
                <p class="pasar-ket">kebutuhan terbuka belum punya permintaan yang diterima penyedia.</p>
            </div>
            <div class="pasar-angka">
                <p class="pasar-label">Sisa yang masih dicari</p>
                @if ($belum['sisa'] !== [])
                    <ul class="pasar-satuan pasar-satuan-besar">
                        @foreach ($daftarSatuan($belum['sisa']) as $teks)
                            <li>{{ $teks }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="pasar-ket">Tidak ada sisa.</p>
                @endif
            </div>
            @if ($untukPenyedia)
                <div class="pasar-angka">
                    <p class="pasar-label">Cocok dengan stokmu</p>
                    <p class="pasar-besar">{{ $adaStok }}<span class="pasar-dari"> dari {{ count($demand['per_kategori']) }}</span></p>
                    <p class="pasar-ket">kategori yang sedang dicari, kamu punya stoknya.</p>
                </div>
            @else
                <div class="pasar-angka">
                    <p class="pasar-label">Kategori dicari</p>
                    <p class="pasar-besar">{{ count($demand['per_kategori']) }}</p>
                    <p class="pasar-ket">kategori punya kebutuhan terbuka atau baru dalam {{ $hari }} hari terakhir.</p>
                </div>
            @endif
        </section>

        <section aria-labelledby="judul-kategori" class="pasar-bagian">
            <div class="pasar-kepala">
                <{{ $judul }} id="judul-kategori">Kebutuhan terbuka per kategori</{{ $judul }}>
                @if ($untukPenyedia)
                    <ul class="pasar-legenda" aria-label="Arti warna kain">
                        <li><span class="pasar-contoh pasar-contoh-stok" aria-hidden="true"></span>Kamu punya stok</li>
                        <li><span class="pasar-contoh" aria-hidden="true"></span>Belum ada stok</li>
                    </ul>
                @endif
            </div>
            <table @class(['pasar-tabel', 'pasar-tabel-stok' => $untukPenyedia])>
                <caption class="sr-only">Kebutuhan terbuka per kategori material</caption>
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Kebutuhan terbuka</th>
                        <th scope="col">Jumlah terbuka</th>
                        <th scope="col" class="pasar-kanan">Baru ({{ $hari }} hari)</th>
                        @if ($untukPenyedia)<th scope="col">Stokmu</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demand['per_kategori'] as $baris)
                        <tr @class(['punya-stok' => $baris['punya_stok'] ?? false])>
                            <th scope="row" data-label="Kategori">{{ $baris['kategori'] }}</th>
                            <td data-label="Kebutuhan terbuka">
                                <span class="pasar-kain-baris">
                                    <span class="pasar-trek" aria-hidden="true"><span class="pasar-kain" style="--isi: {{ max(4, round(100 * $baris['terbuka'] / $maksTerbuka)) }}%"></span></span>
                                    <b>{{ $baris['terbuka'] }}</b>
                                </span>
                            </td>
                            <td data-label="Jumlah terbuka">
                                @if ($baris['jumlah'] !== [])
                                    <ul class="pasar-satuan">
                                        @foreach ($daftarSatuan($baris['jumlah']) as $teks)
                                            <li>{{ $teks }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="pasar-redup">-</span>
                                @endif
                            </td>
                            <td data-label="Baru ({{ $hari }} hari)" class="pasar-kanan">{{ $baris['baru'] }}</td>
                            @if ($untukPenyedia)
                            <td data-label="Stokmu">
                                @if ($baris['punya_stok'])
                                    <span class="pasar-label-stok">
                                        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2.5 6.5 2.5 2.5 4.5-5"/></svg>
                                        Kamu punya stok
                                    </span>
                                @else
                                    <span class="pasar-redup">Belum ada stok</span>
                                @endif
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <div class="pasar-dua">
            <section aria-labelledby="judul-dicari" class="pasar-bagian">
                <div class="pasar-kepala">
                    <{{ $judul }} id="judul-dicari">Paling sering dicari</{{ $judul }}>
                    <p class="pasar-ket">Kebutuhan baru, {{ $hari }} hari terakhir</p>
                </div>
                @if ($demand['paling_dicari'] !== [])
                    <ol class="pasar-peringkat">
                        @foreach ($demand['paling_dicari'] as $baris)
                            <li>
                                <span class="pasar-nomor" aria-hidden="true">{{ $loop->iteration }}</span>
                                <span class="pasar-nama">{{ $baris['kategori'] }}</span>
                                <span class="pasar-nilai">{{ $baris['jumlah'] }} kebutuhan</span>
                                <span class="pasar-kain pasar-kain-tipis" style="--isi: {{ max(4, round(100 * $baris['jumlah'] / $maksDicari)) }}%" aria-hidden="true"></span>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="pasar-ket">Belum ada kebutuhan baru dalam {{ $hari }} hari terakhir.</p>
                @endif
            </section>

            <section aria-labelledby="judul-status" class="pasar-bagian">
                <div class="pasar-kepala">
                    <{{ $judul }} id="judul-status">Permintaan pengadaan</{{ $judul }}>
                    <p class="pasar-ket">{{ $totalPermintaan }} permintaan dalam {{ $hari }} hari terakhir.</p>
                </div>
                @if ($totalPermintaan > 0)
                    <div class="pasar-pita" aria-hidden="true">
                        @foreach ($demand['permintaan_per_status'] as $status => $jumlah)
                            @if ($jumlah > 0)
                                <span class="pasar-pita-{{ $nadaStatus[$status] ?? 'menunggu' }}" style="flex-grow: {{ $jumlah }}"></span>
                            @endif
                        @endforeach
                    </div>
                @endif
                <dl class="pasar-status">
                    @foreach ($demand['permintaan_per_status'] as $status => $jumlah)
                        <div>
                            <dt><span class="pasar-contoh pasar-pita-{{ $nadaStatus[$status] ?? 'menunggu' }}" aria-hidden="true"></span>{{ App\Enums\ProcurementStatus::from($status)->label() }}</dt>
                            <dd>{{ $jumlah }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>
    @endif
</div>
