/**
 * Gulungan kain 3D yang terbentang mengikuti scroll.
 *
 * Semua digambar Three.js dengan kamera perspektif yang dipetakan 1:1 ke piksel CSS:
 * - Kain yang sudah terbentang adalah mesh bergelombang yang menempel ke halaman
 *   (koordinatnya mengikuti posisi halaman), digambar di canvas belakang (di bawah isi).
 * - Gulungannya digambar di canvas depan supaya selalu terlihat di atas isi.
 * Kedua canvas memakai kamera yang sama, jadi kain dan gulungan menyambung.
 *
 * Gulungan mengikuti scroll dengan sedikit inersia, berputar, dan mengecil karena
 * kainnya terus terbentang. Di ujung halaman ia berhenti di atas footer.
 * Rendering berhenti sendiri saat tidak ada gerakan.
 */
import {
    BufferAttribute,
    BufferGeometry,
    CanvasTexture,
    CylinderGeometry,
    DirectionalLight,
    DoubleSide,
    Group,
    HemisphereLight,
    Mesh,
    MeshBasicMaterial,
    MeshPhysicalMaterial,
    MeshStandardMaterial,
    PerspectiveCamera,
    PlaneGeometry,
    RepeatWrapping,
    Scene,
    SRGBColorSpace,
    WebGLRenderer,
} from 'three';

import { skala as skalaRem } from './skala.js';

const WARNA = {
    biruTipis: '#E4F0F2',
    linen: '#F2F5F2', // krem 65% + biru tipis 35%, sama dengan --kain-warna di app.css
    biru: '#BFDDE2',
    tealLogo: '#86B3BF',
    teal: '#2F5E6B',
};

const FOV = 30;
const UBIN = 128 * skalaRem(); // tinggi satu ubin tekstur tenunan (px, ikut ukuran dasar halaman)
const KOLOM = 24;
const BARIS = 90;
const PUDAR = 48 * skalaRem(); // panjang bagian awal kain yang memudar ke latar (px, ikut ukuran dasar halaman)

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const halus = (t) => { t = clamp(t, 0, 1); return t * t * (3 - 2 * t); };

/** Satu ubin kain selebar jalur: tenunan + pita tepi + jahitan merah. Diulang ke arah panjang. */
function gambarUbinKain(lebar, skala) {
    const c = document.createElement('canvas');
    const w = (c.width = Math.min(4096, Math.round(lebar * skala)));
    const h = (c.height = Math.round(UBIN * skala));
    const s = w / lebar;
    const g = c.getContext('2d');

    g.fillStyle = WARNA.linen;
    g.fillRect(0, 0, w, h);

    g.fillStyle = 'rgba(47,94,107,0.06)';
    for (let x = 0; x < w; x += 4 * s) g.fillRect(x, 0, s, h);
    g.fillStyle = 'rgba(47,94,107,0.045)';
    for (let y = 0; y < h; y += 4 * s) g.fillRect(0, y, w, s);

    // sedikit serat acak supaya tidak terlihat seperti grid digital
    for (let i = 0; i < 900; i++) {
        g.fillStyle = Math.random() < 0.5 ? 'rgba(255,255,255,0.35)' : 'rgba(47,94,107,0.06)';
        g.fillRect(Math.random() * w, Math.random() * h, (2 + Math.random() * 6) * s, s);
    }

    g.fillStyle = WARNA.biru;
    g.fillRect(0, 0, 8 * s, h);
    g.fillRect(w - 8 * s, 0, 8 * s, h);

    g.fillStyle = 'rgba(229,57,53,0.6)';
    // Jalur lebih sempit dari lebar penuh (1224): jahitan dekat pita tepi supaya tidak menabrak teks, sama dengan .kain-jalur di app.css
    const tepi = lebar < 1224 ? 10 : 18;
    for (let y = 0; y < h; y += 12 * s) {
        g.fillRect(tepi * s, y, 2 * s, 6 * s);
        g.fillRect(w - (tepi + 2) * s, y, 2 * s, 6 * s);
    }
    return c;
}

function teksturDari(canvas) {
    const t = new CanvasTexture(canvas);
    t.colorSpace = SRGBColorSpace;
    t.wrapT = RepeatWrapping;
    t.anisotropy = 8;
    return t;
}

/** Ujung gulungan: lapisan kain yang melingkar. */
function teksturUjung() {
    const c = document.createElement('canvas');
    c.width = c.height = 256;
    const g = c.getContext('2d');
    g.fillStyle = WARNA.tealLogo;
    g.fillRect(0, 0, 256, 256);
    for (let r = 126, i = 0; r > 16; r -= 3.2, i++) {
        g.beginPath();
        g.arc(128, 128, r, 0, Math.PI * 2);
        g.strokeStyle = i % 2 ? 'rgba(255,255,255,0.32)' : 'rgba(34,49,47,0.18)';
        g.lineWidth = 1.4;
        g.stroke();
    }
    const t = new CanvasTexture(c);
    t.colorSpace = SRGBColorSpace;
    return t;
}

function teksturBayangan() {
    const c = document.createElement('canvas');
    c.width = 256;
    c.height = 64;
    const g = c.getContext('2d');
    g.translate(128, 32);
    g.scale(4, 1);
    const grad = g.createRadialGradient(0, 0, 0, 0, 0, 32);
    grad.addColorStop(0, 'rgba(34,49,47,0.42)');
    grad.addColorStop(1, 'rgba(34,49,47,0)');
    g.fillStyle = grad;
    g.fillRect(-32, -32, 64, 64);
    return new CanvasTexture(c);
}

function buatCanvas(z) {
    const c = document.createElement('canvas');
    c.setAttribute('aria-hidden', 'true');
    Object.assign(c.style, { position: 'fixed', inset: '0', zIndex: String(z), pointerEvents: 'none' });
    document.body.appendChild(c);
    return c;
}

function buatRenderer(canvas) {
    const r = new WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    r.setPixelRatio(
    Math.min(window.devicePixelRatio || 1, 1.25)
);
    return r;
}

function pasangCahaya(scene) {
    scene.add(new HemisphereLight('#ffffff', '#D9E6E8', 1.9));
    const matahari = new DirectionalLight('#FFF8EE', 1.7);
    matahari.position.set(-0.45, 0.9, 1);
    scene.add(matahari);
    const pantul = new DirectionalLight(WARNA.biru, 0.8);
    pantul.position.set(0.6, -0.4, 0.6);
    scene.add(pantul);
}

export function mulaiGulunganKain(wadah, lenis = null) {
    const anchor = wadah.querySelector('[data-kain-anchor]');
    const jalur = wadah.querySelector('[data-kain-jalur]');
    const akhir = document.querySelector('[data-kain-akhir]');
    const isi = wadah.querySelector('[data-kain-isi]');
    if (!anchor || !jalur) return;
    if (akhir) akhir.style.transition = 'opacity .6s ease, transform .6s cubic-bezier(.2,.8,.2,1)';

    const rBelakang = buatRenderer(buatCanvas(1));
    const rDepan = buatRenderer(buatCanvas(15));
    // Membatasi area animasi kain agar tidak masuk ke hero
function buatPembatas(renderer, zIndex) {
    const pembatas = document.createElement('div');

    Object.assign(pembatas.style, {
        position: 'absolute',
        inset: '0',
        pointerEvents: 'none',
        zIndex: String(zIndex),
        clipPath: 'inset(100% 0 0 0)',
    });

    pembatas.setAttribute('aria-hidden', 'true');

    wadah.appendChild(pembatas);
    pembatas.appendChild(renderer.domElement);

    return pembatas;
}

const batasKain = buatPembatas(rBelakang, 1);
const batasGulungan = buatPembatas(rDepan, 15);
const penutup = document.createElement('div');

Object.assign(penutup.style, {
    position: 'fixed',
    inset: '0',
    background: 'var(--color-krem, #FAF7F2)',
    pointerEvents: 'none',
    zIndex: '1',
});

batasGulungan.prepend(penutup);
    const sBelakang = new Scene();
    const sDepan = new Scene();
    pasangCahaya(sBelakang);
    pasangCahaya(sDepan);
    const kamera = new PerspectiveCamera(FOV, 1, 10, 10000);

    // ---------- Kain terbentang (mesh yang diperbarui tiap frame) ----------
    const nVert = (KOLOM + 1) * (BARIS + 1);
    const posisi = new Float32Array(nVert * 3);
    const uv = new Float32Array(nVert * 2);
    const indeks = [];
    for (let i = 0; i < BARIS; i++) {
        for (let j = 0; j < KOLOM; j++) {
            const a = i * (KOLOM + 1) + j;
            const b = a + KOLOM + 1;
            indeks.push(a, b, a + 1, b, b + 1, a + 1);
        }
    }
    const geoKain = new BufferGeometry();
    geoKain.setAttribute('position', new BufferAttribute(posisi, 3));
    geoKain.setAttribute('uv', new BufferAttribute(uv, 2));
    geoKain.setIndex(indeks);

    const bahanKain = new MeshPhysicalMaterial({
        roughness: 0.9,
        sheen: 1,
        sheenRoughness: 0.45,
        sheenColor: WARNA.biruTipis,
        side: DoubleSide,
    });
    const kain = new Mesh(geoKain, bahanKain);
    kain.frustumCulled = false;
    sBelakang.add(kain);

    const bayangan = new Mesh(
        new PlaneGeometry(1, 1),
        new MeshBasicMaterial({ map: teksturBayangan(), transparent: true, depthWrite: false }),
    );
    sBelakang.add(bayangan);

    // ---------- Gulungan ----------
    const gPosisi = new Group();
    const gYaw = new Group();
    const gPutar = new Group();
    gPosisi.add(gYaw);
    gYaw.add(gPutar);
    sDepan.add(gPosisi);
    // Gulungan kecil di ujung awal kain (seperti gagang gulungan naskah), menempel di halaman
    const gPangkal = new Group();
    sDepan.add(gPangkal);
    let pangkal = null;
    let rPangkal = 0;
    const ujung = new MeshStandardMaterial({ map: teksturUjung(), roughness: 0.9 });
    let gulungan = null;
    let poros = null;

    let vw = 0, vh = 0, W = 0, r0 = 0, rc = 0;
    let anchorY = 0, akhirY = 0, panjangMaks = 1;
    let isiAtas = 0, isiTinggi = 0;

    function bangun() {
        if (gulungan) {
            gulungan.geometry.dispose();
            gulungan.material[0].map.dispose();
            gulungan.material[0].dispose();
            gPutar.remove(gulungan);
            poros.geometry.dispose();
            gYaw.remove(poros);
            bahanKain.map.dispose();
        }

        const ubin = gambarUbinKain(W, Math.min(rDepan.getPixelRatio(), 1.75));
        bahanKain.map = teksturDari(ubin);
        bahanKain.needsUpdate = true;

        const geo = new CylinderGeometry(r0, r0, W, 120, 1, true);
        // Tukar u/v: u = arah lebar kain, v = keliling. Jadi teksturnya sama dengan kain terbentang.
        const uvs = geo.attributes.uv;
        for (let i = 0; i < uvs.count; i++) {
            const u = uvs.getX(i);
            uvs.setXY(i, uvs.getY(i), u);
        }
        const tRol = teksturDari(ubin);
        tRol.repeat.set(1, (2 * Math.PI * r0) / UBIN);

        gulungan = new Mesh(geo, [
            new MeshPhysicalMaterial({ map: tRol, roughness: 0.85, sheen: 1, sheenRoughness: 0.45, sheenColor: WARNA.biruTipis }),
        ]);
        geo.clearGroups();
        geo.addGroup(0, Infinity, 0);
        gulungan.rotation.z = Math.PI / 2;

        // Tutup ujung gulungan
        const tutup = new CylinderGeometry(r0, r0, W, 120, 1, false);
        tutup.clearGroups();
        const nSisi = 120 * 6;
        tutup.addGroup(nSisi, Infinity, 0);
        const mTutup = new Mesh(tutup, [ujung]);
        gulungan.add(mTutup);
        gPutar.add(gulungan);

        poros = new Mesh(
            new CylinderGeometry(rc * 0.78, rc * 0.78, W + 24, 40),
            new MeshStandardMaterial({ color: WARNA.teal, roughness: 0.55 }),
        );
        poros.rotation.z = Math.PI / 2;
        gYaw.add(poros);

        if (pangkal) {
            pangkal.geometry.dispose();
            pangkal.material[0].map.dispose();
            pangkal.material[0].dispose();
            gPangkal.remove(pangkal);
        }
        rPangkal = Math.max(7, r0 * 0.15);
        const geoP = new CylinderGeometry(rPangkal, rPangkal, W, 48, 1, false);
        const uvP = geoP.attributes.uv;
        for (let i = 0; i < 49 * 2; i++) {
            const u = uvP.getX(i);
            uvP.setXY(i, uvP.getY(i), u);
        }
        const tP = teksturDari(ubin);
        tP.repeat.set(1, (2 * Math.PI * rPangkal) / UBIN);
        const sisiP = new MeshPhysicalMaterial({ map: tP, roughness: 0.85, sheen: 1, sheenRoughness: 0.45, sheenColor: WARNA.biruTipis });
        const ujungP = new MeshStandardMaterial({ color: WARNA.tealLogo, roughness: 0.8 });
        geoP.clearGroups();
        geoP.addGroup(0, 48 * 6, 0);
        geoP.addGroup(48 * 6, Infinity, 1);
        pangkal = new Mesh(geoP, [sisiP, ujungP]);
        pangkal.rotation.z = Math.PI / 2;
        gPangkal.add(pangkal);
    }

    function ukur() {
        const sy = window.scrollY;
        vw = document.documentElement.clientWidth;
        vh = window.innerHeight;

        const kotak = anchor.getBoundingClientRect();
        const rBaru = Math.round(kotak.height / 2);
        const wBaru = Math.round(jalur.offsetWidth);
        anchorY = kotak.top + sy + rBaru;
        // Batas permanen di bawah empat foto kain
const posisiWadah = wadah.getBoundingClientRect();

const batasAwal = Math.max(
    0,
    kotak.top - posisiWadah.top
);

batasGulungan.style.clipPath =
    `inset(${batasAwal}px 0 0 0)`;

batasKain.style.clipPath =
    `inset(${batasAwal + rBaru}px 0 0 0)`;
        rc = Math.max(12, rBaru * 0.34);
        const batas = akhir ? akhir.getBoundingClientRect().top + sy : wadah.getBoundingClientRect().bottom + sy;
        akhirY = batas - rc - 10;
        panjangMaks = Math.max(1, akhirY - anchorY);
        jalur.style.setProperty('--kain-top', `${anchorY + PUDAR - (wadah.getBoundingClientRect().top + sy)}px`);
        if (isi) {
            isiAtas = isi.getBoundingClientRect().top + sy;
            isiTinggi = isi.offsetHeight;
        }

        for (const r of [rBelakang, rDepan]) r.setSize(vw, vh);
        kamera.aspect = vw / vh;
        kamera.position.set(0, 0, vh / 2 / Math.tan((FOV * Math.PI) / 360));
        kamera.updateProjectionMatrix();

        if (rBaru !== r0 || wBaru !== W) {
            r0 = rBaru;
            W = wBaru;
            bangun();
        }
    }

    // Ubah koordinat halaman (px) ke dunia 3D, dengan scroll saat ini
    const keY = (yHalaman, sy) => -(yHalaman - sy - vh / 2);

    let sHalus = window.scrollY;
    // Kursor: kain menggelembung lembut di sekitar kursor
    let kursorX = -9999, kursorY = -9999, kuatKursor = 0, targetKursor = 0;
    let terakhirGerak = performance.now();
    let waktuSebelum = performance.now();
    let jadwal = 0;

    function minta() {
        if (!jadwal) jadwal = requestAnimationFrame(gambar);
    }

    function gambar(t) {
        jadwal = 0;
        const dt = Math.min(64, t - waktuSebelum);
        waktuSebelum = t;
        const sy = window.scrollY;

        // Inersia: gulungan menyusul scroll, tidak menempel kaku
        // Posisi gulungan dihitung langsung dari scroll (tanpa jeda), jadi saat di-scroll
        // naik atau turun gulungan selalu tepat di ujung kain dan tidak menabrak isi.
        sHalus = sy;

        const parkir = vh - r0 - 24;

const yHalamanRol = clamp(
    sy + parkir,
    anchorY,
    akhirY
);

const e = 1;
        penutup.style.top = Math.max(0, yHalamanRol - sy) + 'px';      
          
        const L = yHalamanRol - anchorY;
        const k = (r0 * r0 - rc * rc) / panjangMaks;
        const r = Math.sqrt(Math.max(rc * rc, r0 * r0 - k * L));
        const sudut = k > 0 ? (2 * (r0 - r)) / k : L / r0;
        const diHero = 1 - e;
        kuatKursor += (targetKursor - kuatKursor) * (1 - Math.exp(-dt / 160));
        const kx = kursorX - vw / 2;
        const ky = kursorY + sy; // posisi kursor dalam koordinat halaman

        // ---------- kain terbentang ----------
        const atas = Math.max(anchorY, sy - 160);
        const bawah = yHalamanRol;
        kain.visible = bawah - atas > 2;
        // Ujung awal kain memudar ke latar lewat mask CSS pada canvas belakang
        // (material tetap opaque supaya warna dan lipatan kain tidak ikut pucat).
        const yAwal = anchorY - sy;
        rBelakang.domElement.style.maskImage = rBelakang.domElement.style.webkitMaskImage =
            `linear-gradient(to bottom, transparent ${yAwal}px, #000 ${yAwal + PUDAR}px)`;
        if (kain.visible) {
            const waktu = t * 0.001;
            for (let i = 0; i <= BARIS; i++) {
                const py = atas + ((bawah - atas) * i) / BARIS;
                const dariRol = bawah - py;
                const dariAwal = py - anchorY;
                const gelombang = halus(dariRol / 220); // rata saat masuk ke gulungan
                const tenang = halus(dariAwal / 260); // rata di dekat pangkal supaya menyambung
                for (let j = 0; j <= KOLOM; j++) {
                    const u = j / KOLOM;
                    const n = i * (KOLOM + 1) + j;
                    const lipat =
                        13 * Math.sin(py * 0.0105 + waktu * 0.9 + u * 1.6) +
                        7 * Math.sin(py * 0.0042 - waktu * 0.55 + u * 4.2) +
                        4 * Math.sin(py * 0.023 + u * 9 + waktu * 1.3);
                    const geser = 7 * Math.sin(py * 0.0055 + waktu * 0.7);
                    posisi[n * 3] = (u - 0.5) * W + geser * gelombang * tenang;
                    posisi[n * 3 + 1] = keY(py, sy);
                    // menuju gulungan, kain naik ke sisi belakang gulungan
                    let gembung = 0;
                    if (kuatKursor > 0.01) {
                        const dx = (u - 0.5) * W - kx;
                        const dy = py - ky;
                        const d2 = dx * dx + dy * dy;
                        if (d2 < 90000) gembung = kuatKursor * 44 * Math.exp(-d2 / 16000) * (1 + 0.15 * Math.sin(Math.sqrt(d2) * 0.05 - waktu * 4));
                    }
                    posisi[n * 3 + 2] = lipat * gelombang * tenang + (1 - gelombang) * r * 0.6 + gembung * tenang;
                    uv[n * 2] = u;
                    uv[n * 2 + 1] = -py / UBIN;
                }
            }
            geoKain.attributes.position.needsUpdate = true;
            geoKain.attributes.uv.needsUpdate = true;
            geoKain.computeVertexNormals();
        }

        // ---------- gulungan ----------
        const bob = diHero * 7 * Math.sin(t / 1100);
        gPosisi.position.set(0, keY(yHalamanRol, sy) + bob, r);
        // Gulungan lebih dekat ke kamera (z = r); perkecil sedikit supaya lebarnya pas dengan kain
        gPosisi.scale.x = (kamera.position.z - r) / kamera.position.z;

        gPangkal.position.set(0, keY(anchorY, sy), rPangkal);
        gPangkal.scale.x = (kamera.position.z - rPangkal) / kamera.position.z;
        // Ujung awal kain dibuat memudar ke latar, jadi tidak ada gulungan kecil yang menempel di bawah foto kain
        gPangkal.visible = false;
        gPutar.rotation.x = sudut;
        gPutar.scale.set(1, r / r0, r / r0);
        gYaw.rotation.y = diHero * (0.14 + 0.035 * Math.sin(t / 1500));
        gYaw.rotation.z = diHero * 0.025 * Math.sin(t / 1900);

        bayangan.scale.set(W * 1.06, r * (1.5 - diHero * 0.4), 1);
        bayangan.position.set(0, keY(yHalamanRol, sy) - r * 0.55 - bob * 0.3, 1);
        bayangan.material.opacity = 1 - diHero * 0.35;

        jalur.style.setProperty('--kain-panjang', `${Math.max(0, L - PUDAR)}px`);
        // Isi halaman hanya terlihat di bagian kain yang sudah terbentang (di atas gulungan)
        if (isi) {
    const terbuka = Math.max(0, yHalamanRol - isiAtas);

    isi.style.clipPath =
        `inset(0 0 max(0px, 100% - ${terbuka}px) 0)`;
}
        if (akhir) {
            const selesai = L >= panjangMaks - 2;
            akhir.style.opacity = selesai ? '1' : '0';
            akhir.style.transform = selesai ? 'none' : 'translateY(16px)';
        }

        rBelakang.render(sBelakang, kamera);
        rDepan.render(sDepan, kamera);

        const bergerak = kuatKursor > 0.01 || sy !== sHalus || t - terakhirGerak < 2500 || diHero > 0;
        // Berhenti menggambar kalau gulungan dan kain sedang di luar layar (misalnya di hero sebelum di-scroll)
        const diLayar = yHalamanRol - sy - r0 * 1.4 < vh;
        if (bergerak && diLayar && !document.hidden) minta();
    }

    ukur();
    document.documentElement.classList.add('kain-3d');
    minta();

    const aktif = () => { terakhirGerak = performance.now(); minta(); };
    if (window.matchMedia('(pointer: fine)').matches) {
        window.addEventListener('pointermove', (ev) => {
            kursorX = ev.clientX;
            kursorY = ev.clientY;
            const xHalaman = ev.clientX - vw / 2;
            const yHalaman = ev.clientY + window.scrollY;
            const diKain = Math.abs(xHalaman) < W / 2 && yHalaman > anchorY && yHalaman < sHalus + vh;
            targetKursor = diKain ? 1 : 0;
            aktif();
        }, { passive: true });
        document.addEventListener('pointerleave', () => { targetKursor = 0; aktif(); });
    }
   if (lenis) {
    lenis.on('scroll', aktif);
}
    window.addEventListener('scroll', aktif, { passive: true });
    window.addEventListener('resize', () => { ukur(); aktif(); });
    document.addEventListener('visibilitychange', aktif);
    new ResizeObserver(() => { ukur(); aktif(); }).observe(document.body);
}
