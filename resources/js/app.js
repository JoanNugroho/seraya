// Gulungan kain 3D di landing page. Hanya dimuat kalau halaman punya [data-kain],
// pengguna tidak meminta gerak dikurangi, dan browser mendukung WebGL.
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

if (wadahKain && !gerakDikurangi && dukungWebGL()) {
    import('./kain-gulung.js')
        .then(({ mulaiGulunganKain }) => mulaiGulunganKain(wadahKain))
        .catch(() => document.documentElement.classList.remove('kain-3d'));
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
