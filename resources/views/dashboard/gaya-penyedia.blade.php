@verbatim
<style>
.dasbor .db .meja-jahit .db-heading { margin:0 0 1.25rem; gap:.4rem .85rem }
.dasbor .db .meja-jahit .db-heading a,.db .tindak-pesan a {
    display:inline-flex; align-items:center; gap:.3rem; min-height:2.25rem;
    font-size:1rem; color:#186952; font-weight:650;
}
.meja-jahit .db-heading svg,.meja-jahit .tindak-pesan svg { width:1rem; height:1rem; flex:none }
/* Tinggi benang pada kelos menunjukkan jumlah permintaan. */
.pekan-jahit { display:flex; flex-direction:column; justify-content:center }
.pekan-jahit p { margin-top:.35rem; color:#526e63; font-size:1rem }
.pekan-jahit ol { margin-top:1rem; display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:.45rem }
.pekan-jahit li { display:grid; gap:.42rem; justify-items:center; font-size:.93rem }
.pekan-jahit time { color:#50685c; font-weight:550 }
.pekan-jahit li:last-child :is(time,b) { color:#a24328; font-weight:700 }
.pekan-jahit li span {
    width:min(68%,1.55rem); height:3.9rem; position:relative; display:flex; align-items:end;
    background:linear-gradient(90deg,#e5ece6,#f3f5ee,#e5ece6); margin:.17rem 0;
}
.pekan-jahit li span::before,.pekan-jahit li span::after {
    content:""; height:.3rem; background:#c8d6cb; border-radius:1rem;
    position:absolute; left:-14%; right:-14%; top:-.23rem;
}
.pekan-jahit li span::after { bottom:-.23rem; top:auto }
.pekan-jahit i {
    width:100%; background:repeating-linear-gradient(-6deg,#ffffff33 0 1px,transparent 1px 4px),#217368;
}
.pekan-jahit li:last-child i { background-color:#c55833 }
.pekan-jahit li:last-child span::before,.pekan-jahit li:last-child span::after { background:#bf8850 }

/* Kain status dengan kancing empat lubang. */
.perca-status { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.95rem }
.perca-status:has(div:nth-child(4)) { grid-template-columns:repeat(4,minmax(0,1fr)) }
.perca-status div {
    --warna:#895019; --latar:#ffe6ae; --kancing:#cc7824;
    padding:1.12rem 1.22rem; display:flex; flex-direction:column-reverse; gap:.28rem;
    color:var(--warna); background:repeating-linear-gradient(-50deg,#fff2 0 1px,transparent 1px 4px),var(--latar);
    border-radius:1.05rem; position:relative;
    outline:1px dashed color-mix(in srgb,var(--warna) 52%,transparent); outline-offset:-6px;
}
.perca-status div:nth-child(2) { --warna:#155849; --latar:#ceebd9; --kancing:#257766 }
.perca-status div:nth-child(3) { --warna:#963e33; --latar:#ffdbce; --kancing:#c25b4a }
.perca-status div:nth-child(4) { --warna:#535768; --latar:#e7e6ee; --kancing:#727587 }
.perca-status div::after {
    content:""; position:absolute; top:1rem; right:1rem; width:1.13rem; aspect-ratio:1;
    border-radius:50%;
    background:radial-gradient(circle at 36% 36%,var(--latar) 0 7%,transparent 10%),
        radial-gradient(circle at 64% 36%,var(--latar) 0 7%,transparent 10%),
        radial-gradient(circle at 36% 64%,var(--latar) 0 7%,transparent 10%),
        radial-gradient(circle at 64% 64%,var(--latar) 0 7%,transparent 10%),var(--kancing);
    box-shadow:inset 0 0 0 1px #0002,inset 0 0 0 3px #fff3,0 1px 2px #0002; transform:rotate(17deg);
}
.perca-status dt { font-size:1rem; font-weight:620 }
.perca-status dd { font:600 2rem/1.07 'Fraunces',Georgia,serif; padding-right:1.15rem }
.tindak-pesan { display:flex; flex-wrap:wrap; gap:.25rem .8rem; align-items:center; justify-content:space-between; margin:1rem 0 .72rem }
.tindak-pesan span { display:flex; gap:.45rem; align-items:center; color:#406357; font-size:.97rem }
.db .tindak-pesan a:first-child { color:#884616 }
.db .baris-toko {
    display:grid; grid-template-columns:4.65rem minmax(0,1fr) minmax(0,6.8rem) 1rem; align-items:center;
    gap:.75rem 1rem; border-top:1px dashed #c1d4c8; padding:1.15rem 0 0; color:#214a41;
}
.baris-toko ~ .baris-toko { margin-top:1rem }
.baris-toko .foto-kain { height:4.65rem; width:100%; border-radius:.8rem }
.baris-toko .db-example { font-size:.7rem; bottom:.3rem; left:.3rem }
.judul-pesan { font-size:1.1rem; line-height:1.28 }
.judul-pesan small { display:block; margin-top:.35rem; color:#567065; font-size:.95rem; font-weight:450 }
.info-pesan { display:flex; flex-direction:column; align-items:center; gap:.62rem; text-align:center }
.baris-toko .db-pill { font-weight:650; padding:.24rem .75rem; max-width:100% }
.baris-toko > svg { grid-column:4; grid-row:1 }
.db .baki-pesanan.db-list .db-empty {
    color:#587066; padding:1.15rem 0 0; border-top:1px dashed var(--garis-toko);
    font-size:1rem; background:none; border-radius:0; margin:0;
}
.meja-jahit .db-cards { grid-template-columns:repeat(2,minmax(0,1fr)); gap:1.5rem 1.25rem }
.meja-jahit .db-cards.db-single { grid-template-columns:minmax(0,1fr) }
.meja-jahit .db-cards .db-item {
    border-radius:.95rem; background:none; padding:0; display:flex;
    flex-direction:column; align-items:stretch; gap:.92rem;
}
.meja-jahit .db-single .db-item {
    display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:1.45rem; align-items:stretch;
}
.meja-jahit .db-item .db-art {
    mask:var(--potongan); width:100%; height:clamp(8rem,12vw,10rem);
    border-radius:.9rem .9rem 0 0; background:#f4f1eb;
}
.meja-jahit .db-single .db-art { height:100%; min-height:13.3rem }
.meja-jahit .db-art::after {
    content:""; position:absolute; inset:.48rem .48rem .87rem;
    border:1px dashed #ffffffe0; border-radius:.58rem .58rem 0 0;
}
.meja-jahit .db-item .db-example { bottom:1.2rem; left:.9rem; font-size:.76rem }
.meja-jahit .db-item .label-stok {
    position:absolute; top:.9rem; right:.7rem; font-size:.98rem;
    background:#fff6d9; color:#664426; outline-color:#b28951; max-width:75%;
}
.meja-jahit .db-single .label-stok { left:.9rem; right:auto; max-width:39% }
.meja-jahit .db-caption { display:flex; flex-direction:column; align-items:start; gap:.55rem; padding:.15rem 0 }
.dasbor .meja-jahit .db-item .db-caption .jenis-contoh {
    margin:0; color:#526e61; letter-spacing:.07em; text-transform:uppercase; font-size:.82rem; font-weight:700;
}
.dasbor .meja-jahit .db-item .db-caption strong {
    color:#204b40; font-size:1.2rem; font-weight:670; letter-spacing:-.018em; display:block; overflow:visible;
}
.dasbor .meja-jahit .db-single .db-caption strong { font-size:1.38rem }
.dasbor .meja-jahit .db-caption .keadaan-kain {
    font-size:.94rem; font-weight:600; color:#31594d; margin:0 0 .32rem; padding:.2rem .62rem;
    border-radius:.45rem; background:#e5eee6;
}
.dasbor .meja-jahit .db-item .harga-contoh {
    display:flex; width:100%; align-items:center; justify-content:space-between; gap:.45rem;
    margin-top:auto; padding-top:1rem; border-top:1px dashed #b5cfc2; color:#96422e; font-size:1.12rem;
}
.db .harga-contoh svg { width:2rem; height:2rem; background:#e0eee6; color:#1e604f; padding:.45rem; border-radius:50% }
.meja-jahit .db-item:hover .harga-contoh svg { background:#155744; color:white }
.meja-jahit .db-item:hover strong { text-decoration:underline; text-underline-offset:.17em }
.meja-jahit .contoh-kosong {
    grid-column:1/-1; display:grid; justify-items:center; text-align:center; gap:1rem; padding:.6rem 0;
}
.contoh-kosong img { width:100%; height:8rem; object-fit:contain }
.contoh-kosong span { display:inline-flex; align-items:center; gap:.35rem }
.meja-jahit .db-cards:not(.db-single) .db-art { height:clamp(7rem,8.65vw,8.5rem) }
.meja-jahit .db-cards:not(.db-single) .jenis-contoh { display:none }
.meja-jahit .db-cards:not(.db-single) .db-caption { gap:.45rem }
.meja-jahit .db-cards:not(.db-single) .db-item { gap:.6rem }
.dasbor .meja-jahit .db-cards:not(.db-single) .harga-contoh { padding-top:.5rem; font-size:1rem }
.meja-jahit .db-cards:not(.db-single) .harga-contoh svg { width:1.6rem; height:1.6rem; padding:.27rem }
@media(max-width:74rem) {
    .db .baris-toko { grid-template-columns:3.8rem minmax(0,1fr) 1rem; gap:.7rem .8rem }
    .baris-toko .foto-kain { height:3.8rem }
    .baris-toko .info-pesan { grid-area:2/1/3/4; flex-direction:row; flex-wrap:wrap; gap:.4rem 1rem }
    .baris-toko > svg { grid-column:3 }
    .baris-toko .db-example { font-size:.6rem; padding:.15rem .25rem }
}
@media (max-width:32rem), (43rem < width <= 60rem) {
    .meja-jahit .db-cards:not(.db-single) { grid-template-columns:minmax(0,1fr); gap:1.15rem }
    .meja-jahit .db-cards:not(.db-single) .db-item {
        display:grid; grid-template-columns:36% minmax(0,1fr); align-items:center; gap:.9rem;
    }
    .meja-jahit .db-cards:not(.db-single) .db-art { height:100%; min-height:8rem }
    .meja-jahit .db-cards:not(.db-single) .label-stok {
        right:auto; left:.52rem; top:.65rem; max-width:31%; font-size:.86rem; padding:.34rem .6rem;
    }
    .meja-jahit .db-cards:not(.db-single) .db-example { left:.54rem; font-size:.65rem }
    .dasbor .meja-jahit .db-cards:not(.db-single) strong { font-size:1.04rem }
    .meja-jahit .db-cards:not(.db-single) .harga-contoh svg { display:none }
}
/* Halaman penyedia saja */
body.dasbor[data-peran=provider] {
 --font-sans:"Bricolage Grotesque",sans-serif; --font-nav:var(--font-sans);
 --font-serif:Fraunces,Georgia,serif; --color-abu:#38574e;
 background:#faf7ef; color:#183f37; font-family:var(--font-sans);
}
body.dasbor[data-peran=provider] > header {background:#faf7ef}
body.dasbor[data-peran=provider] > header :is(nav a,button) {font-family:var(--font-nav);font-size:1rem;font-weight:620}
body.dasbor[data-peran=provider] > header nav a[aria-current] {border-radius:.45rem; background:#174f42;transform:rotate(-1deg)}
body.dasbor[data-peran=provider] footer {color:#34574c;font:500 .9rem var(--font-sans)}
.meja-jahit {display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,1fr);gap:2rem clamp(2rem,4vw,4rem);align-items:start;--garis-toko:#abc3b5;font-weight:500}
.meja-jahit * {min-width:0}
.meja-jahit .salam-toko {grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;gap:1rem}
.tanggal-toko {color:#94412c;font-size:1.02rem;font-weight:600;margin-bottom:.4rem}
.dasbor .db .salam-toko h1.judul-perca {font:640 clamp(2.35rem,4.7vw,4.55rem)/1.09 var(--font-serif);letter-spacing:-.055em;color:#124839;--pusat-i:53%;--atas-i:.16em;overflow-wrap:anywhere}
.salam-toko .benang-judul {width:1.85em}
.db .salam-toko .tambah-kain {flex:none;display:flex;align-items:center;gap:.5rem;background:#af4329;color:white;outline:1px dashed #ffd7b7;outline-offset:-5px;padding:.9rem 1.45rem;border-radius:.55rem;font-weight:650;font-size:1.06rem;box-shadow:0 3px #802c1d}
.db .salam-toko .tambah-kain:hover {background:#8c311e}
.dasbor .db .meja-jahit h2 {font:595 clamp(1.4rem,2vw,1.82rem)/1.2 var(--font-serif);letter-spacing:-.04em;color:#173f34}
.lembar-stok {display:grid;grid-template-columns:60% 40%;align-items:center;padding:1.75rem 0 1.75rem 2rem;position:relative;border-radius:1rem;
 background:repeating-linear-gradient(90deg,#ffffff09 0 12px,transparent 12px 24px),repeating-linear-gradient(#ffffff09 0 12px,transparent 12px 24px),#104c40;
 outline:1px dashed #a5cabb;outline-offset:-8px}
.dasbor .db .lembar-stok h2 {color:#fff7df}
.angka-kain {display:flex;margin-top:1.15rem}
.db .angka-kain a {display:grid;gap:.45rem;align-content:start;color:#fff7df;font-size:1rem;line-height:1.2}
.angka-kain a+a {border-left:1px dashed #94b5a7;padding-left:1.25rem;margin-left:1.25rem}
.angka-kain b {font:560 2.8rem/1 var(--font-serif);color:#ffd18b}
.angka-kain a:hover span {text-decoration:underline}
.angka-kain svg {display:inline;width:.85rem}
.rol-kain {position:relative;height:100%;pointer-events:none}
.rol-kain img,.rol-kain svg {position:absolute;inset:-25% -15%;width:130%;max-width:none;height:150%;object-fit:contain}
.rol-kain svg {inset:0 0 0 -12%;height:100%;width:110%}
.rol-kain path:first-child {stroke:#e9c58e}
.baki-contoh {margin-top:2.1rem}
.buku-pesan {position:relative;background:#fffef9;border:1px solid #dedace;border-radius:.45rem 1.35rem 1.35rem .45rem;padding:2rem 2rem 1.7rem 2.6rem;box-shadow:0 5px 0 -2px #e8e1d3,0 12px 26px #4d423209}
.buku-pesan:before {content:"";position:absolute;inset:0 auto 0 .65rem;width:1rem;background:radial-gradient(circle,#e2dccd 3px,transparent 4px) center/100% 1.5rem;border-right:1px solid #d780633f}
.meja-jahit .baki-pesanan.db-list {border:0;background:none;padding:0}
.meja-jahit .pekan-jahit {margin-top:1.55rem;padding-top:1.4rem;border-top:1px dashed #9ab5aa}
.meja-jahit .pekan-jahit p,.meja-jahit .tindak-pesan span,.judul-pesan small {color:#34564c;font-weight:500}
.meja-jahit .perca-status div {border-radius:.4rem;padding:1rem}
.meja-jahit .perca-status div:after {right:.7rem;top:.7rem}
.db .meja-jahit .db-single .db-art {min-height:11.6rem}
.db .meja-jahit .db-single .db-caption strong {font:610 1.43rem/1.17 var(--font-serif);letter-spacing:-.035em}
@media(max-width:75rem){
 .meja-jahit {gap:1.8rem}
 .meja-jahit .perca-status {gap:.5rem}
 .meja-jahit .perca-status div {padding:.85rem .65rem}
 .meja-jahit .perca-status dt {font-size:.88rem}
 .buku-pesan {padding:1.4rem 1.1rem 1.4rem 2.1rem}
 .lembar-stok {padding-left:1.4rem}
 .angka-kain a+a {padding-left:.75rem;margin-left:.75rem}
}
@media(max-width:62rem){
 .meja-jahit {grid-template-columns:minmax(0,1fr)}
 .rak-toko {display:contents}
 .baki-contoh {margin:0;order:4}
 .rol-kain img {inset:-20% 0;width:100%;height:140%}
}
@media(max-width:40rem){
 .salam-toko {flex-direction:column;align-items:start!important}
 .meja-jahit {gap:1.35rem}
 .meja-jahit .perca-status div {padding:.9rem .2rem;text-align:center}
 .perca-status dd {padding:0}
 .perca-status div:after {display:none}
 .meja-jahit .perca-status dt {font-size:.78rem}
 .buku-pesan {padding:1.25rem .9rem}
 .buku-pesan:before {display:none}
 .lembar-stok {grid-template-columns:67% 33%;padding:1.4rem 0 1.4rem 1.1rem;overflow:hidden}
 .db .angka-kain a {font-size:.85rem}
 .angka-kain b {font-size:2rem}
 .angka-kain svg {display:none}
 .rol-kain img {inset:0 -20%;width:135%;height:100%}
 .meja-jahit .db-single .db-item {grid-template-columns:minmax(0,1fr)}
 .meja-jahit .db-single .label-stok {max-width:80%}
 .pekan-jahit li {font-size:.8rem}
}
.db .salam-toko .judul-perca .benang-judul {width:1.75em;height:auto;margin-left:.25em}
.db .angka-kain a {max-width:46%;font-weight:570}
.db .angka-kain svg {display:none}
.rol-kain svg {inset:0; width:100%}
.rol-kain img {inset:-15% 0;width:100%;height:130%}
.meja-jahit .baki-pesanan .db-heading {align-items:center}
@media(max-width:40rem) {
 .meja-jahit .baki-pesanan .db-heading {margin-bottom:.75rem}
 .meja-jahit .baki-pesanan .db-heading a {min-height:1.55rem}
 .db .angka-kain a {font-size:.81rem}
 .db .angka-kain a+a {margin-left:.42rem;padding-left:.42rem}
 .salam-toko .teks-perca {max-width:100%}
 .db .salam-toko .judul-perca .benang-judul {display:none}
}
.db .salam-toko .toko-panjang .judul-perca {font-size:clamp(2rem,3.3vw,3.5rem)}
.db .salam-toko .toko-panjang .benang-judul {display:none}
.db .salam-toko .judul-perca .titik-kain:after {width:.205em;height:.2em;top:.18em}
@media(max-width:40rem){
 .rol-kain img {width:110%;left:-10%}
 .db .salam-toko .tambah-kain {font-size:1rem;padding:.75rem 1rem}
}
@media(min-width:62.01rem) {
 .buku-pesan:has(.baris-toko) .pekan-jahit li span {height:2.6rem}
 .buku-pesan:has(.baris-toko) .pekan-jahit {margin-top:1rem;padding-top:1rem}
 .buku-pesan:has(.baris-toko) .tindak-pesan {margin:.6rem 0}
 .db .meja-jahit .db-single .db-art {min-height:13rem}
 .salam-toko:has(.toko-panjang) > div {max-width:70%}
}

/* Satu garis jahit, hanya di pemisah harga. */
body.dasbor .db .meja-jahit #material a.db-item {
    padding:.8rem; gap:1rem; background:#fffefa; border-radius:1.2rem;
    border:1px solid #d9e5dc; min-width:0; touch-action:manipulation;
}
body.dasbor .db .meja-jahit #material a.db-item::after {display:none !important}
.meja-jahit #material .db-caption {min-width:0;padding:.25rem .35rem;overflow-wrap:anywhere}
.meja-jahit #material .db-item .db-caption strong {font-size:1.22rem;line-height:1.25;letter-spacing:-.02em}
.meja-jahit #material .db-item .label-stok {top:1.6rem;right:1.65rem}
.meja-jahit #material .db-single .label-stok {left:1.65rem;right:auto}
.meja-jahit #material .harga-contoh {position:relative}
.meja-jahit #material .harga-contoh::before {
    content:"";position:absolute;inset:-1px 0 auto;height:2px;
    background:repeating-linear-gradient(90deg,#b5442b 0 6px,transparent 6px 10px);
    transform:scaleX(var(--tarik,0));transform-origin:left;
}
.meja-jahit #material .harga-contoh svg {flex:none}
.meja-jahit #material a.db-item:focus-visible {outline:3px solid #155744;outline-offset:3px}
.meja-jahit #material a.db-item:is(:active,[data-ditekan],:focus-visible) {--tarik:1}
@media(hover:hover) and (pointer:fine) {
    body.dasbor .db .meja-jahit #material a.db-item:hover {
        --tarik:1;--foto:1.055;--bayang:0 8px 18px #173e3020;border-color:#89ad9c;
    }
}
.meja-jahit .pekan-jahit ol {gap:0}
.meja-jahit .pekan-jahit li {min-width:0;gap:.25rem}
body.dasbor .meja-jahit .pekan-jahit svg.gulungan {
    width:min(100%,3.65rem);height:5.8rem;min-height:0;max-height:5.8rem;pointer-events:all;overflow:visible;color:#147669;
    touch-action:manipulation;user-select:none;
}
.pekan-jahit li:last-child .gulungan {color:#c45532}
.gulungan .bobine {transform-origin:120px 340px}
.gulungan .helai {stroke-dasharray:100;stroke-dashoffset:100}
@media(prefers-reduced-motion:no-preference) {
    .meja-jahit #material .harga-contoh::before {transition:transform .38s var(--gerak)}
    .meja-jahit #material .harga-contoh svg {
        transform:translateX(calc(2px * var(--tarik,0)));transition:transform .3s,background-color .25s,color .25s;
    }
    .gulungan.bergoyang .bobine {animation:goyang-rol .72s ease-in-out}
    .gulungan.bergoyang .helai {animation:ulur-rol .72s ease-in-out}
}
@keyframes goyang-rol {
    28% {transform:translateY(-4px) rotate(-8deg)}
    60% {transform:translateY(-2px) rotate(5deg)}
    82% {transform:rotate(-2deg)}
}
@keyframes ulur-rol {45%,60% {stroke-dashoffset:0}}

/* Area sentuh tetap diam walau gambar bergerak. */
.lembar-stok .rol-kain::after {
    content:"";position:absolute;inset:0 12%;pointer-events:auto;
    touch-action:manipulation;
}
.lembar-stok .rol-kain img {transform-origin:50% 78%;user-select:none}
@media (prefers-reduced-motion:no-preference) {
    .rol-kain.melambung img {animation:angkat-kain .72s cubic-bezier(.33,0,.2,1)}
    .rol-kain.melambung path:first-child {animation:tarik-jahitan .72s ease-out}
    .rol-kain.melambung path:last-child {animation:kilau-kain .72s ease-in-out}
}
@keyframes angkat-kain {
    0%,100% {translate:0 0;rotate:0deg;scale:1}
    12% {translate:0 1px;scale:.98}
    40% {translate:0 -6px;rotate:-3deg;scale:1.04}
    72% {translate:0 -1px;rotate:1.5deg;scale:1.01}
}
@keyframes tarik-jahitan {to {stroke-dashoffset:-36}}
@keyframes kilau-kain {35%,75% {fill:#ffda79} 55% {fill:#fff7d1}}

</style>
@endverbatim
