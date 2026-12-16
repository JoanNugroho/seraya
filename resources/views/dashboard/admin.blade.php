<link rel="stylesheet" href="{{ asset('css/studio-v25.css') }}">
<link rel="stylesheet" href="{{ asset('css/label-admin-v41.css') }}">
<header class="kepala-admin">
    <div>
        <p class="cap-peran"><b>Administrator</b> <time datetime="{{ today()->toDateString() }}">{{ $tanggal }}</time></p>
        @include('dashboard.judul', ['judul' => 'Ringkasan platform'])
    </div>
    <div class="aksi-admin">
        <a class="buka-rincian" href="#rincian"><x-ikon nama="clipboard" /> Lihat rincian
            <svg class="kelim-aksi" aria-hidden="true" focusable="false"><rect width="100%" height="100%" rx="3"/></svg>
        </a>
        <a class="db-action" href="{{ route('admin.categories.index') }}"><x-ikon nama="tag" /> Kelola kategori
            <svg class="kelim-aksi" aria-hidden="true" focusable="false"><rect width="100%" height="100%" rx="3"/></svg>
        </a>
    </div>
</header>
<div class="buku-admin buku-ringkas">
    @include('dashboard.metrics')
    <section @class(['antri-admin', 'ada-aduan' => $reportsOpen])>
        <div class="db-heading">
            <h2><x-ikon nama="flag" /> Laporan terbuka <b>{{ $reportsOpen }}</b></h2>
            <a href="{{ $target }}">{{ $reportsOpen ? 'Tinjau laporan' : 'Lihat semua' }} <x-ikon nama="panah" /></a>
        </div>
        @forelse ($reports as $report)
            <a class="lapor-admin" href="{{ route('admin.reports.show', $report) }}">
                <span>{{ $report->offer?->title ?? 'Penawaran' }}<small>{{ $report->reason }}</small></span>
                <time datetime="{{ $report->created_at?->toDateString() }}">{{ $report->created_at?->locale('id')->isoFormat('D MMM') }}</time>
                <x-ikon nama="panah" />
            </a>
        @empty
            <div class="lapor-tenang">
                <div>
                    <strong>Tidak ada laporan terbuka</strong>
                    <a href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">Riwayat penanganan <x-ikon nama="panah" /></a>
                </div>
                <img src="{{ asset('images/dashboard/perca.webp') }}" alt="" width="900" height="600">
            </div>
        @endforelse
        @if ($reports->isNotEmpty())
            <a class="riwayat-admin" href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">Riwayat penanganan <x-ikon nama="panah" /></a>
        @endif
    </section>
    <section class="daftar-admin db-list">
        <div class="db-heading">
            <h2>{{ $listTitle }} <b>{{ array_sum($statuses) }} total</b></h2>
            <a href="{{ $listUrl }}">Kelola pengguna <x-ikon nama="panah" /></a>
        </div>
        <nav aria-label="Pengguna menurut peran" class="peran-admin">
            @foreach ($statuses as $label => $count)
                <a href="{{ $links[$label] }}">{{ $label }} <b>{{ $count }}</b></a>
            @endforeach
        </nav>
        @yield('rows')
        <div @class(['kaki-admin', 'peringatan-akun border-merah! bg-red-50!' => $summary['pengguna_nonaktif'] > 0])>
            <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}">Akun nonaktif ({{ $summary['pengguna_nonaktif'] }}) <x-ikon nama="panah" /></a>
        </div>
    </section>
    <div class="rak-admin">
        @include('dashboard.material')
        <p><span>{{ $summary['penawaran_aktif'] }}</span> material tersedia di katalog</p>
    </div>
    <details open class="db-details analisis-admin" id="rincian">
        <summary>
            <x-ikon nama="clipboard" />
            <span>Rincian kebutuhan dan pengadaan</span>
            <span class="lipat"> <x-ikon nama="panah" /></span>
        </summary>
        <div class="db-breakdown">@yield('more')</div>
    </details>
</div>

<style>
    .db .arus-admin .minggu-admin ol {margin-top:.75rem;gap:0;width:100%}
    .db .minggu-admin ol li {
        min-width:0;padding:2.15rem 0 .35rem;border-radius:.75rem;
        touch-action:manipulation;font-variant-numeric:tabular-nums;
    }
    .db .minggu-admin ol li div {height:clamp(5.8rem,7.8vw,7.25rem);gap:.2rem}
    .db .minggu-admin ol li b {font-size:1.06rem;line-height:1.25;flex:none}
    .db .minggu-admin ol li time {font-size:clamp(.8rem,1.15vw,1rem);font-weight:650}
    .db .minggu-admin ol li i {width:69%;max-width:2.4rem;min-height:4px;border-radius:7px 7px 2px 2px}
    .db .lapor-tenang img {pointer-events:auto;touch-action:manipulation;transform-origin:50% 80%;user-select:none}
    .db .minggu-admin li.disorot {background:color-mix(in srgb,currentColor 9%,transparent)}
    @media (prefers-reduced-motion:no-preference) {
        .db .minggu-admin li {transition:background-color .16s}
        .db .minggu-admin li.disorot i {animation:jahit-hari .55s ease-out}
        .db .minggu-admin li.disorot b {animation:angka-hari .55s ease-out}
        .db .lapor-tenang img.disorot {animation:angkat-perca .74s ease-in-out}
    }
    @keyframes jahit-hari {
        35% {translate:0 -4px;scale:1.12 1;filter:brightness(1.18)}
    }
    @keyframes angka-hari {35% {translate:0 -6px;scale:1.16}}
    @keyframes angkat-perca {
        28% {translate:0 -7px;rotate:-3deg;scale:1.045}
        60% {translate:0 -3px;rotate:2deg}
        83% {translate:0 -1px;rotate:-.7deg}
    }
/* Panel admin mengikuti satu kisi dari atas sampai bawah. */
body.dasbor .db .kepala-admin {margin:0 0 .45rem}
body.dasbor .db .kepala-admin h1 {font-size:clamp(1.8rem,3.35vw,3rem);line-height:1.14}
.db .buku-admin.buku-ringkas {
    display:grid;grid-template-columns:minmax(0,1fr);gap:1.25rem;align-items:stretch;
    --ruang:clamp(1rem,1.8vw,1.6rem);
}
.db .buku-admin.buku-ringkas > :is(.arus-admin,.antri-admin,.daftar-admin,.rak-admin) {
    grid-column:auto;grid-row:auto;order:0;margin:0;padding:var(--ruang);border-radius:1.25rem;min-width:0;
}
.db .buku-admin.buku-ringkas .arus-admin {
    display:grid;grid-template-columns:minmax(0,1fr);position:relative;gap:1.2rem;
    background:linear-gradient(110deg,#153e4b,#225866);color:white;
    outline:1px dashed #a4d5d788;outline-offset:-8px;
}
.db .buku-admin.buku-ringkas .arus-admin > section {
    background:transparent;outline:0;padding:0;color:white;border:0;border-radius:0;min-width:0;
}
.db .buku-admin .arus-admin .jumlah-admin {display:flex;flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
.db .buku-admin .arus-admin .jumlah-admin strong {margin:0;font-size:2.5rem}
.db .buku-admin .arus-admin .sulaman {display:none}
.db .buku-admin .arus-admin .minggu-admin {display:grid;grid-template-columns:1fr auto;gap:.3rem;align-items:center;border-top:1px dashed #ffffff40;padding-top:1rem}
.db .buku-admin .arus-admin .minggu-admin ol {grid-column:1/-1;margin-top:0}
.db .buku-admin .arus-admin h2 {color:white;font-size:1.22rem}
.db .buku-admin .minggu-admin :is(span,time) {color:#dbf1ef}
.db .buku-admin .minggu-admin li i {background:#95dbd2}
.db .buku-admin .minggu-admin li:last-child i {background:#ffd18a}
.db .buku-admin .minggu-admin li:last-child time {color:#ffd18a}
.db .buku-admin .antri-admin .lapor-tenang img {width:43%;max-height:8rem}
.db .buku-admin :is(.daftar-admin,.rak-admin) {display:flex;flex-direction:column}
.db .buku-admin :is(.kaki-admin,.rak-admin > p) {margin-top:auto;padding:1rem 0 0;border-top:1px dashed #c8dada}
.db .buku-admin .rak-admin .db-gallery {margin:0 0 1rem}
.db .buku-admin .daftar-admin .peran-admin {margin-bottom:.5rem;gap:.35rem;flex-wrap:wrap}
.db .buku-admin .daftar-admin .db-row:last-of-type {margin-bottom:1rem}
body.dasbor .db .buku-admin #rincian {padding:0;margin:0;order:0;border-color:#d0e1df}
.db .buku-admin #rincian summary {
    background:#e2f1ef;color:#184e57;outline:none;border-radius:0;
    padding:.85rem var(--ruang);font-size:1.19rem;
}
.db .buku-admin #rincian summary:hover {background:#d3eae7}
.db .buku-admin #rincian summary:focus-visible {outline:2px solid #196861;outline-offset:-4px}
.db .buku-admin #rincian summary :is(svg,.lipat) {color:#196065}
.db .buku-admin #rincian .db-breakdown {padding:1rem var(--ruang);gap:1.25rem;border:0;grid-template-columns:minmax(0,1fr)}
.db #rincian .db-breakdown section+section {border:0;padding:0}
.db #rincian .db-heading {margin:0 0 .45rem}
.db #rincian .db-category {font-size:.94rem;padding:.45rem 0}
.db #rincian .db-progress {margin:.3rem 0;font-size:.92rem}
@media(min-width:40rem) {
    .db .buku-admin.buku-ringkas .arus-admin {grid-template-columns:minmax(0,1fr) minmax(0,1.9fr)}
    .db .buku-admin .arus-admin .jumlah-admin {flex-direction:column;align-items:flex-start;justify-content:center;gap:.75rem}
    .db .buku-admin .arus-admin .jumlah-admin strong {font-size:3.6rem}
    .db .buku-admin .arus-admin .sulaman {display:block}
    .db .buku-admin.buku-ringkas .arus-admin .minggu-admin {border:0;border-left:1px dashed #ffffff40;padding:0 0 0 1.1rem}
}
@media(min-width:64rem) {
    .db .buku-admin.buku-ringkas {grid-template-columns:minmax(0,1.28fr) minmax(0,1fr)}
    .db .buku-admin #rincian .db-breakdown {grid-template-columns:minmax(0,1.28fr) minmax(0,1fr)}
    .db #rincian .db-breakdown section+section {border-left:1px dashed #c0d6d5;padding-left:var(--ruang)}

}
@media(max-width:39.99rem) {
    .db .buku-admin.buku-ringkas .arus-admin {padding:1.25rem;gap:.6rem}
    .db .buku-admin .arus-admin .minggu-admin span {font-size:.8rem}
    .db .buku-admin .arus-admin h2 {font-size:1.06rem}
    .db .buku-admin #rincian .lipat::before {content:none}
}
@media(min-width:40rem) {
    .db .buku-admin.buku-ringkas .daftar-admin a.db-row {grid-template-columns:minmax(0,1fr) auto auto 1rem}
    .db .buku-admin.buku-ringkas .daftar-admin a.db-row time {grid-area:auto}
    .db .buku-admin .daftar-admin a.db-row .db-pill {min-width:4.3rem}
    .db .buku-admin .daftar-admin .db-person b {display:grid}
}
@media(min-width:40rem) and (max-width:63.99rem) {
    .db .buku-admin #rincian .db-breakdown {grid-template-columns:repeat(2,minmax(0,1fr))}
    body.dasbor .db .buku-admin .rak-admin .db-cards {grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
}
@media(max-width:39.99rem) {
    .db .buku-admin .arus-admin .jumlah-admin h2 {order:-1}
    .db .buku-admin .arus-admin .jumlah-admin strong {order:0;font-size:2rem}
    .db .buku-admin .arus-admin .jumlah-admin a {order:1}
    body.dasbor .db .buku-admin .daftar-admin a.db-row {padding:.55rem;row-gap:.15rem}
    .db .buku-admin .daftar-admin .db-row time {font-size:.8rem}
    .db .buku-admin .daftar-admin .db-row :is(.db-pill,svg) {grid-row:1/3}
    .db .buku-admin .daftar-admin .db-row .db-pill {grid-column:2}
    .db .buku-admin .daftar-admin .db-row svg {grid-column:3}
}
</style>
<script>
    document.querySelector('.buka-rincian').addEventListener('click', () => {
        document.getElementById('rincian').open = true;
    });

    // Buat satu garis jahitan saat tautan pertama kali dipakai, termasuk hasil paginasi.
    const bukuAdmin = document.querySelector('.buku-admin');
    function siapkanJahitan(event) {
        const kartu = event.target.closest('a.db-row, a.db-item, .peran-admin a, a.lapor-admin');
        if (!kartu || kartu.querySelector('.jahitan-admin')) return;
        const ns = 'http://www.w3.org/2000/svg';
        const garis = document.createElementNS(ns, 'svg');
        garis.classList.add('jahitan-admin');
        garis.setAttribute('aria-hidden','true');
        const bingkai = document.createElementNS(ns, 'rect');
        bingkai.setAttribute('width','100%');
        bingkai.setAttribute('height','100%');
        bingkai.setAttribute('rx','12');
        garis.append(bingkai);
        kartu.append(garis);
    }
    for (const jenis of ['pointerover','pointerdown','focusin']) {
        bukuAdmin.addEventListener(jenis, siapkanJahitan);
    }

    document.querySelectorAll('.buku-admin .minggu-admin li, .buku-admin .lapor-tenang img').forEach(item => {
        let timer;
        function sorot() {
            if (item.matches('li')) {
                item.parentElement.querySelector('li.disorot')?.classList.remove('disorot');
            }
            item.classList.add('disorot');
            clearTimeout(timer);
            timer = setTimeout(() => item.classList.remove('disorot'), 760);
        }
        item.addEventListener('pointerenter', event => {
            if (event.pointerType === 'mouse') sorot();
        });
        item.addEventListener('pointerleave', event => {
            if (event.pointerType === 'mouse' && item.matches('li')) item.classList.remove('disorot');
        });
        item.addEventListener('pointerdown', sorot, {passive:true});
    });
</script>
