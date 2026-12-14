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

    tombol.addEventListener('click', () => {
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        tombol.setAttribute('aria-pressed', String(tampil));
        tombol.firstChild.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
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

// Katalog: tombol "Filter" membuka/menutup panel filter di layar kecil.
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
    const periksa = () => baris.toggleAttribute('data-kosong', isian.every((el) => el.value.trim() === ''));
    isian.forEach((el) => el.addEventListener('input', periksa));
    isian.forEach((el) => el.addEventListener('change', periksa));
    periksa();
});
