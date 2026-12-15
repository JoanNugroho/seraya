/**
 * Hero: stiker "Serat kecil" dan "bersama!" memencar ke kiri dan kanan saat halaman di-scroll ke bawah,
 * lalu kembali menempel ke judul saat di-scroll ke atas.
 *
 * Geraknya lewat properti CSS `translate` dan `rotate` (terpisah dari `transform`), jadi tidak bentrok
 * dengan kemiringan stiker dan animasi munculnya. Tidak jalan kalau pengguna meminta gerak dikurangi.
 */

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

export function mulaiStikerMencar() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const judul = document.querySelector('[data-stiker-mencar]');
    if (!judul) return;
    const stiker = [...judul.querySelectorAll('[data-arah]')];
    let rafId = 0;

    function perbarui() {
        rafId = 0;
        // 0 di puncak halaman, 1 sebelum judul tertutup header, supaya gerak menyebarnya masih terlihat
        const jarak = Math.max(1, (judul.getBoundingClientRect().bottom + window.scrollY) * 0.6);
        const p = clamp(window.scrollY / jarak, 0, 1);
        // Di layar kecil sebarnya dipendekkan supaya stiker tidak keluar layar
        const jauh = window.innerWidth < 640 ? window.innerWidth * 0.1 : Math.min(window.innerWidth * 0.22, 280);

        stiker.forEach((el) => {
            const arah = Number(el.dataset.arah);
            el.style.translate = `${(arah * p * jauh).toFixed(1)}px ${(arah * p * 36).toFixed(1)}px`;
            el.style.rotate = `${(arah * p * 10).toFixed(2)}deg`;
        });
    }

    const jadwalkan = () => {
        if (!rafId) rafId = requestAnimationFrame(perbarui);
    };

    window.addEventListener('scroll', jadwalkan, { passive: true });
    window.addEventListener('resize', jadwalkan);
    perbarui();
}
