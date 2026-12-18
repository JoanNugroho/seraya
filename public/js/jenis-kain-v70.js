(() => {
    const $ = (s) => document.querySelector(s),
        form = $('.buku-pola');
    const fallback = $('.pilih-jenis');
    const options = [...fallback.querySelectorAll('[name=category_id]')];
    const types = options.slice(1).map((input) => input.nextElementSibling.textContent.trim());
    const pics = options.slice(1).map((input) => input.nextElementSibling.querySelector('img'));
    const box = $('#choices'),
        entry = $('#fabric'),
        toggle = $('#category_required'),
        modes = [...$('#modes').children];
    const proxy = options[0].nextElementSibling;
    let selected = Array.from($('#pilihan-awal').children, (input) => input.value);
    $('#pilihan-awal').remove();
    let mode = Math.min(2, selected.length),
        open = false;
    // Pertahankan radio untuk ringkasan dan validasi langkah bawaan.
    options[0].checked = true;
    fallback.hidden = true;
    fallback.removeAttribute('data-atribut');
    $('#strict').prepend(toggle);
    $('#jenis70').hidden = false;
    function paint() {
        $('#err').textContent = '';
        modes.forEach((el, i) => el.setAttribute('aria-pressed', mode === i));
        $('#help').textContent = [
            'Semua jenis kain boleh digunakan.',
            'Pilih satu jenis kain atau tulis nama kain lainnya.',
            'Pilih minimal dua jenis kain. Jumlah di atas berlaku untuk seluruh campuran.',
        ][mode];
        box.hidden = !mode;
        const extra = selected.filter((x) => !types.includes(x));
        Array.from(box.children).forEach((el, i) =>
            el.setAttribute(
                'aria-pressed',
                i === types.length ? open || extra.length > 0 : selected.includes(types[i]),
            ),
        );
        $('#custom').hidden = !open;
        $('#chips').replaceChildren();
        for (const name of selected) {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = name + '  ×';
            b.setAttribute('aria-label', 'Hapus ' + name);
            b.onclick = () => {
                selected = selected.filter((x) => x !== name);
                paint();
            };
            $('#chips').append(b);
        }
        const valid = mode > 0 && selected.length >= mode;
        $('#strict').hidden = toggle.disabled = !valid;
        if (!valid) toggle.checked = false;
        $('#lock').textContent = mode === 2 ? 'Hanya jenis yang dipilih' : 'Hanya jenis ini';
        $('#meaning').textContent = toggle.checked
            ? mode === 2
                ? 'Semua jenis pilihan harus ada. Jenis lain tidak boleh masuk.'
                : 'Hanya ' + selected[0] + ' yang akan dicocokkan.'
            : 'Jenis lain masih boleh direkomendasikan.';
        const hidden = $('#saved-fabrics');
        hidden.replaceChildren();
        function field(name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            hidden.append(input);
        }
        field('fabric_mode', ['free', 'single', 'mix'][mode]);
        for (const name of selected) field('fabrics[]', name);
        proxy.textContent = mode ? selected.join(', ') || 'Belum dipilih' : 'Bebas';
        if (mode === 1 && pics[types.indexOf(selected[0])])
            proxy.append(box.children[types.indexOf(selected[0])].querySelector('img').cloneNode());
        proxy.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function choose(n) {
        if (mode === 2 && selected.length >= 30 && !selected.includes(n))
            return warn('Maksimal 30 jenis kain.');
        selected =
            mode === 1 ? [n] : selected.includes(n) ? selected.filter((x) => x !== n) : [...selected, n];
        open = false;
        entry.value = '';
        paint();
    }
    [...types, 'Lainnya'].forEach((name, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        if (i < types.length) b.append(pics[i].cloneNode());
        else
            b.innerHTML =
                '<svg width="37" height="37" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="4" width="28" height="28" rx="8" stroke-dasharray="3 2"/><path d="M11 18h14M18 11v14"/></svg>';
        b.append(document.createTextNode(name));
        b.onclick = () => {
            if (i < types.length) return choose(name);
            open = !open;
            if (!open) entry.value = '';
            paint();
            if (open) entry.focus();
        };
        box.append(b);
    });
    modes.forEach(
        (el, i) =>
            (el.onclick = () => {
                if (i === mode) return;
                mode = i;
                selected = selected.slice(0, i === 2 ? undefined : i);
                open = false;
                entry.value = '';
                paint();
            }),
    );
    const warn = (t) => {
        $('#err').textContent = t;
        $('#err').scrollIntoView({ block: 'nearest' });
    };
    $('#add').onclick = () => {
        const name = entry.value.trim().replace(/\s+/g, ' ');
        if (
            !/[\p{L}\p{N}]/u.test(name) ||
            /[,;]/.test(name) ||
            ['lainnya', 'bebas'].includes(name.toLowerCase())
        )
            return warn('Isi satu nama kain, misalnya Rayon.');
        if (selected.some((x) => x.toLowerCase() === name.toLowerCase()))
            return warn('Kain ini sudah dipilih.');
        choose(types.find((x) => x.toLowerCase() === name.toLowerCase()) || name);
    };
    entry.onkeydown = (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            $('#add').click();
        }
    };
    toggle.onchange = paint;
    function valid() {
        if (entry.value.trim()) {
            warn('Tekan Tambah untuk memasukkan nama kain.');
            return false;
        }
        if (selected.length < mode) {
            warn(mode === 2 ? 'Pilih minimal dua jenis kain untuk campuran.' : 'Pilih satu jenis kain.');
            return false;
        }
        return true;
    }
    document.addEventListener(
        'click',
        (e) => {
            if (e.target.closest('[data-lanjut],[data-tujuan="1"],[data-tujuan="2"]') && !valid()) {
                e.stopImmediatePropagation();
                e.preventDefault();
            }
        },
        true,
    );
    form.addEventListener(
        'submit',
        (e) => {
            if (!valid()) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        },
        true,
    );
    const cancel = $('[data-batal]'),
        dialog = $('#cancel70');
    cancel.onclick = (e) => {
        e.preventDefault();
        dialog.showModal();
    };
    dialog.querySelector('button').onclick = () => dialog.close();
    dialog.lastElementChild.onclick = () => location.assign(cancel.href);
    paint();
})();
