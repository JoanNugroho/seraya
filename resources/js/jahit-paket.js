/**
 * Contoh kasus: benang merah "mengumpulkan stok", terjahit mengikuti scroll.
 *
 * Benang membentang dari atas daftar (sejajar label "Data contoh"), turun melewati kancing A → B → C,
 * membelok di sisi luar kancing D (jenisnya tidak sesuai, jadi tidak dijahit), lalu lurus menembus
 * kotak Total paket sampai tepi bawahnya. Panjang benang mengikuti posisi scroll (seperti benang di
 * "Cara kerjanya"): scroll turun menjahit, scroll naik membuka jahitan lagi. Setiap kali benang
 * sampai di satu penyedia, kancingnya terjahit (lubang merah) dan total paket bertambah.
 *
 * Tanpa JS atau dengan prefers-reduced-motion, kartu langsung tampil dalam kondisi akhir.
 */

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const PENA = 0.85; // "jarum" berada di 85% tinggi layar, jadi jahitan sampai bawah selagi kotak total masih terlihat
const AWAL_ATAS = 26; // benang mulai sekian px di atas daftar, sejajar label "Data contoh"
import { skala } from './skala.js';

const SKALA_JARUM = 1.5; // jarum dibuat 1,5 kali ukuran jarum di "Cara kerjanya"

function pasang(wadah) {
    const svg = wadah.querySelector('[data-jahit-svg]');
    const jalur = wadah.querySelector('[data-jahit-jalur]');
    const isi = wadah.querySelector('[data-jahit-isi]');
    const jarum = wadah.querySelector('[data-jahit-jarum]');
    const baris = [...wadah.querySelectorAll('[data-jahit-penyedia]')];
    const akhir = wadah.querySelector('[data-jahit-akhir]');
    const angka = wadah.querySelector('[data-jahit-angka]');
    const teksAkhir = angka.textContent;
    const ukur = document.createElementNS('http://www.w3.org/2000/svg', 'path');

    let total = 0;
    let titik = []; // [{ li, panjang, kg, ditolak }] posisi tiap penyedia di sepanjang benang
    let jangkar = []; // [{ y, panjang }] untuk memetakan posisi scroll ke panjang benang
    let tampil = 0; // panjang benang yang sedang tergambar (diperhalus)
    let target = 0;
    let rafId = 0;

    function bangun() {
        const kotak = wadah.getBoundingClientRect();
        if (!kotak.width) return false;
        const pusat = baris.map((li) => {
            const b = li.querySelector('[data-jahit-simpul]').getBoundingClientRect();
            return { x: b.left - kotak.left + b.width / 2, y: b.top - kotak.top + b.height / 2, r: b.width / 2 };
        });
        const k = akhir.getBoundingClientRect();
        const x0 = pusat[0].x;
        const sk = skala(); // angka px di bawah ini untuk skala 100%
        const awalY = -AWAL_ATAS * sk;
        // Ujung benang: menembus kotak Total paket sampai dekat tepi bawahnya
        const ujung = { x: x0, y: k.bottom - kotak.top - 6 * sk };

        // Jalur: lurus menembus kancing yang diambil, melengkung di sisi luar kancing yang ditolak
        let d = `M${x0.toFixed(1)} ${awalY.toFixed(1)}`;
        const potong = []; // path sampai tiap penyedia
        baris.forEach((li, i) => {
            const p = pusat[i];
            if (li.dataset.kg === '0') {
                const kiri = p.x - p.r - 12 * sk;
                d += ` L${x0.toFixed(1)} ${(p.y - p.r - 18 * sk).toFixed(1)}`;
                d += ` C${x0.toFixed(1)} ${(p.y - p.r - 4 * sk).toFixed(1)} ${kiri.toFixed(1)} ${(p.y - p.r).toFixed(1)} ${kiri.toFixed(1)} ${p.y.toFixed(1)}`;
                potong.push(d);
                d += ` C${kiri.toFixed(1)} ${(p.y + p.r).toFixed(1)} ${x0.toFixed(1)} ${(p.y + p.r + 4 * sk).toFixed(1)} ${x0.toFixed(1)} ${(p.y + p.r + 18 * sk).toFixed(1)}`;
            } else {
                d += ` L${p.x.toFixed(1)} ${p.y.toFixed(1)}`;
                potong.push(d);
            }
        });
        d += ` L${ujung.x.toFixed(1)} ${ujung.y.toFixed(1)}`;

        jalur.setAttribute('d', d);
        isi.setAttribute('d', d);
        total = isi.getTotalLength();
        svg.appendChild(ukur);
        titik = baris.map((li, i) => {
            ukur.setAttribute('d', potong[i]);
            return { li, panjang: ukur.getTotalLength(), kg: Number(li.dataset.kg), ditolak: li.dataset.kg === '0' };
        });
        ukur.remove();

        jangkar = [
            { y: awalY, panjang: 0 },
            ...titik.map((t, i) => ({ y: pusat[i].y, panjang: t.panjang })),
            { y: ujung.y, panjang: total },
        ];

        isi.style.strokeDasharray = `${total} ${total}`;
        tampil = Math.min(tampil, total);
        return true;
    }

    /** Panjang benang yang seharusnya tergambar untuk posisi scroll sekarang. */
    function hitungTarget() {
        const pena = window.innerHeight * PENA - wadah.getBoundingClientRect().top;
        if (pena <= jangkar[0].y) return 0;
        for (let i = 1; i < jangkar.length; i++) {
            const a = jangkar[i - 1];
            const b = jangkar[i];
            if (pena < b.y) return a.panjang + ((pena - a.y) / (b.y - a.y)) * (b.panjang - a.panjang);
        }
        return total;
    }

    function gambar() {
        isi.style.strokeDashoffset = `${total - tampil}`;

        const p = isi.getPointAtLength(clamp(tampil, 0, total));
        const q = isi.getPointAtLength(clamp(tampil - 3, 0, total));
        const sudut = (Math.atan2(p.y - q.y, p.x - q.x) * 180) / Math.PI;
        jarum.setAttribute('transform', `translate(${p.x.toFixed(1)} ${p.y.toFixed(1)}) rotate(${sudut.toFixed(1)}) scale(${(SKALA_JARUM * skala()).toFixed(3)})`);
        jarum.toggleAttribute('data-sembunyi', tampil < 2 || tampil > total - 2);

        let kg = 0;
        let jumlah = 0;
        titik.forEach((t) => {
            const lewat = tampil >= t.panjang - 1;
            t.li.toggleAttribute('data-terjahit', lewat);
            if (lewat && !t.ditolak) {
                kg += t.kg;
                jumlah += 1;
            }
        });
        const penuh = tampil >= total - 1;
        angka.textContent = penuh ? teksAkhir : `${kg} kg dari ${jumlah} penyedia`;
        akhir.toggleAttribute('data-terjahit', penuh);
    }

    function putar() {
        rafId = 0;
        const selisih = target - tampil;
        tampil = Math.abs(selisih) < 0.5 ? target : tampil + selisih * 0.16;
        gambar();
        if (tampil !== target) rafId = requestAnimationFrame(putar);
    }

    function perbarui() {
        if (!total && !bangun()) return;
        target = hitungTarget();
        if (!rafId) rafId = requestAnimationFrame(putar);
    }

    function bangunUlang() {
        if (!bangun()) return;
        target = tampil = hitungTarget();
        gambar();
    }

    wadah.classList.add('jahit-siap');
    bangunUlang();

    window.addEventListener('scroll', perbarui, { passive: true });
    new ResizeObserver(bangunUlang).observe(wadah);
    document.fonts?.ready.then(bangunUlang);
}

export function mulaiJahitPaket() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('[data-jahit-paket]').forEach(pasang);
}
