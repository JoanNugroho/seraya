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
