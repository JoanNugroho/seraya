@php
    $peringkat = $demand['paling_dicari'];
    $maksDicari = max(1, collect($peringkat)->max('jumlah') ?? 0);
    $status = $demand['permintaan_per_status'];
    $total = array_sum($status);
    $warna = [
        'pending' => '#edb655', 'partially_accepted' => $untukPenyedia ? '#6ab5b1' : '#46a29f',
        'accepted' => $untukPenyedia ? '#195e50' : '#205665',
        'rejected' => '#d56b58', 'cancelled' => '#a1aeb9',
    ];
    $awalSegmen = 0;
    $indeks = $daftar->pluck('kategori')->flip();
@endphp
<div class="graphs">
    <section @class(['panel ranking', 'solo' => $untukPenyedia && count($peringkat) === 1, 'featured' => ! $untukPenyedia && count($peringkat) === 1])>
        <div class="kepala">
            <h2>Paling sering dicari</h2>
            @include('analytics._periode')
        </div>
        @if (! $untukPenyedia && count($peringkat) === 1)
            @php $nama = $peringkat[0]['kategori']; @endphp
            <button class="kain-utama" type="button" data-tujuan="kategori-{{ $indeks[$nama] }}">
                <span class="album">
                    <svg class="alur" viewBox="0 0 280 200" aria-hidden="true"><path d="M-9 94C10 103 35 93 40 67S8 39 17 68Q29 96 110 103C229 92 258 129 247 164C238 199 201 184 222 164S268 154 294 124" fill="none" stroke="#42758a" stroke-width="1.4" stroke-dasharray="5 5"/><path fill="#d68731" d="M235 9q1 15 14 16-13 1-14 16-2-15-14-16 12-1 14-16"/><path fill="#31798a" d="M256 30q1 9 9 10-8 1-9 10-1-9-9-10 8-1 9-10"/></svg>
                    <img src="{{ $contohKain($nama) }}" alt="">
                </span>
                <span class="tentang">
                    <span class="nama-denim">{{ $nama }}</span>
                    <span class="fraksi"><b>{{ $peringkat[0]['jumlah'] }} dari {{ $daftar->sum('baru') }}</b> kebutuhan baru</span>
                    <span class="angka-baru"><span class="bar"><i></i></span><b>100%</b></span>
                    <span class="jelajah">Lihat rincian <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></span>
                </span>
            </button>
        @elseif (count($peringkat) === 1)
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
                    @unless ($untukPenyedia)
                        <circle cx="110" cy="110" r="78" stroke="#ffffffae" stroke-width="1.4" stroke-dasharray="4 4" pointer-events="none"/>
                    @endunless
                </svg>
                <div class="middle" aria-live="polite"><b>{{ $total }}</b><span>permintaan</span></div>
            </div>
            <div class="status-list">
                @foreach ($status as $kode => $n)
                    <button type="button" class="status" @if ($n && ! $untukPenyedia) data-terisi @endif aria-pressed="false" data-status="{{ $kode }}" @disabled(!$total)
                        data-persen="{{ round(100 * $n / max(1, $total)) }}" style="--tone:{{ $warna[$kode] }}">
                        <i aria-hidden="true"></i><span>{{ App\Enums\ProcurementStatus::from($kode)->label() }}</span><b>{{ $n }}</b>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
</div>
