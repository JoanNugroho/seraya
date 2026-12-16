document.querySelectorAll('.lembar-stok .rol-kain').forEach(kain => {
    const gambar = kain.querySelector('img');
    const diam = matchMedia('(prefers-reduced-motion: reduce)');
    const angkat = () => {
        if (!diam.matches) kain.classList.add('melambung');
    };
    const selesai = event => {
        if (event.animationName === 'angkat-kain') kain.classList.remove('melambung');
    };
    kain.addEventListener('pointerenter', e => {
        if (e.pointerType === 'mouse') angkat();
    });
    kain.addEventListener('pointerdown', angkat, {passive:true});
    gambar.addEventListener('animationend', selesai);
    gambar.addEventListener('animationcancel', selesai);
});
