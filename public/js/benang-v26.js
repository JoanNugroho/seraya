// Satu garis SVG untuk elemen terdekat. Tidak melacak gerak kursor per piksel.
(() => {
    const selector = [
        'header .nav-app','header button','.db-avatar','main summary','main button',
        'main a','.db-panel','.studio-karya','.jumlah-admin','.minggu-admin',
        '.antri-admin','.daftar-admin','.rak-admin','.db-details','.db-category',
        '.db-progress','.lembar-stok','.perca-status div','.pekan-jahit',
        '.salam-toko','.baki-pesanan','.hitung-proyek > div'
    ].join(',');
    const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
    const rect = document.createElementNS(svg.namespaceURI,'rect');
    svg.id = 'benang-aktif';
    svg.setAttribute('aria-hidden','true');
    svg.append(rect);
    let active, frame;
    function align() {
        frame = 0;
        if (!active) return;
        const {left,top,width,height} = active.getBoundingClientRect();
        const outside = active.matches('.angka-kain a,.db-item,.db-category,.db-progress,.jumlah-admin a,.baris-toko,.db-tindak');
        const inset = outside ? -5 : height < 40 ? 2 : 5;
        const radius = parseFloat(getComputedStyle(active).borderTopLeftRadius);
        Object.assign(svg.style, {
            left:left+'px',top:top+'px',width:width+'px',height:height+'px'
        });
        rect.setAttribute('x',inset);
        rect.setAttribute('y',inset);
        rect.setAttribute('rx',Math.max(9,radius-inset));
        rect.setAttribute('width',Math.max(0,width-inset*2));
        rect.setAttribute('height',Math.max(0,height-inset*2));
    }
    function schedule() {
        if (active && !frame) frame = requestAnimationFrame(align);
    }
    const observer = new ResizeObserver(schedule);
    function show(target) {
        const next = target instanceof Element ? target.closest(selector) : null;
        if (next === active) return;
        if (!next && !active) return;
        active?.removeAttribute('data-jelujur');
        observer.disconnect();
        active = next;
        if (!active) return svg.remove();
        active.setAttribute('data-jelujur','');
        const [r,g,b] = getComputedStyle(active).color.match(/[\d.]+/g).map(Number);
        const light = .3*r+.59*g+.11*b > 165 || active.matches('.jumlah-admin,#rincian summary,.nav-app[aria-current=page]');
        svg.style.stroke = light ? '#ffe29a' : getComputedStyle(document.body).getPropertyValue('--benang').trim() || '#147060';
        document.body.append(svg);
        align();
        observer.observe(active);
    }
    window.addEventListener('pagehide', () => show(null));
    document.addEventListener('pointerover', e => show(e.target));
    document.addEventListener('pointerout', e => show(e.relatedTarget));
    document.addEventListener('focusin', e => { if(e.target.matches(':focus-visible')) show(e.target); });
    document.addEventListener('focusout', () => show(null));
    window.addEventListener('blur', () => show(null));
    window.addEventListener('scroll', schedule, {capture:true,passive:true});
    window.addEventListener('resize', schedule);
})();
