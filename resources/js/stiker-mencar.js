/**
 * Hero: saat halaman di-scroll ke bawah,
 * - stiker "Serat kecil" dan "bersama!" memencar ke kiri dan kanan,
 * - empat potongan kain menyebar rapi ke kiri-kanan dan nama kainnya memudar,
 * lalu semuanya kembali ke tempat semula saat di-scroll ke atas.
 *
 * Geraknya lewat properti CSS `translate` dan `rotate` (terpisah dari `transform`), jadi tidak bentrok
 * dengan kemiringan stiker, posisi kipas kain, animasi munculnya, atau efek miring ikut kursor.
 * Tidak jalan kalau pengguna meminta gerak dikurangi.
 */

import { skala } from './skala.js';

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

export function mulaiStikerMencar() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const judul = document.querySelector('[data-stiker-mencar]');
    const stiker = judul ? [...judul.querySelectorAll('[data-arah]')] : [];
    // Sebaran kain tetap dan simetris (bukan acak) supaya rapi: kain luar bergeser lebih jauh dan lebih miring,
    // kain tengah lebih naik. Selisih geser antarkain sama (0,16 lebar layar) supaya jaraknya tetap rata. x dalam satuan lebar layar, y dalam px, rotasi dalam derajat.
    const pola = [
        { x: -0.24, y: -45, r: -14 },
        { x: -0.08, y: -80, r: -5 },
        { x: 0.08, y: -80, r: 5 },
        { x: 0.24, y: -45, r: 14 },
    ];
    const kain = [...document.querySelectorAll('.kartu-kipas')].map((el, i) => ({
        el,
        nama: el.querySelector('figcaption'),
        ...(pola[i] ?? { x: 0, y: 0, r: 0 }),
    }));
    const penanda = [...document.querySelectorAll('.penanda')];
    if (!judul && !kain.length) return;

    let rafId = 0;

    function perbarui() {
        rafId = 0;
        const lebar = window.innerWidth;
        const kecil = lebar < 640;
        const s = skala();

        if (judul) {
            // 0 di puncak halaman, 1 sebelum judul tertutup header, supaya gerak menyebarnya masih terlihat
            // Stiker selesai memencar lebih awal (0,3 dari jarak ke dasar judul), jadi "Daya besar" masih terlihat di bawah header saat stiker sudah menyebar
            const jarak = Math.max(1, (judul.getBoundingClientRect().bottom + window.scrollY) * 0.3);
            const p = clamp(window.scrollY / jarak, 0, 1);
            // Di layar kecil sebarnya dipendekkan supaya stiker tidak keluar layar
            const jauh = kecil ? lebar * 0.1 : Math.min(lebar * 0.22, 280 * s);
            stiker.forEach((el) => {
                const arah = Number(el.dataset.arah);
                el.style.translate = `${(arah * p * jauh).toFixed(1)}px ${(arah * p * 36 * s).toFixed(1)}px`;
                el.style.rotate = `${(arah * p * 10).toFixed(2)}deg`;
            });
        }

        if (kain.length) {
            // Kain menyebar penuh saat baris kain sudah naik sekitar setengah jalan ke atas layar
            const wadah = kain[0].el.parentElement;
            const jarak = Math.max(1, (wadah.getBoundingClientRect().top + window.scrollY) * 0.7);
            const p = clamp(window.scrollY / jarak, 0, 1);
            const skala = kecil ? 0.35 : 1;
            // Nama kain dan label berpanah sudah hilang saat kain baru setengah jalan menyebar
            const hilang = String(clamp(1 - p * 2, 0, 1).toFixed(3));
            kain.forEach((k) => {
                k.el.style.translate = `${(k.x * lebar * p * skala).toFixed(1)}px ${(k.y * p * skala * s).toFixed(1)}px`;
                k.el.style.rotate = `${(k.r * p).toFixed(2)}deg`;
                if (k.nama) k.nama.style.opacity = hilang;
            });
            penanda.forEach((el) => (el.style.opacity = hilang));
        }
    }

    const jadwalkan = () => {
        if (!rafId) rafId = requestAnimationFrame(perbarui);
    };

    window.addEventListener('scroll', jadwalkan, { passive: true });
    window.addEventListener('resize', jadwalkan);
    perbarui();
}
