// Interaksi pengrajin. Semua tindakan pengadaan tetap dikirim melalui formulir Laravel.
(() => {
    for (const trigger of document.querySelectorAll('[data-zoom-kain]')) {
        trigger.hidden = false;
        trigger.addEventListener('click', () => {
            const photo = trigger.parentElement.querySelector('img').cloneNode();
            photo.loading = 'eager';
            const dialog = document.createElement('dialog');
            dialog.className = 'foto60';
            dialog.setAttribute('aria-label', photo.alt || 'Foto kain');
            const close = document.createElement('button');
            close.type = 'button';
            close.setAttribute('aria-label', 'Tutup foto');
            close.textContent = '×';
            dialog.append(photo, close);
            document.body.append(dialog);
            close.onclick = () => dialog.close();
            dialog.onclick = event => { if (event.target === dialog) dialog.close(); };
            dialog.onclose = () => dialog.remove();
            dialog.showModal();
        });
    }

    const choices = [...document.querySelectorAll('[data-pilih-paket]')];
    if (choices.length) {
        const panels = choices.map(a => document.getElementById(a.hash.slice(1)));
        function pick(link, focus) {
            choices.forEach((a, i) => {
                a.setAttribute('aria-current', String(a === link));
                panels[i].hidden = a !== link;
            });
            const panel = panels[choices.indexOf(link)];
            if (focus) {
                panel.focus({preventScroll: true});
                panel.scrollIntoView({block: 'start'});
            }
        }
        const selected = () => choices.find(a => a.hash === location.hash) || choices[0];
        pick(selected(), false);
        choices.forEach(a => a.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            history.replaceState(null, '', a.hash);
            pick(a, true);
        }));
        window.addEventListener('hashchange', () => pick(selected(), true));
    }

    document.querySelectorAll('[data-buka-jawaban]').forEach(button => {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        const toggle = open => {
            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
        };
        toggle(panel.hasAttribute('data-galat') || location.hash === '#' + panel.parentElement.id);
        button.hidden = false;
        button.onclick = () => toggle(panel.hidden);
    });

    const form = document.querySelector('.karya60 form[data-resep]');
    if (!form) return;
    const daftar = form.querySelector('[data-daftar-baris]');
    const rows = () => [...daftar.querySelectorAll('[data-baris-resep]')];
    const output = form.querySelector('[data-ringkasan60]');
    const fill = form.querySelector('[data-isian60]');
    const product = form.elements.namedItem('product_name');
    const target = form.elements.namedItem('target_quantity');
    const fields = row => [...row.querySelectorAll('input,select')];
    const field = (row, key) => row.querySelector('[name$="[' + key + ']"]');
    const number = new Intl.NumberFormat('id-ID', {maximumFractionDigits: 6});
    const format = n => number.format(n);
    const el = (tag, css, value) => {
        const node = document.createElement(tag);
        if (css) node.className = css;
        if (value != null) node.textContent = value;
        return node;
    };

    function refresh() {
        const count = target.valueAsNumber;
        const valid = target.validity.valid && count > 0;
        const title = el('div','row');
        title.append(el('h3','',product.value.trim() || 'Nama produk'),el('span','pill sky',(valid ? format(count) : '—')+' buah'));
        output.replaceChildren(title);
        const totals = new Map();
        let incomplete = false;
        rows().forEach((row, i) => {
            const name = field(row,'material').value.trim();
            const usage = field(row,'usage_per_unit').valueAsNumber;
            const unit = field(row,'unit').value;
            const spare = Number(field(row,'waste_percent').value);
            // Ikuti ProductionPlanService::lineQuantity untuk setiap baris sebelum dijumlah.
            const scaled = count * usage * (1 + spare / 100) * 100;
            const amount = Math.ceil(Math.round(scaled * 1e6) / 1e6) / 100;
            const ready = valid && usage > 0 && usage <= 100000 && unit && spare >= 0 && spare <= 100 && amount <= 99999999.99;
            if (ready) totals.set(unit, (totals.get(unit) || 0) + amount);
            else if (fields(row).some(x => x.value)) incomplete = true;
            const line = el('div','sumline');
            const top = el('div','row');
            top.append(el('b','',name || 'Bahan '+(i+1)),el('strong','',ready ? format(amount)+' '+unit : '—'));
            line.append(top,el('small','',ready ? format(count)+' × '+format(usage)+' '+unit+' + '+format(spare)+'% cadangan' : 'Isi target, pemakaian, dan satuan untuk menghitung bahan.'));
            output.append(line);
        });
        const total = el('div','tile honey row',incomplete && totals.size ? 'Subtotal bahan lengkap' : 'Total kebutuhan');
        total.append(el('strong','',[...totals].map(([unit,n]) => format(n)+' '+unit).join(' · ') || '—'));
        output.append(total);
        if (fill) fill.hidden = !!(product.value || target.value || rows().length !== 1 || fields(rows()[0]).some(x=>x.value));
    }
    if (fill) fill.onclick = () => {
        if (fill.hidden) return;
        product.value = 'Tas jeans';
        target.value = 25;
        const row = rows()[0];
        const category = field(row,'category_id');
        category.value = [...category.options].find(opt => opt.text === 'Jeans/Denim')?.value || '';
        field(row,'material').value = 'Kain jeans bekas';
        field(row,'usage_per_unit').value = '0.4';
        field(row,'unit').value = 'kg';
        field(row,'waste_percent').value = '10';
        refresh();
    };
    // Pertahankan tiga baris cadangan jika JS utama tidak dimuat.
    function start() {
        if (!form.querySelector('[data-tambah-baris]').hidden) {
            for (const row of rows().slice(1).reverse()) {
                if (fields(row).some(x => x.value) || row.querySelector('[aria-invalid]')) break;
                row.remove();
            }
            if (rows().length === 1) rows()[0].querySelector('[data-hapus-baris]').hidden = true;
        }
        form.addEventListener('input', refresh);
        form.addEventListener('change', refresh);
        new MutationObserver(refresh).observe(daftar, {childList:true});
        refresh();
    }
    if (document.readyState === 'complete') start();
    else document.addEventListener('DOMContentLoaded', start, {once:true});
})();
