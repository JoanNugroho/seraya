// Interaksi kecil halaman aplikasi (setelah login). Tanpa library.

// Menu ponsel: tombol "Menu" membuka/menutup panel; Escape menutup dan fokus kembali ke tombol.
const tombolMenu = document.querySelector('[data-menu-tombol]');
const panelMenu = document.getElementById('menu-ponsel');

if (tombolMenu && panelMenu) {
    const atur = (buka) => {
        tombolMenu.setAttribute('aria-expanded', String(buka));
        panelMenu.hidden = !buka;
    };

    tombolMenu.addEventListener('click', () => atur(panelMenu.hidden));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panelMenu.hidden) {
            atur(false);
            tombolMenu.focus();
        }
    });

    // Panel ditutup otomatis saat layar melebar ke ukuran desktop.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => e.matches && atur(false));
}

// Konfirmasi: <form data-konfirmasi="Hapus penawaran ini?"> membuka dialog sebelum dikirim.
// Tanpa JavaScript (atau tanpa dukungan <dialog>), form terkirim seperti biasa.
const dialog = document.querySelector('[data-dialog-konfirmasi]');

if (dialog && typeof dialog.showModal === 'function') {
    let formTertunda = null;

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.konfirmasi || form.dataset.terkonfirmasi) {
            return;
        }
        e.preventDefault();
        formTertunda = form;
        dialog.querySelector('[data-pesan]').textContent = form.dataset.konfirmasi;
        dialog.returnValue = '';
        dialog.showModal();
        dialog.querySelector('[data-tombol-ya]').focus();
    });

    dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'ya' && formTertunda) {
            formTertunda.dataset.terkonfirmasi = '1';
            formTertunda.requestSubmit();
        }
        formTertunda = null;
    });
}

// Tombol "Tampilkan" pada input password: mengganti type password/text dan aria-pressed.
document.querySelectorAll('[data-tampilkan-password]').forEach((tombol) => {
    const input = document.getElementById(tombol.getAttribute('aria-controls'));
    if (!input) return;

    tombol.classList.replace('hidden', 'grid');
    tombol.addEventListener('click', () => {
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        tombol.setAttribute('aria-pressed', String(tampil));
    });
});

// Form penawaran: label satuan di samping jumlah dan harga ikut berubah saat satuan dipilih.
const sumberSatuan = document.querySelector('[data-satuan-sumber]');
if (sumberSatuan) {
    const perbarui = () => {
        const label = sumberSatuan.value ? sumberSatuan.selectedOptions[0].textContent.trim() : 'satuan';
        document.querySelectorAll('[data-akhiran][data-pola]').forEach((el) => {
            el.textContent = el.dataset.pola.replace('{satuan}', label);
        });
    };
    sumberSatuan.addEventListener('change', perbarui);
}

// Pratinjau foto yang dipilih + peringatan awal (jumlah dan ukuran). Validasi tetap dilakukan server.
document.querySelectorAll('[data-pratinjau-foto]').forEach((input) => {
    const bagian = input.closest('fieldset') ?? document;
    const wadah = bagian.querySelector('[data-pratinjau-wadah]');
    const peringatan = bagian.querySelector('[data-pratinjau-peringatan]');
    const sisa = Number(input.dataset.sisa || 0);
    const maksByte = Number(input.dataset.maksKb || 2048) * 1024;
    let urlLama = [];

    input.addEventListener('change', () => {
        urlLama.forEach((u) => URL.revokeObjectURL(u));
        urlLama = [];
        wadah.replaceChildren();

        const file = [...input.files];
        file.forEach((f, i) => {
            const url = URL.createObjectURL(f);
            urlLama.push(url);
            const li = document.createElement('li');
            li.className = 'overflow-hidden rounded-xl border border-garis';
            const img = document.createElement('img');
            img.src = url;
            img.alt = `Pratinjau foto ${i + 1}: ${f.name}`;
            img.className = 'aspect-[4/3] w-full object-cover';
            li.append(img);
            wadah.append(li);
        });

        const pesan = [];
        if (file.length > sisa) pesan.push(`Kamu memilih ${file.length} foto, padahal hanya bisa tambah ${sisa}.`);
        const besar = file.filter((f) => f.size > maksByte);
        if (besar.length) pesan.push(`${besar.length} foto lebih dari 2 MB dan akan ditolak.`);
        peringatan.textContent = pesan.join(' ');
        peringatan.hidden = pesan.length === 0;
    });
});

// Urutan, pencarian, dan filter menggunakan satu formulir GET.
const jenisAktif = document.querySelector('.pita-kain a[aria-current]');
if (jenisAktif) {
    const pita = jenisAktif.parentElement;
    const posisi = jenisAktif.getBoundingClientRect();
    const batas = pita.getBoundingClientRect();
    if (posisi.right > batas.right || posisi.left < batas.left) {
        pita.scrollLeft += posisi.left - batas.left + (posisi.width - batas.width) / 2;
    }
}

document.querySelector('[data-urut]')?.addEventListener('change', (event) => {
    event.target.form.requestSubmit();
});

const tombolFilter = document.querySelector('[data-filter-tombol]');
const panelFilter = document.querySelector('[data-panel-filter]');
if (tombolFilter && panelFilter) {
    tombolFilter.addEventListener('click', () => {
        const buka = !panelFilter.hasAttribute('data-terbuka');
        panelFilter.toggleAttribute('data-terbuka', buka);
        tombolFilter.setAttribute('aria-expanded', String(buka));
        if (buka) panelFilter.querySelector('select, input')?.focus();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && panelFilter.hasAttribute('data-terbuka') && panelFilter.contains(document.activeElement)) {
            panelFilter.removeAttribute('data-terbuka');
            tombolFilter.setAttribute('aria-expanded', 'false');
            tombolFilter.focus();
        }
    });
}

// Form kebutuhan: baris atribut yang nilainya masih kosong ditandai data-kosong
// (sakelar "Wajib" diredupkan dan diberi keterangan; tetap bisa diklik, data terkirim apa adanya).
document.querySelectorAll('[data-atribut]').forEach((baris) => {
    const isian = [...baris.querySelectorAll('input:not([type=checkbox]), select')];
    const periksa = () => baris.toggleAttribute('data-kosong', isian.every((el) =>
        (el.type === 'radio' && !el.checked) || el.value.trim() === ''));
    isian.forEach((el) => el.addEventListener('input', periksa));
    isian.forEach((el) => el.addEventListener('change', periksa));
    periksa();
});

// Koordinat kartu dan dialog memakai viewport yang sama, termasuk setelah scroll.
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)');
// Foto berpindah dari sampel yang dipilih. Isi kartu menyusul tanpa meregangkan huruf.
function gerakKartu(dialog, kartu, tutup = false) {
    if (kurangiGerak.matches || !dialog.animate) return null;

    const artikel = dialog.querySelector('article');
    const foto = kartu.querySelector('.db-art, .foto-kain, .carik') ?? kartu;
    const visual = dialog.querySelector('.panel-visual');
    const asal = foto.getBoundingClientRect();
    const tujuan = visual.querySelector('.foto-kain') ?? visual;
    const akhir = tujuan.getBoundingClientRect();
    const tampak = asal.bottom > 0 && asal.top < innerHeight && asal.width && akhir.width && akhir.height;
    const lebar = tujuan.offsetWidth;
    const tinggi = tujuan.offsetHeight;
    const putaran = getComputedStyle(tujuan).transform;
    const pusat = dialog.getBoundingClientRect();
    const dx = asal.x + asal.width / 2 - pusat.x - pusat.width / 2;
    const dy = asal.y + asal.height / 2 - pusat.y - pusat.height / 2;
    const waktu = tutup ? 305 : 560;
    const efek = [];
    function putar(el, frames) {
        const anim = el.animate(frames, {
            duration: waktu, easing: 'cubic-bezier(.33,0,.23,1)',
            direction: tutup ? 'reverse' : 'normal',
        });
        efek.push(anim);
        return anim;
    }
    const dari = tampak ? 'translate(' + dx + 'px,' + dy + 'px) scale(.32)' : 'scale(.88)';
    dialog.classList.add('kartu-bergerak');
    const utama = putar(artikel, [
        { transform: dari, opacity: 0 },
        { transform: dari, opacity: 0, offset: .14 },
        { transform: 'scale(1.015)', opacity: 1, offset: .84 },
        { transform: 'none', opacity: 1 },
    ]);

    // Gunakan bitmap yang sudah ada di halaman, termasuk selama foto dialog masih dimuat.
    let salinan;
    const img = foto.querySelector('img');
    if (tampak && img && img.complete && img.naturalWidth && visual.querySelector('img')) {
        salinan = document.createElement('img');
        salinan.src = img.currentSrc || img.src;
        salinan.alt = '';
        salinan.className = 'sampel-terbang';
        // Ukuran akhir diambil sebelum transformasi artikel.
        Object.assign(salinan.style, {
            left: (akhir.x - pusat.x + (akhir.width - lebar) / 2) + 'px',
            top: (akhir.y - pusat.y + (akhir.height - tinggi) / 2) + 'px',
            width: lebar + 'px', height: tinggi + 'px',
        });
        dialog.append(salinan);
        const x = asal.x + asal.width / 2 - akhir.x - akhir.width / 2;
        const y = asal.y + asal.height / 2 - akhir.y - akhir.height / 2;
        const start = 'translate(' + x + 'px,' + y + 'px) scale(' + asal.width / lebar + ',' + asal.height / tinggi + ')';
        putar(salinan, [
            { transform: start, opacity: 1 },
            { transform: start + ' rotate(-3deg) scale(1.07)', opacity: 1, offset: .12 },
            { transform: putaran, opacity: 1, offset: .77 },
            { transform: putaran, opacity: 0 },
        ]);
    }
    let bersih = false;
    const selesai = () => {
        if (bersih) return;
        bersih = true;
        dialog.classList.remove('kartu-bergerak');
        salinan?.remove();
    };
    return {
        finished: utama.finished.then(selesai, selesai),
        cancel() {
            efek.forEach(anim => anim.cancel());
            selesai();
        },
    };
}

// Kelompok navigasi mengikuti rak dan filter aktif.
const rak = new Map();
document.querySelectorAll('[data-panel-kartu]').forEach((tautan) => {
    const kelompok = tautan.closest('[data-rak]') ?? document;
    if (!rak.has(kelompok)) rak.set(kelompok, []);
    rak.get(kelompok).push(tautan);
});

rak.forEach((kartu) => {
    const panel = kartu.map(el => document.getElementById(el.dataset.panelKartu));
    if (panel.some(el => !el?.showModal)) return;

    // Satu dialog untuk satu rak. Pindah isi asli agar form dan input tetap tersimpan.
    const layar = document.createElement('dialog');
    const isi = panel.map(el => el.querySelector('article'));
    const gambar = isi.map(el => el.querySelector('.panel-visual img'));
    let aktif = -1;
    let tujuan = -1;
    let gerak;
    let menutup = false;
    let urutan = 0;
    let galat;
    panel[0].after(layar);

    function siapkan(i) {
        if (gambar[i]) gambar[i].loading = 'eager';
    }

    function kembalikan() {
        if (aktif < 0) return;
        layar.removeAttribute('id');
        panel[aktif].id = kartu[aktif].dataset.panelKartu;
        panel[aktif].append(isi[aktif]);
    }

    function tampil(i, arah = 0) {
        gerak?.cancel();
        kembalikan();
        aktif = tujuan = i;
        siapkan(i);
        layar.className = panel[i].className;
        layar.setAttribute('aria-labelledby', panel[i].getAttribute('aria-labelledby'));
        panel[i].removeAttribute('id');
        layar.id = kartu[i].dataset.panelKartu;
        layar.append(isi[i]);
        isi[i].querySelector('.panel-isi').scrollTop = 0;
        if (!layar.open) {
            layar.showModal();
            gerak = gerakKartu(layar, kartu[i]);
        } else {
            const tombol = layar.querySelector('[data-arah="' + arah + '"]:enabled')
                ?? layar.querySelector('[data-arah]:enabled') ?? layar.querySelector('[data-tutup]');
            tombol.focus({ preventScroll: true });
            if (!kurangiGerak.matches) {
                isi[i].querySelectorAll('.panel-isi, .panel-visual').forEach(el => el.animate?.([
                    { transform: 'translateX(' + (arah * 16) + 'px)' },
                    { transform: 'none' },
                ], { duration: 210, easing: 'ease-out' }));
            }
        }
        siapkan(i - 1);
        siapkan(i + 1);
    }

    async function pindah(arah) {
        const i = tujuan + arah;
        if (menutup || !panel[i]) return;
        tujuan = i;
        const giliran = ++urutan;
        if (i === aktif) return;
        siapkan(i);
        // Jangan sembunyikan sampel sebelumnya saat jaringan lambat.
        const foto = gambar[i];
        if (foto && !foto.complete && foto.decode) {
            try { await foto.decode(); } catch { /* Detail tetap bisa dibuka jika gambar rusak. */ }
        }
        if (giliran === urutan && layar.open && !menutup) tampil(i, arah);
    }

    function tutup() {
        if (menutup || !layar.open) return;
        menutup = true;
        urutan++;
        gerak?.cancel();
        const selesai = () => {
            layar.close();
            kembalikan();
            layar.removeAttribute('aria-labelledby');
            kartu[aktif].focus({ preventScroll: true });
            aktif = tujuan = -1;
            menutup = false;
        };
        gerak = gerakKartu(layar, kartu[aktif], true);
        if (gerak) gerak.finished.then(selesai, selesai);
        else selesai();
    }

    kartu.forEach((pemicu, i) => {
        const jawaban = document.querySelector('[data-jawaban="' + panel[i].id + '"]');
        if (jawaban) {
            isi[i].querySelector('.panel-isi').append(jawaban);
            const field = jawaban.querySelector('[aria-invalid=true]');
            if (field) galat = { i, field };
        }
        pemicu.setAttribute('aria-haspopup', 'dialog');
        pemicu.setAttribute('aria-controls', panel[i].id);
        pemicu.addEventListener('pointerdown', () => siapkan(i), { once:true });
        pemicu.addEventListener('focus', () => siapkan(i), { once:true });
        pemicu.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            tampil(i);
        });
        isi[i].querySelector('[data-posisi]').textContent = (i + 1) + ' / ' + panel.length;
        isi[i].querySelector('[data-tutup]').addEventListener('click', tutup);
        isi[i].querySelectorAll('[data-arah]').forEach(tombol => {
            const arah = Number(tombol.dataset.arah);
            tombol.disabled = !panel[i + arah];
            tombol.addEventListener('click', () => pindah(arah));
        });
    });
    layar.addEventListener('cancel', event => {
        event.preventDefault();
        tutup();
    });
    layar.addEventListener('click', event => {
        if (event.target === layar) tutup();
    });
    layar.addEventListener('keydown', event => {
        if (event.altKey || event.ctrlKey || event.metaKey || event.target.matches('input, textarea, select')) return;
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault();
            pindah(event.key === 'ArrowRight' ? 1 : -1);
        }
    });
    if (galat) {
        tampil(galat.i);
        galat.field.focus();
    }
});

// Ringkasan formulir mengikuti isian tanpa mengirim data ke server.
document.querySelectorAll('[data-ringkasan]').forEach((ringkasan) => {
    const form = ringkasan.closest('.meja-form').querySelector('form');
    const perbarui = () => {
        ringkasan.querySelectorAll('[data-isian]').forEach((baris) => {
            const isian = form.elements.namedItem(baris.dataset.isian);
            if (!isian) return;
            const nilai = isian instanceof HTMLSelectElement ? isian.selectedOptions[0]?.text : isian.value;
            baris.textContent = isian.value && nilai ? nilai : '—';
        });
    };
    form.addEventListener('input', perbarui);
    form.addEventListener('change', perbarui);
    perbarui();
});

// Buka rincian sebelum mengikuti tautan ke kategori kebutuhan.
const rincian = document.getElementById('rincian');
if (rincian && document.getElementById('kebutuhan')) {
    const bukaKategori = () => { rincian.open = true; };
    document.querySelector('.arus-admin a[href="#kebutuhan"]')?.addEventListener('click', bukaKategori);
    if (location.hash === '#kebutuhan') bukaKategori();
}

// Buku kebutuhan tetap berupa satu formulir yang bisa disimpan tanpa JavaScript.
const pola = document.querySelector('[data-pola-form]');
if (pola) {
    const form = pola.querySelector('form');
    const langkah = [...form.querySelectorAll('[data-langkah]')];
    const tujuan = [...pola.querySelectorAll('[data-tujuan]')];
    const tiket = form.querySelector('[data-tiket]');
    const gambar = tiket.querySelector('[data-gambar]');
    const awal = gambar.src;
    const lanjut = form.querySelector('[data-lanjut]');
    const mundur = form.querySelector('[data-mundur]');
    const simpan = form.querySelector('[type=submit]');
    const cek = form.querySelector('[data-cek]');
    const nilai = k => form.elements.namedItem(k).value.trim();
    const namaPilihan = k => form.elements.namedItem(k).selectedOptions[0]?.textContent.trim();
    const wajib = k => form.elements.namedItem(k + '_required').checked;
    let aktif = 0;

    function ringkas() {
        const pilihan = form.querySelector('[name=category_id]:checked + span');
        const jenis = pilihan.textContent.trim();
        const jumlah = nilai('required_quantity');
        const satuan = nilai('unit');
        const ukuran = [nilai('length'), nilai('width')].map(x => x ? x + ' cm' : 'bebas');
        const rincian = [
            ['Jenis kain', jenis, 'category'],
            ['Ketebalan', namaPilihan('thickness'), 'thickness'],
            ['Kondisi minimal', namaPilihan('condition'), 'condition'],
            ['Warna', nilai('color') || 'Bebas', 'color'],
            ['Motif', nilai('pattern') || 'Bebas', 'pattern'],
            ['Panjang × lebar', ukuran.join(' × '), 'dimension'],
        ];
        const total = jumlah && satuan ? Number(jumlah).toLocaleString('id-ID') + ' ' + satuan : '—';
        const src = pilihan.querySelector('img')?.src || awal;
        if (src !== gambar.src) {
            gambar.src = src;
            if (!kurangiGerak.matches) gambar.animate?.([{opacity:.45,transform:'rotate(4deg) scale(.92)'},{opacity:1,transform:'rotate(-3deg)'}],{duration:260});
        }
        gambar.classList.toggle('potongan', src !== awal);
        tiket.querySelector('[data-nama]').textContent = nilai('title') || 'Proyek baru';
        tiket.querySelector('[data-jenis]').textContent = jenis;
        tiket.querySelector('[data-jumlah]').textContent = total;
        tiket.querySelector('[data-wajib]').textContent = rincian.filter(([, , key]) => wajib(key)).length + ' dari 6';
        if (aktif !== 2) return;
        cek.replaceChildren();
        for (const [label, isi, key] of [['Nama', nilai('title')], ['Jumlah', total], ...rincian]) {
            const blok = document.createElement('div');
            const dt = document.createElement('dt');
            const dd = document.createElement('dd');
            dt.textContent = label;
            dd.textContent = isi;
            if (key && wajib(key)) {
                const tanda = document.createElement('span');
                tanda.textContent = ' Wajib';
                dd.append(tanda);
            }
            blok.append(dt, dd);
            cek.append(blok);
        }
    }

    function tampil(i, awal = false) {
        const arah = i > aktif ? 1 : -1;
        aktif = i;
        langkah.forEach((el, indeks) => { el.hidden = indeks !== i; });
        tujuan.forEach((el, indeks) => {
            if (indeks === i) el.setAttribute('aria-current', 'step');
            else el.removeAttribute('aria-current');
            el.classList.toggle('selesai', indeks < i);
        });
        form.querySelector('[data-batal]').hidden = i !== 0;
        mundur.hidden = i === 0;
        lanjut.hidden = i === 2;
        simpan.hidden = i !== 2;
        ringkas();
        if (awal) return;
        if (!kurangiGerak.matches) langkah[i].animate?.([
            { opacity:.35, transform:'translateX(' + (arah * 22) + 'px)' },
            { opacity:1, transform:'none' },
        ], { duration:250, easing:'ease-out' });
        langkah[i].querySelector('h2').focus({ preventScroll:true });
        if (pola.getBoundingClientRect().top < 64) pola.scrollIntoView({ block:'start' });
    }

    function valid(i) {
        const bagian = langkah[i];
        bagian.querySelectorAll('input,select').forEach(el => el.setCustomValidity(''));
        if (i === 0 && !nilai('title')) form.elements.title.setCustomValidity('Isi nama kebutuhan.');
        bagian.querySelectorAll('[data-atribut]').forEach(row => {
            if (!row.querySelector('[role=switch]').checked) return;
            const fields = [...row.querySelectorAll('input:not([type=checkbox]),select')];
            if (!fields.some(el => (el.type !== 'radio' || el.checked) && el.value.trim())) {
                fields[0].setCustomValidity('Tentukan pilihan atau nonaktifkan syarat wajib.');
            }
        });
        const gagal = bagian.querySelector(':is(input,select):invalid');
        if (gagal) {
            if (i !== aktif) tampil(i);
            gagal.reportValidity();
            return false;
        }
        return true;
    }
    function pindah(i) {
        if (i > aktif) {
            for (let n = 0; n < i; n++) if (!valid(n)) return;
        }
        tampil(i);
    }
    tujuan.forEach((el, i) => el.addEventListener('click', () => pindah(i)));
    lanjut.addEventListener('click', () => pindah(aktif + 1));
    mundur.addEventListener('click', () => pindah(aktif - 1));
    form.addEventListener('input', ringkas);
    form.addEventListener('submit', event => {
        if (aktif < 2) {
            event.preventDefault();
            pindah(aktif + 1);
        } else if (!langkah.every((_, i) => valid(i))) event.preventDefault();
    });
    const galat = langkah.findIndex(el => el.querySelector('[aria-invalid=true]'));
    pola.querySelector('[data-tahapan]').hidden = tiket.hidden = cek.hidden = false;
    tampil(Math.max(0, galat), true);
    if (galat >= 0) langkah[galat].querySelector('[aria-invalid=true]').focus();
}

// Tautan tetap membuka berkas asli bila JavaScript tidak aktif.
document.querySelectorAll('.pilih-foto').forEach(nav => {
    const utama = nav.closest('.sampel-bahan').querySelector('[data-foto-utama]');
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        utama.href = utama.querySelector('img').src = link.href;
        utama.querySelector('img').alt = link.querySelector('img').alt;
        nav.querySelector('[aria-current="true"]').setAttribute('aria-current', 'false');
        link.setAttribute('aria-current', 'true');
    }));
});

// Form rencana produksi: tombol tambah/hapus baris resep. Tanpa JavaScript, form tetap
// menampilkan beberapa baris kosong yang bisa diisi; baris kosong diabaikan server.
document.querySelectorAll('[data-resep]').forEach((form) => {
    const daftar = form.querySelector('[data-daftar-baris]');
    const cetakan = form.querySelector('[data-baris-baru]');
    const tambah = form.querySelector('[data-tambah-baris]');
    const maks = Number(form.dataset.maksBaris || 10);
    if (!daftar || !cetakan || !tambah) return;

    let indeks = 1 + Math.max(-1, ...[...daftar.querySelectorAll('[name^="recipe["]')]
        .map((el) => Number(el.name.match(/^recipe\[(\d+)\]/)?.[1] ?? -1)));

    const baris = () => [...daftar.querySelectorAll('[data-baris-resep]')];
    const segarkan = () => {
        baris().forEach((el, i) => {
            el.querySelector('[data-nomor-baris]').textContent = i + 1;
            const hapus = el.querySelector('[data-hapus-baris]');
            hapus.hidden = baris().length <= 1;
            hapus.setAttribute('aria-label', `Hapus baris material ${i + 1}`);
        });
        tambah.disabled = baris().length >= maks;
    };

    tambah.hidden = false;
    tambah.addEventListener('click', () => {
        if (baris().length >= maks) return;
        daftar.insertAdjacentHTML('beforeend', cetakan.innerHTML.replaceAll('__INDEKS__', String(indeks++)));
        segarkan();
        baris().at(-1).querySelector('input')?.focus();
    });
    daftar.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-hapus-baris]');
        if (!tombol) return;
        tombol.closest('[data-baris-resep]').remove();
        segarkan();
        tambah.focus();
    });
    segarkan();
});
