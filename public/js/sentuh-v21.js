// Beri umpan balik sejak jari menyentuh kartu, tanpa menahan gulir atau klik.
document.querySelectorAll('.meja-jahit #material .db-item').forEach((kartu) => {
    const selesai = () => kartu.removeAttribute('data-ditekan');
    kartu.addEventListener('pointerdown', (event) => {
        if (event.isPrimary && event.pointerType !== 'mouse') {
            kartu.setAttribute('data-ditekan', '');
        }
    }, { passive: true });
    for (const tipe of ['pointerup', 'pointercancel', 'lostpointercapture', 'pointerleave']) {
        kartu.addEventListener(tipe, selesai);
    }
});
