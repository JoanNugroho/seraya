/**
 * Ukuran halaman memakai rem. Landing memakai ukuran dasar 90% (lihat html.skala-landing di app.css),
 * jadi angka px di skrip dikalikan skala() supaya ikut mengecil bersama CSS.
 */
export const skala = () => (parseFloat(getComputedStyle(document.documentElement).fontSize) || 16) / 16;

/** Ubah nilai CSS ("2rem", "32px", "32") menjadi px. */
export const kePx = (nilai, cadangan = 0) => {
    const angka = parseFloat(nilai);
    if (Number.isNaN(angka)) return cadangan;
    return String(nilai).trim().endsWith('rem') ? angka * 16 * skala() : angka;
};
