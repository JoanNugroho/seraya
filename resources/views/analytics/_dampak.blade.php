{{--
    Ringkasan dampak seluruh SERAYA untuk admin. Perlu $ringkasan (ImpactService::platformSummary) dan $kosong.
    Tiap satuan: kain biru = jumlah diterima, kain teal di atasnya = bagian yang dimanfaatkan kembali.
    Admin tidak diberi tautan ke halaman detail permintaan pengrajin. Gaya di resources/css/kebutuhan-pasar.css.
--}}
@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $totalKonfirmasi = collect($ringkasan['per_satuan'])->sum('jumlah_item');
@endphp

<div class="pasar">
    <p class="pasar-catatan">
        Angka di halaman ini hanya berasal dari konfirmasi pengrajin: berapa yang <strong>diterima</strong> dan berapa yang <strong>dimanfaatkan kembali</strong>.
        Jumlah penawaran atau permintaan tidak ikut dihitung. Tiap satuan dihitung sendiri, tanpa konversi ke CO₂ atau rupiah.
    </p>

    @if ($ringkasan['per_satuan'] === [])
        <x-empty-state>{{ $kosong }}</x-empty-state>
    @else
        <section aria-labelledby="judul-total" class="pasar-bagian">
            <div class="pasar-kepala">
                <h3 id="judul-total">Total per satuan</h3>
                <ul class="pasar-legenda" aria-label="Arti warna kain">
                    <li><span class="pasar-contoh" aria-hidden="true"></span>Diterima</li>
                    <li><span class="pasar-contoh pasar-contoh-stok" aria-hidden="true"></span>Dimanfaatkan kembali</li>
                </ul>
            </div>
            <div class="dampak-satuan">
                @foreach ($ringkasan['per_satuan'] as $baris)
                    @php
                        $persen = $baris['diterima'] > 0 ? min(100, round(100 * $baris['dimanfaatkan'] / $baris['diterima'])) : 0;
                    @endphp
                    <section class="dampak-baris" aria-label="Satuan {{ $baris['satuan']->label() }}">
                        <h4 class="dampak-nama">{{ ucfirst($baris['satuan']->label()) }}</h4>
                        <dl class="dampak-angka">
                            <div><dt>Diterima</dt><dd>{{ $fmt($baris['diterima']) }} {{ $baris['satuan']->label() }}</dd></div>
                            <div><dt>Dimanfaatkan kembali</dt><dd>{{ $fmt($baris['dimanfaatkan']) }} {{ $baris['satuan']->label() }}</dd></div>
                            <div><dt>Jumlah konfirmasi</dt><dd>{{ $baris['jumlah_item'] }}</dd></div>
                        </dl>
                        <div class="dampak-kain" aria-hidden="true">
                            <span class="pasar-kain dampak-kain-terima" style="--isi: 100%"></span>
                            <span class="pasar-kain dampak-kain-pakai" style="--isi: {{ max(2, $persen) }}%"></span>
                        </div>
                        <p class="dampak-persen">{{ $persen }}% dari yang diterima dimanfaatkan kembali</p>
                    </section>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="judul-terbaru" class="pasar-bagian">
            <div class="pasar-kepala">
                <h3 id="judul-terbaru">Konfirmasi terbaru</h3>
                <p class="pasar-ket">{{ $totalKonfirmasi }} konfirmasi tercatat</p>
            </div>
            <table class="pasar-tabel dampak-tabel">
                <caption class="sr-only">Konfirmasi dampak terbaru</caption>
                <thead>
                    <tr>
                        <th scope="col">Material</th>
                        <th scope="col">Penyedia</th>
                        <th scope="col" class="pasar-kanan">Diterima</th>
                        <th scope="col" class="pasar-kanan">Dimanfaatkan kembali</th>
                        <th scope="col" class="pasar-kanan">Dikonfirmasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ringkasan['terbaru'] as $r)
                        <tr>
                            <th scope="row" data-label="Material">{{ $r->item->offer?->title ?? 'Material' }}</th>
                            <td data-label="Penyedia">{{ $r->item->provider->name }}</td>
                            <td data-label="Diterima" class="pasar-kanan">{{ $fmt($r->quantity_received) }} {{ $r->unit->label() }}</td>
                            <td data-label="Dimanfaatkan kembali" class="pasar-kanan">{{ $fmt($r->quantity_reused) }} {{ $r->unit->label() }}</td>
                            <td data-label="Dikonfirmasi" class="pasar-kanan"><time datetime="{{ $r->confirmed_at->toDateString() }}">{{ $r->confirmed_at->locale('id')->isoFormat('D MMM YYYY') }}</time></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif
</div>
