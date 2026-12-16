// Gulungan kain 3D di landing page. Hanya dimuat kalau halaman punya [data-kain],
// pengguna tidak meminta gerak dikurangi, dan browser mendukung WebGL.
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { mulaiBenangLangkah } from './benang-langkah.js';
import { mulaiStikerMencar } from './stiker-mencar.js';
import { mulaiKetikJudul } from './ketik-judul.js';
import { mulaiJahitPaket } from './jahit-paket.js';
import { mulaiGuntingKain } from './gunting-kain.js';
import { mulaiMeteranNota } from './meteran-nota.js';
import { mulaiMesinJahit } from './mesin-jahit.js';
import { skala } from './skala.js';

const wadahKain = document.querySelector('[data-kain]');
const gerakDikurangi = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function dukungWebGL() {
    try {
        const c = document.createElement('canvas');
        return !!(c.getContext('webgl2') || c.getContext('webgl'));
    } catch {
        return false;
    }
}

// Scroll halus di landing: posisi scroll diatur di requestAnimationFrame, jadi isi halaman,
// kain 3D, dan gulungan bergerak di frame yang sama (tidak tertinggal saat scroll cepat).
// Hanya untuk mouse/trackpad: di layar sentuh, scroll bawaan browser sudah halus dan Lenis tidak menghaluskan sentuhan.
const lenis = wadahKain && !gerakDikurangi && window.matchMedia('(pointer: fine)').matches ? new Lenis({ autoRaf: true, lerp: 0.11, anchors: { offset: -96 * skala() } }) : null;

// Three.js (~134 kB gzip) dan WebGL baru disiapkan saat pengunjung mulai berinteraksi
// (scroll, gerak kursor, sentuh, keyboard). Sebelum itu gulungan CSS statis yang tampil,
// jadi halaman pertama terbuka tanpa beban WebGL. Pengecekan WebGL juga ditunda karena
// membuat konteks WebGL itu sendiri cukup mahal.
if (wadahKain && !gerakDikurangi) {
    // Event 'scroll' sengaja tidak dipakai: scroll otomatis browser (misalnya membuka URL #fitur)
    // bukan interaksi pengunjung dan tidak boleh memicu pemuatan WebGL.
    const pemicu = ['wheel', 'pointermove', 'pointerdown', 'touchstart', 'keydown'];
    let sudah = false;

    const muatKain = () => {
        if (sudah) return;
        sudah = true;
        pemicu.forEach((n) => window.removeEventListener(n, muatKain));
        if (!dukungWebGL()) {
            document.documentElement.classList.remove('kain-js');
            return;
        }
        import('./kain-gulung.js')
            .then(({ mulaiGulunganKain }) => mulaiGulunganKain(wadahKain, lenis))
            .catch(() => document.documentElement.classList.remove('kain-3d', 'kain-js'));
    };

    pemicu.forEach((n) => window.addEventListener(n, muatKain, { passive: true }));
} else {
    document.documentElement.classList.remove('kain-js');
}

// Potongan kain di hero: miring mengikuti kursor dan kilapnya ikut bergeser
if (!gerakDikurangi && window.matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('.kartu-kipas').forEach((kartu) => {
        const kain = kartu.querySelector('.potongan-kain');
        kartu.addEventListener('pointermove', (ev) => {
            const b = kain.getBoundingClientRect();
            const x = (ev.clientX - b.left) / b.width;
            const y = (ev.clientY - b.top) / b.height;
            kain.style.setProperty('--ry', `${(x - 0.5) * 22}deg`);
            kain.style.setProperty('--rx', `${(0.5 - y) * 22}deg`);
            kain.style.setProperty('--mx', `${x * 100}%`);
            kain.style.setProperty('--my', `${y * 100}%`);
        });
        kartu.addEventListener('pointerleave', () => {
            ['--rx', '--ry', '--mx', '--my'].forEach((v) => kain.style.removeProperty(v));
        });
    });
}

// Header jadi bar mengambang setelah halaman di-scroll
const header = document.querySelector('[data-header]');
if (header) {
    const cekGulir = () => header.toggleAttribute('data-gulir', window.scrollY > 24);
    cekGulir();
    window.addEventListener('scroll', cekGulir, { passive: true });
}

// Cara kerjanya: benang terjahit dari langkah ke langkah mengikuti scroll
mulaiBenangLangkah();

// Hero: stiker di sudut judul memencar ke kiri-kanan saat di-scroll
mulaiStikerMencar();

// Contoh kasus: judul diketik huruf demi huruf saat masuk layar
mulaiKetikJudul();

// Contoh kasus: benang menjahit penyedia yang diambil lalu masuk ke total paket
mulaiJahitPaket();

// Untuk penyedia: gunting memotong melingkari kotak di kain kanvas mengikuti scroll
mulaiGuntingKain();

// Dampak: meteran jahit melingkari nota, terhampar dan tergulung mengikuti scroll
mulaiMeteranNota();

// Ajakan daftar: kain dari mesin jahit diteruskan sampai gulungan kain di bawah
mulaiMesinJahit();
