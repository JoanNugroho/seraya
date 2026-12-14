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
