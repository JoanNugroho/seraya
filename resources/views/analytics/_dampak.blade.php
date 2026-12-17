@php
    $unitDampak = collect($ringkasan['per_satuan']);
    $totalKonfirmasi = $unitDampak->sum('jumlah_item');
    $angkaDampak = fn ($kunci) => $unitDampak->map(fn ($r) => $fmt($r[$kunci]).' '.$r['satuan']->label())->values()->all();
@endphp
@if ($unitDampak->isEmpty())
    <x-empty-state>Belum ada konfirmasi dari pengrajin. Angka dampak muncul setelah pengrajin mengonfirmasi penerimaan.</x-empty-state>
@else
    <div class="metrics">
        @include('analytics._angka', ['kartu' => [
            ['Kain diterima', $angkaDampak('diterima'), 'oleh pengrajin', 'dashboard/perca', 'terbaru'],
            ['Dipakai kembali', $angkaDampak('dimanfaatkan'), 'dari kain yang diterima', 'rol/toska', 'terbaru'],
            ['Konfirmasi', [(string) $totalKonfirmasi], 'laporan pengrajin', 'dashboard/gulung', 'terbaru'],
        ]])
    </div>
    <section class="panel impact">
        <div class="kepala">
            <h2>Pemanfaatan kain</h2>
            @include('analytics._bantuan', ['tujuan' => 'info-dampak'])
        </div>
        <template id="info-dampak" data-judul="Cara membaca dampak">
            <p>Angka berasal dari konfirmasi pengrajin. Persentase menunjukkan bagian kain yang dimanfaatkan kembali dari jumlah yang diterima.</p>
            <p>Setiap satuan dihitung terpisah. Kartu menampilkan seluruh konfirmasi, sedangkan tabel berisi konfirmasi terbaru.</p>
        </template>
        @foreach ($unitDampak as $item)
            @php
                $unit = $item['satuan']->label();
                $persen = $item['diterima'] > 0 ? min(100, round(100 * $item['dimanfaatkan'] / $item['diterima'])) : 0;
            @endphp
            <div class="impact-line">
                <div class="impact-n"><b>{{ $persen }}%</b><span>dimanfaatkan kembali</span></div>
                <div class="meter-area">
                    <div class="measure" role="meter" aria-label="Persentase pemanfaatan dalam {{ $unit }}" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="woven" style="--isi:{{ $persen }}%"></div>
                    </div>
                    <div class="marks">
                        <span>0</span>
                        <b>{{ $fmt($item['dimanfaatkan']) }} {{ $unit }} dari {{ $fmt($item['diterima']) }} {{ $unit }}</b>
                        <span>{{ $fmt($item['diterima']) }} {{ $unit }}</span>
                    </div>
                    @if ($unitDampak->count() > 1)
                        <p class="periode">{{ $item['jumlah_item'] }} konfirmasi</p>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
    <section class="panel gridtable recent" id="terbaru" tabindex="-1">
        <div class="kepala">
            <h2>Konfirmasi terbaru</h2>
            <span class="periode">{{ count($ringkasan['terbaru']) }} dari {{ $totalKonfirmasi }} konfirmasi</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th scope="col">Material</th><th scope="col">Penyedia</th><th scope="col">Diterima</th>
                    <th scope="col">Dimanfaatkan kembali</th><th scope="col">Dikonfirmasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ringkasan['terbaru'] as $r)
                    @php
                        $penyedia = $r->item->provider;
                        $offer = $r->item->offer;
                        $nama = $offer?->title ?? 'Material';
                        if ($offer && $penyedia && str_ends_with($penyedia->email, '@contoh.seraya.test')) {
                            $nama = App\Support\TampilanPenyedia::material($offer, $penyedia)->judul;
                        }
                    @endphp
                    <tr>
                        <th scope="row">
                            <div class="item"><span class="mini"><img alt="" loading="lazy" src="{{ $contohKain($nama) }}"></span><span>{{ $nama }}</span></div>
                        </th>
                        <td data-label="Penyedia">{{ $penyedia ? App\Support\TampilanPenyedia::nama($penyedia) : '—' }}</td>
                        <td data-label="Diterima">{{ $fmt($r->quantity_received) }} {{ $r->unit->label() }}</td>
                        <td data-label="Dimanfaatkan kembali">{{ $fmt($r->quantity_reused) }} {{ $r->unit->label() }}</td>
                        <td data-label="Dikonfirmasi"><time datetime="{{ $r->confirmed_at->toDateString() }}">{{ $r->confirmed_at->locale('id')->isoFormat('D MMM YYYY') }}</time></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endif
