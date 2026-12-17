(() => {
    const halaman = document.querySelector('[data-analitik]');
    if (!halaman) return;

    const tabs = halaman.querySelectorAll('.tabs a');
    function pilihTab() {
        const dampak = ['#dampak', '#bagian-dampak'].includes(location.hash);
        for (const tab of tabs) {
            const aktif = (tab.hash === '#dampak') === dampak;
            document.getElementById(tab.getAttribute('aria-controls')).hidden = !aktif;
            if (aktif) tab.setAttribute('aria-current', 'page');
            else tab.removeAttribute('aria-current');
        }
    }
    if (tabs.length) {
        pilihTab();
        window.addEventListener('hashchange', pilihTab);
    }

    const filter = halaman.querySelector('#cek-stok');
    function aturStok(aktif) {
        filter.setAttribute('aria-pressed', String(aktif));
        for (const baris of halaman.querySelectorAll('tr.unavailable')) baris.hidden = aktif;
        const kosong = halaman.querySelector('#stok-kosong');
        if (kosong) kosong.hidden = !aktif;
    }
    filter?.addEventListener('click', () => aturStok(filter.getAttribute('aria-pressed') !== 'true'));

    const dialog = halaman.querySelector('#detail');
    halaman.querySelector('#tutup').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', e => {
        if (e.target === dialog) dialog.close();
    });
    halaman.addEventListener('click', e => {
        const tombol = e.target.closest('[data-tujuan]');
        if (!tombol) return;
        const tujuan = tombol.dataset.tujuan;
        if (tujuan === 'cocok') aturStok(true);
        const target = document.getElementById(tujuan === 'cocok' ? 'kategori' : tujuan);
        if (target instanceof HTMLTemplateElement) {
            dialog.querySelector('#jdl').textContent = target.dataset.judul;
            dialog.querySelector('#rincian').replaceChildren(target.content.cloneNode(true));
            dialog.showModal();
        } else if (target) {
            target.focus({preventScroll: true});
            target.scrollIntoView({block: 'start'});
        }
    });

    const tengah = halaman.querySelector('.middle');
    if (!tengah) return;
    const total = tengah.querySelector('b').textContent;
    const daftar = [...halaman.querySelectorAll('[data-status]')];
    const segmen = [...halaman.querySelectorAll('[data-wedge]')];
    let pilihan = null;
    function sorot(kode) {
        const terpilih = daftar.find(el => el.dataset.status === kode);
        for (const el of segmen) {
            el.classList.toggle('dim', !!kode && el.dataset.wedge !== kode);
            el.classList.toggle('pick', el.dataset.wedge === kode);
        }
        for (const el of daftar) {
            el.classList.toggle('highlight', el === terpilih);
            el.setAttribute('aria-pressed', String(el.dataset.status === pilihan));
        }
        tengah.querySelector('b').textContent = terpilih ? terpilih.dataset.persen + '%' : total;
        tengah.querySelector('span').textContent = terpilih ? terpilih.querySelector('span').textContent : 'permintaan';
    }
    for (const el of [...daftar, ...segmen]) {
        if (el.disabled) continue;
        const kode = el.dataset.status || el.dataset.wedge;
        el.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') sorot(kode); });
        el.addEventListener('pointerleave', () => sorot(pilihan));
        el.addEventListener('focus', () => sorot(kode));
        el.addEventListener('blur', () => sorot(pilihan));
        el.addEventListener('click', () => {
            pilihan = pilihan === kode ? null : kode;
            sorot(pilihan);
        });
    }
})();
