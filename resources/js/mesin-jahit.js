/**
 * Ajakan daftar: kain merah dari mesin jahit diteruskan ke bawah sampai dasar section,
 * tempat gulungan kain halaman berada, jadi keduanya terlihat menyatu.
 * Skrip ini hanya mengukur panjang kain (--panjang-kain) dari bawah mesin sampai dasar section;
 * gerak kainnya diatur CSS (lihat "Mesin jahit besar di atas kain penyedia" di app.css).
 */
import { skala } from './skala.js';

const LEBIH = 12; // sedikit masuk ke bawah gulungan supaya tidak ada celah (px pada skala 100%)

export function mulaiMesinJahit() {
    const section = document.querySelector('.ajakan');
    const kain = section?.querySelector('.mesin-kain');
    if (!kain) return;

    const atur = () => {
        const panjang = section.getBoundingClientRect().bottom - kain.getBoundingClientRect().top + LEBIH * skala();
        kain.style.setProperty('--panjang-kain', `${Math.max(0, Math.round(panjang))}px`);
    };
    new ResizeObserver(atur).observe(section);
}
