/**
 * Untuk dampak: meteran jahit yang melingkari nota serah terima.
 * Jalurnya spiral persegi membulat (sedikit lebih dari satu putaran, makin lama makin renggang) di sekeliling nota.
 * Skrip ini hanya menggambar jalur sesuai ukuran nota; terhampar dan tergulungnya diatur CSS lewat --hampar
 * (lihat "Meteran jahit di nota" di app.css), jadi ikut scroll naik dan turun.
 */
const PUTARAN = 1.3;   // panjang meteran, dalam putaran
const RUNCING = 8;     // makin besar, makin mendekati persegi
const TITIK = 260;

function jalurSpiral(w, h, jarakAwal, jarakAkhir) {
    const cx = w / 2;
    const cy = h / 2;
    const mulai = Math.PI * 0.75; // dari kiri bawah, berputar searah jarum jam
    const kuasa = 2 / RUNCING;
    const tanda = (v) => Math.sign(v) * Math.abs(v) ** kuasa;
    const titik = [];
    for (let i = 0; i <= TITIK; i++) {
        const s = i / TITIK;
        const sudut = mulai + s * PUTARAN * Math.PI * 2;
        const jarak = jarakAwal + (jarakAkhir - jarakAwal) * s;
        const x = cx + (w / 2 + jarak) * tanda(Math.cos(sudut));
        const y = cy + (h / 2 + jarak) * tanda(Math.sin(sudut));
        titik.push(`${x.toFixed(1)} ${y.toFixed(1)}`);
    }
    return `M ${titik.join(' L ')}`;
}

import { skala } from './skala.js';

export function mulaiMeteranNota() {
    document.querySelectorAll('.meteran-wadah').forEach((wadah) => {
        const svg = wadah.querySelector('.meteran-lingkar');
        const gulungan = wadah.querySelector('.meteran-gulungan');
        if (!svg) return;

        const gambar = () => {
            const w = wadah.clientWidth;
            const h = wadah.clientHeight;
            const s = skala();
            const kecil = w < 340 * s;
            const luar = (kecil ? 20 : 34) * s; // ruang di luar nota untuk meteran
            const d = jalurSpiral(w, h, (kecil ? 10 : 16) * s, luar + 12 * s);
            // Koordinat SVG = koordinat wadah, digeser sebesar ruang luar
            const tepi = luar + 20 * s;
            svg.setAttribute('viewBox', `${-tepi} ${-tepi} ${w + 2 * tepi} ${h + 2 * tepi}`);
            svg.style.setProperty('--luar', `${tepi}px`);
            svg.querySelectorAll('.meteran-jalur').forEach((jalur) => jalur.setAttribute('d', d));
            if (gulungan && CSS.supports('offset-path', 'path("M 0 0 H 1")')) {
                gulungan.style.offsetPath = `path("${d}")`;
                gulungan.dataset.jalur = '';
            }
        };
        new ResizeObserver(gambar).observe(wadah);
    });
}
