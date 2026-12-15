/**
 * Contoh kasus: benang merah "mengumpulkan stok".
 * Saat kartu masuk layar (sekali jalan), benang dijahit turun melewati lingkaran A → B → C,
 * membelok di sisi luar lingkaran D (jenisnya tidak sesuai), lalu masuk ke kotak Total paket.
 * Setiap kali benang sampai di satu penyedia, barisnya menyala dan total paket bertambah.
 *
 * Tanpa JS atau dengan prefers-reduced-motion, kartu langsung tampil dalam kondisi akhir.
 */

const DURASI = 2800; // ms, seluruh jahitan
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const halus = (t) => (t < 0.5 ? 2 * t * t : 1 - (-2 * t + 2) ** 2 / 2); // ease-in-out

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
    let titik = []; // [{ baris, panjang, kg, ditolak }] posisi tiap penyedia di sepanjang benang
    let progres = 0; // 0..1
    let selesai = false;

    function bangun() {
        const kotak = wadah.getBoundingClientRect();
        if (!kotak.width) return false;
        const pusat = baris.map((li) => {
            const b = li.querySelector('[data-jahit-simpul]').getBoundingClientRect();
            return { x: b.left - kotak.left + b.width / 2, y: b.top - kotak.top + b.height / 2, r: b.width / 2 };
        });
        const k = akhir.getBoundingClientRect();
        const x0 = pusat[0].x;
        const ujung = { x: x0, y: k.top - kotak.top + 10 };

        // Jalur: lurus menembus lingkaran yang diambil, melengkung di sisi luar lingkaran yang ditolak
        let d = `M${x0.toFixed(1)} ${(pusat[0].y - pusat[0].r - 14).toFixed(1)}`;
        const potong = []; // panjang path sampai tiap penyedia
        baris.forEach((li, i) => {
            const p = pusat[i];
            if (li.dataset.kg === '0') {
                const kiri = p.x - p.r - 12;
                d += ` L${x0.toFixed(1)} ${(p.y - p.r - 18).toFixed(1)}`;
                d += ` C${x0.toFixed(1)} ${(p.y - p.r - 4).toFixed(1)} ${kiri.toFixed(1)} ${(p.y - p.r).toFixed(1)} ${kiri.toFixed(1)} ${p.y.toFixed(1)}`;
                potong.push(d);
                d += ` C${kiri.toFixed(1)} ${(p.y + p.r).toFixed(1)} ${x0.toFixed(1)} ${(p.y + p.r + 4).toFixed(1)} ${x0.toFixed(1)} ${(p.y + p.r + 18).toFixed(1)}`;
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
        isi.style.strokeDasharray = `${total} ${total}`;
        gambar();
        return true;
    }

    function gambar() {
        const panjang = progres * total;
        isi.style.strokeDashoffset = `${total - panjang}`;

        const p = isi.getPointAtLength(clamp(panjang, 0, total));
        const q = isi.getPointAtLength(clamp(panjang - 3, 0, total));
        const sudut = (Math.atan2(p.y - q.y, p.x - q.x) * 180) / Math.PI;
        jarum.setAttribute('transform', `translate(${p.x.toFixed(1)} ${p.y.toFixed(1)}) rotate(${sudut.toFixed(1)})`);
        jarum.toggleAttribute('data-sembunyi', progres <= 0 || progres >= 1);

        let kg = 0;
        let jumlah = 0;
        titik.forEach((t) => {
            const lewat = panjang >= t.panjang - 1;
            if (lewat && !t.li.hasAttribute('data-terjahit')) t.li.setAttribute('data-terjahit', '');
            if (lewat && !t.ditolak) {
                kg += t.kg;
                jumlah += 1;
            }
        });
        angka.textContent = progres >= 1 ? teksAkhir : `${kg} kg dari ${jumlah} penyedia`;
        if (progres >= 1 && !akhir.hasAttribute('data-terjahit')) akhir.setAttribute('data-terjahit', '');
    }

    function jalan() {
        const mulai = performance.now();
        const langkah = (sekarang) => {
            progres = halus(clamp((sekarang - mulai) / DURASI, 0, 1));
            gambar();
            if (progres < 1) requestAnimationFrame(langkah);
            else selesai = true;
        };
        requestAnimationFrame(langkah);
    }

    wadah.classList.add('jahit-siap');
    bangun();

    new ResizeObserver(() => bangun()).observe(wadah);
    document.fonts?.ready.then(() => bangun());

    const pengamat = new IntersectionObserver(
        (masuk) => {
            if (!masuk.some((e) => e.isIntersecting) || selesai) return;
            pengamat.disconnect();
            jalan();
        },
        { threshold: 0.5 },
    );
    pengamat.observe(wadah);
}

export function mulaiJahitPaket() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;
    document.querySelectorAll('[data-jahit-paket]').forEach(pasang);
}
