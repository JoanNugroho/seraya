/**
 * Panel stok penyedia: gunting berjalan melingkari kotak di dalam kain.
 * Jalurnya dibuat sama persis dengan <rect class="jalur-potong"> (mulai dari ujung kiri lengkung atas, searah jarum jam),
 * jadi bekas guntingan krem dan posisi gunting selalu bertemu. Gerak dan buka-tutup bilahnya diatur CSS
 * (offset-distance dari --potong, lihat "Kain yang digunting" di app.css); skrip ini hanya menghitung ulang jalur saat ukuran kain berubah.
 */
import { skala, kePx } from './skala.js';

const RADIUS = 22; // px pada skala 100%; sama dengan rx .jalur-potong rect dan nilai round di CSS

function jalurKotak(w, h, j, r) {
    const ka = w - j;
    const bw = h - j;
    return `M ${j + r} ${j} H ${ka - r} A ${r} ${r} 0 0 1 ${ka} ${j + r} V ${bw - r} A ${r} ${r} 0 0 1 ${ka - r} ${bw} `
        + `H ${j + r} A ${r} ${r} 0 0 1 ${j} ${bw - r} V ${j + r} A ${r} ${r} 0 0 1 ${j + r} ${j} Z`;
}

export function mulaiGuntingKain() {
    document.querySelectorAll('.potong-wadah').forEach((wadah) => {
        const gunting = wadah.querySelector('.gunting');
        if (!gunting || !CSS.supports('offset-path', 'path("M 0 0 H 1")')) return;

        const atur = () => {
            const j = kePx(getComputedStyle(wadah).getPropertyValue('--jarak-potong'), 32 * skala());
            gunting.style.offsetPath = `path("${jalurKotak(wadah.clientWidth, wadah.clientHeight, j, RADIUS * skala())}")`;
            gunting.dataset.jalur = '';
        };
        new ResizeObserver(atur).observe(wadah);
    });
}
