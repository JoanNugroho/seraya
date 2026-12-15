/**
 * Judul [data-ketik] diketik huruf demi huruf saat pertama kali masuk layar.
 * Huruf yang baru diketik berwarna merah seperti tinta basah, lalu memudar ke warna judulnya.
 *
 * - Semua huruf sudah ada di halaman sejak awal (hanya transparan), jadi tinggi judul tidak melompat.
 * - Pembaca layar membaca teks lengkap lewat aria-label; huruf-huruf hasil pecahan disembunyikan darinya.
 * - Tanpa JS atau dengan prefers-reduced-motion, judul tampil penuh seperti biasa.
 */

const JEDA = 35; // ms per huruf

function pecahHuruf(judul) {
    const huruf = [];
    const pecah = (node) => {
        [...node.childNodes].forEach((anak) => {
            if (anak.nodeType === Node.TEXT_NODE) {
                const potongan = document.createDocumentFragment();
                for (const c of anak.textContent) {
                    const s = document.createElement('span');
                    s.className = 'ketik-huruf';
                    s.textContent = c;
                    potongan.appendChild(s);
                    huruf.push(s);
                }
                anak.replaceWith(potongan);
            } else if (anak.nodeType === Node.ELEMENT_NODE) {
                anak.setAttribute('aria-hidden', 'true');
                pecah(anak);
            }
        });
    };
    pecah(judul);
    return huruf;
}

function ketik(judul) {
    judul.setAttribute('aria-label', judul.textContent.replace(/\s+/g, ' ').trim());
    const huruf = pecahHuruf(judul);
    huruf.forEach((s) => s.setAttribute('aria-hidden', 'true'));
    judul.classList.add('ketik-siap');

    let i = 0;
    const lanjut = () => {
        const s = huruf[i];
        if (!s) {
            huruf.at(-1)?.classList.remove('ketik-kursor');
            judul.classList.add('ketik-selesai');
            return;
        }
        huruf[i - 1]?.classList.remove('ketik-kursor');
        s.classList.add('ketik-muncul', 'ketik-basah', 'ketik-kursor');
        // Tinta basah mengering: merah memudar ke warna judul
        setTimeout(() => s.classList.remove('ketik-basah'), 60);
        i += 1;
        setTimeout(lanjut, JEDA);
    };
    lanjut();
}

export function mulaiKetikJudul() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const judul = [...document.querySelectorAll('[data-ketik]')];
    if (!judul.length || !('IntersectionObserver' in window)) return;

    // Sembunyikan hurufnya sejak awal supaya tidak terlihat penuh lalu hilang
    judul.forEach((j) => j.classList.add('ketik-tunggu'));

    const pengamat = new IntersectionObserver(
        (masuk) => {
            masuk.forEach((e) => {
                if (!e.isIntersecting) return;
                pengamat.unobserve(e.target);
                ketik(e.target);
            });
        },
        { threshold: 0.6 },
    );
    judul.forEach((j) => pengamat.observe(j));
}
