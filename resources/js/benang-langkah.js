/**
 * Cara kerjanya: seutas benang terjahit dari langkah ke langkah mengikuti scroll.
 *
 * Jalur benang dihitung dari posisi nomor tiap langkah, jadi ikut tata letaknya:
 * mendatar di layar lebar (empat kolom), menurun di layar kecil (bertumpuk).
 * Di antara dua langkah benangnya membentuk satu simpul kecil, seperti benang yang dililit.
 * Langkah yang belum dilewati benang tampil pudar sampai benangnya sampai.
 *
 * Tidak jalan kalau pengguna meminta gerak dikurangi: keempat langkah tampil lengkap
 * dengan garis jahitan CSS biasa (sama seperti tanpa JS).
 */

const NS = 'http://www.w3.org/2000/svg';
import { skala } from './skala.js';
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

/** Catmull-Rom (uniform) menjadi perintah kurva kubik SVG. */
function kurva(titik) {
    let d = `M${titik[0].x.toFixed(1)} ${titik[0].y.toFixed(1)}`;
    for (let i = 0; i < titik.length - 1; i++) {
        const p0 = titik[i - 1] ?? titik[i];
        const p1 = titik[i];
        const p2 = titik[i + 1];
        const p3 = titik[i + 2] ?? p2;
        const c1 = { x: p1.x + (p2.x - p0.x) / 6, y: p1.y + (p2.y - p0.y) / 6 };
        const c2 = { x: p2.x - (p3.x - p1.x) / 6, y: p2.y - (p3.y - p1.y) / 6 };
        d += ` C${c1.x.toFixed(1)} ${c1.y.toFixed(1)} ${c2.x.toFixed(1)} ${c2.y.toFixed(1)} ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
    }
    return d;
}

function pasangBenang(wadah) {
    const svg = wadah.querySelector('[data-benang-svg]');
    const jalur = wadah.querySelector('[data-benang-jalur]');
    const isi = wadah.querySelector('[data-benang-isi]');
    const jarum = wadah.querySelector('[data-benang-jarum]');
    const langkah = [...wadah.querySelectorAll('[data-langkah]')];
    const simpul = langkah.map((li) => li.querySelector('[data-simpul]'));
    const ukur = document.createElementNS(NS, 'path');

    let mendatar = false;
    let total = 0;
    let panjangSimpul = []; // panjang benang dari awal sampai tiap nomor
    let jangkar = []; // [{ y, panjang }] posisi lokal tiap titik penting, untuk memetakan scroll ke panjang benang
    let tampil = 0; // panjang benang yang sedang tergambar (diperhalus)
    let target = 0;
    let lebarTerakhir = -1;
    let rafId = 0;

    function bangun() {
        const kotak = wadah.getBoundingClientRect();
        if (!kotak.width) return false;
        lebarTerakhir = kotak.width;
        const k = skala(); // angka px di bawah ini untuk skala 100%

        const pusat = simpul.map((s) => {
            const b = s.getBoundingClientRect();
            return { x: b.left - kotak.left + b.width / 2, y: b.top - kotak.top + b.height / 2 };
        });
        mendatar = Math.abs(pusat.at(-1).y - pusat[0].y) < 4 * k;

        // Kerangka lokal: u searah jalannya benang, v tegak lurus terhadapnya
        const keTitik = mendatar ? (u, v) => ({ x: u, y: pusat[0].y + v }) : (u, v) => ({ x: pusat[0].x + v, y: u });
        const posU = pusat.map((p) => (mendatar ? p.x : p.y));
        const akhirU = mendatar ? kotak.width + 40 * k : kotak.height + 8 * k;

        const titik = [];
        const indeksSimpul = [];
        // Masuk dari luar, sedikit melengkung
        const awal = (mendatar ? 150 : 46) * k;
        titik.push(keTitik(posU[0] - awal, (mendatar ? -34 : -10) * k));
        titik.push(keTitik(posU[0] - awal * 0.45, (mendatar ? -18 : 6) * k));

        posU.forEach((u, i) => {
            indeksSimpul.push(titik.length);
            titik.push(keTitik(u, 0));
            const berikut = posU[i + 1];
            if (berikut === undefined) return;

            const jarak = berikut - u;
            const s = i % 2 ? -1 : 1; // arah gelombang bergantian
            const A = (mendatar ? 15 : 7) * k; // tinggi gelombang
            const R = (mendatar ? 15 : 10) * k; // ukuran lilitan
            const m = u + jarak * 0.52;
            titik.push(keTitik(u + jarak * 0.22, s * A));
            // Lilitan seperti huruf "l" tegak bersambung, selalu ke sisi yang kosong (atas / kiri),
            // supaya tidak menimpa teks langkah.
            titik.push(keTitik(m - R * 1.3, 5 * k));
            titik.push(keTitik(m + R * 0.55, -R * 0.35));
            titik.push(keTitik(m + R * 0.85, -R * 1.35));
            titik.push(keTitik(m, -R * 2));
            titik.push(keTitik(m - R * 0.85, -R * 1.35));
            titik.push(keTitik(m - R * 0.45, -R * 0.3));
            titik.push(keTitik(m + R * 1.1, 5 * k));
            titik.push(keTitik(u + jarak * 0.8, -s * A * 0.7));
        });
        // Keluar ke ujung, melambai
        const sisa = akhirU - posU.at(-1);
        titik.push(keTitik(posU.at(-1) + sisa * 0.5, (mendatar ? 22 : -8) * k));
        titik.push(keTitik(akhirU, (mendatar ? 6 : 4) * k));

        const d = kurva(titik);
        jalur.setAttribute('d', d);
        isi.setAttribute('d', d);
        total = isi.getTotalLength();

        // Panjang sampai tiap nomor: ukur kurva yang dipotong di titik nomor itu
        svg.appendChild(ukur);
        panjangSimpul = indeksSimpul.map((k) => {
            ukur.setAttribute('d', kurva(titik.slice(0, k + 1)));
            return ukur.getTotalLength();
        });
        ukur.remove();

        // Jangkar scroll. Menurun: posisi asli tiap nomor. Mendatar: semua nomor sebaris,
        // jadi dibuat jarak semu supaya benang terjahit pelan selama baris itu naik di layar.
        const vh = window.innerHeight;
        const titikAwal = titik[0];
        const titikAkhir = titik.at(-1);
        if (mendatar) {
            const langkahSemu = vh * 0.085;
            jangkar = [
                { y: pusat[0].y, panjang: 0 },
                ...panjangSimpul.map((panjang, i) => ({ y: pusat[0].y + langkahSemu * (i + 1), panjang })),
                { y: pusat[0].y + langkahSemu * (panjangSimpul.length + 1), panjang: total },
            ];
        } else {
            jangkar = [
                { y: titikAwal.y, panjang: 0 },
                ...panjangSimpul.map((panjang, i) => ({ y: pusat[i].y, panjang })),
                { y: titikAkhir.y, panjang: total },
            ];
        }

        isi.style.strokeDasharray = `${total} ${total}`;
        tampil = Math.min(tampil, total);
        return true;
    }

    /** Panjang benang yang seharusnya tergambar untuk posisi scroll sekarang. */
    function hitungTarget() {
        const atas = wadah.getBoundingClientRect().top;
        // "Jarum" berada di 78% tinggi layar (mendatar) atau 62% (menurun)
        const pena = window.innerHeight * (mendatar ? 0.78 : 0.62) - atas;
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
        jarum.setAttribute('transform', `translate(${p.x.toFixed(1)} ${p.y.toFixed(1)}) rotate(${sudut.toFixed(1)}) scale(${skala().toFixed(3)})`);
        jarum.toggleAttribute('data-sembunyi', tampil < 2 || tampil > total - 2);

        langkah.forEach((li, i) => li.toggleAttribute('data-aktif', tampil >= panjangSimpul[i] - 1));
    }

    function putar() {
        rafId = 0;
        const selisih = target - tampil;
        tampil = Math.abs(selisih) < 0.5 ? target : tampil + selisih * 0.18;
        gambar();
        if (tampil !== target) rafId = requestAnimationFrame(putar);
    }

    function perbarui() {
        if (wadah.getBoundingClientRect().width !== lebarTerakhir && !bangun()) return;
        target = hitungTarget();
        if (!rafId) rafId = requestAnimationFrame(putar);
    }

    if (!bangun()) {
        // Section belum dirender (content-visibility): bangun saat ukurannya muncul
        lebarTerakhir = -1;
    }
    wadah.classList.add('benang-siap');
    target = tampil = total ? hitungTarget() : 0;
    if (total) gambar();

    window.addEventListener('scroll', perbarui, { passive: true });
    new ResizeObserver(() => {
        lebarTerakhir = -1;
        perbarui();
    }).observe(wadah);
    window.addEventListener('resize', () => {
        lebarTerakhir = -1;
        perbarui();
    });
    document.fonts?.ready.then(() => {
        lebarTerakhir = -1;
        perbarui();
    });
}

export function mulaiBenangLangkah() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('[data-benang]').forEach(pasangBenang);
}
