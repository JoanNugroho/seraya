// Umpan balik sentuh tanpa mencegah gulir, klik, atau fokus asli.
(() => {
    const target = '.nav-app,.kartu,.baris-toko,.baris-filter a,.pita-kain a,.angka-kain a,.perca-status div,.pekan-jahit li,.lembar-stok,.tambah-kain,.db-avatar,button,.saringan,main a.rounded-full,main summary';
    let aktif;
    function selesai() {
        aktif?.removeAttribute('data-sentuhan');
        aktif = null;
    }
    document.addEventListener('pointerdown', e => {
        if (!e.isPrimary || e.button !== 0) return;
        selesai();
        aktif = e.target.closest(target);
        aktif?.setAttribute('data-sentuhan', '');
    }, {passive:true});
    for (const event of ['pointerup','pointercancel','dragstart','pagehide','blur']) {
        window.addEventListener(event, selesai);
    }
})();
