(() => {
    const rincian = document.querySelector('#rincian.rincian-v59');
    if (!rincian) return;

    const grafik = rincian.querySelector('.donut');
    const angka = grafik.querySelector('strong');
    const label = grafik.querySelector('span');
    const total = angka.textContent;
    const tombol = [...rincian.querySelectorAll('button[data-jenis]')];
    const segmen = rincian.querySelectorAll('[data-segmen]');
    let dipilih = null;

    function tampilkan(item) {
        angka.textContent = item ? item.dataset.persen.replace('.', ',') + '%' : total;
        label.textContent = item ? item.querySelector('span').textContent : 'permintaan';
        grafik.classList.toggle('active', !!item);
        for (const bagian of segmen) {
            bagian.classList.toggle('redup', !!item && item.dataset.jenis !== bagian.dataset.segmen);
        }
        for (const baris of tombol) {
            baris.classList.toggle('hover', baris === item);
            baris.setAttribute('aria-pressed', String(dipilih === baris));
        }
    }

    for (const baris of tombol) {
        if (baris.disabled) continue;
        baris.addEventListener('pointerenter', e => {
            if (e.pointerType === 'mouse') tampilkan(baris);
        });
        baris.addEventListener('pointerleave', () => tampilkan(dipilih));
        baris.addEventListener('focus', () => tampilkan(baris));
        baris.addEventListener('blur', () => tampilkan(dipilih));
        baris.addEventListener('click', () => {
            dipilih = dipilih === baris ? null : baris;
            tampilkan(dipilih);
        });
    }
    function reset() {
        dipilih = null;
        tampilkan(null);
    }
    rincian.addEventListener('keydown', e => {
        if (e.key === 'Escape') reset();
    });
    rincian.addEventListener('toggle', () => {
        if (!rincian.open) reset();
    });
})();
