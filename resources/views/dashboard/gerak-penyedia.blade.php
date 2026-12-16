@verbatim
<script>
document.querySelectorAll('.pekan-jahit .gulungan').forEach(rol => {
    const goyang = () => {
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) rol.classList.add('bergoyang');
    };
    rol.addEventListener('pointerenter', goyang);
    rol.addEventListener('pointerdown', goyang, {passive:true});
    for (const event of ['animationend','animationcancel']) {
        rol.addEventListener(event, () => rol.classList.remove('bergoyang'));
    }
});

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

</script>
@endverbatim
