@php
    $peringkat = $demand['paling_dicari'];
    $maksDicari = max(1, collect($peringkat)->max('jumlah') ?? 0);
    $status = $demand['permintaan_per_status'];
    $total = array_sum($status);
    $warna = [
        'pending' => '#edb655', 'partially_accepted' => '#6ab5b1',
        'accepted' => $untukPenyedia ? '#195e50' : '#205665',
        'rejected' => '#d56b58', 'cancelled' => '#a1aeb9',
    ];
    $awalSegmen = 0;
    $indeks = $daftar->pluck('kategori')->flip();
@endphp
<div class="graphs">
    <section @class(['panel ranking', 'solo' => count($peringkat) === 1])>
        <div class="kepala">
            <h2>Paling sering dicari</h2>
            @include('analytics._periode')
        </div>
        @if (count($peringkat) === 1)
            @php $nama = $peringkat[0]['kategori']; @endphp
            <button type="button" class="solo-row" data-tujuan="kategori-{{ $indeks[$nama] }}">
                <span class="sampel"><img alt="" src="{{ $contohKain($nama) }}"></span>
                <span>{{ $nama }}</span><b>{{ $peringkat[0]['jumlah'] }} kebutuhan baru</b>
            </button>
            <div class="solo-bar track"><span class="woven" style="--isi:100%"></span></div>
            <p class="legenda">Semua kebutuhan baru dalam {{ $hari }} hari terakhir ada di kategori ini.</p>
        @elseif ($peringkat)
            <div class="ranking-list">
                @foreach ($peringkat as $i => $r)
                    <button type="button" class="rank" data-tujuan="kategori-{{ $indeks[$r['kategori']] }}">
                        <span class="rank-label">{{ $r['kategori'] }}</span>
                        <span class="track"><span class="woven" style="--isi:{{ round($r['jumlah'] * 100 / $maksDicari, 2) }}%;--delay:{{ $i * 65 }}ms"></span></span>
                        <b>{{ $r['jumlah'] }}</b>
                    </button>
                @endforeach
            </div>
            <p class="legenda">Jumlah kebutuhan baru per kategori</p>
        @else
            <p class="legenda">Belum ada kebutuhan baru dalam {{ $hari }} hari terakhir.</p>
        @endif
    </section>
    <section class="panel pengadaan">
        <div class="kepala">
            <h2>Permintaan pengadaan</h2>
            @include('analytics._periode')
        </div>
        <div class="pie-wrap">
            <div class="pie">
                <svg class="ring" width="210" height="210" viewBox="0 0 220 220" aria-hidden="true" fill="none">
                    @if (!$total)
                        <circle cx="110" cy="110" r="87" stroke="#e4eeee" stroke-width="31"/>
                    @endif
                    @foreach ($status as $kode => $n)
                        @continue(!$n)
                        @php
                            $bagian = 100 * $n / $total;
                            $celah = $n === $total ? 0 : min(.56, $bagian * .15);
                        @endphp
                        <circle data-wedge="{{ $kode }}" cx="110" cy="110" r="87" pathLength="100" stroke="{{ $warna[$kode] }}" stroke-width="31"
                            stroke-dasharray="{{ $bagian - $celah }} {{ 100 - $bagian + $celah }}" stroke-dashoffset="{{ -$awalSegmen - $celah / 2 }}"/>
                        @php $awalSegmen += $bagian; @endphp
                    @endforeach
                    <circle cx="110" cy="110" r="96" stroke="#ffffffaa" stroke-width="1.4" stroke-dasharray="4 4" pointer-events="none"/>
                </svg>
                <div class="middle" aria-live="polite"><b>{{ $total }}</b><span>permintaan</span></div>
            </div>
            <div class="status-list">
                @foreach ($status as $kode => $n)
                    <button type="button" class="status" aria-pressed="false" data-status="{{ $kode }}" @disabled(!$total)
                        data-persen="{{ round(100 * $n / max(1, $total)) }}" style="--tone:{{ $warna[$kode] }}">
                        <i aria-hidden="true"></i><span>{{ App\Enums\ProcurementStatus::from($kode)->label() }}</span><b>{{ $n }}</b>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
</div>
