<template id="pola-coretan">
{{-- Dua putaran dalam satu jalur agar coretan bisa ditarik kembali saat kursor keluar. --}}
<svg class="coretan-aksi" aria-hidden="true" focusable="false" viewBox="0 0 240 90" preserveAspectRatio="none" fill="none">
    <path pathLength="1" vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"
          d="M15 18 C27 7 66 8 102 5 S186 3 211 9
             C235 13 238 20 236 47 S225 79 201 81
             C159 85 119 89 75 84 S7 82 5 58
             C2 29 6 13 30 10 S98 2 143 6
             C183 9 229 4 233 24 S240 72 217 77
             C187 84 144 81 114 84 S26 85 12 71
             C3 63 6 29 9 22 Q12 15 31 12" />
</svg>
</template>
<script type="module">
    const pola = document.querySelector('#pola-coretan').content.querySelector('svg');

    // Ambil penanda jahitan dari CSS, termasuk pada tombol di dalam dialog yang masih tertutup.
    const calon = document.querySelectorAll('a[href], button, summary, input + span, input[type=file]');
    const sasaran = [...calon].filter(el => {
        if (el.closest('body > header') || el.hasAttribute('data-coretan-kain')) return false;
        return el.matches('.aksi-kain, .aksi-admin a, input[type=file]')
            || getComputedStyle(el).getPropertyValue('--tk-jahit');
    });

    for (const el of sasaran) {
        const garis = pola.cloneNode(true);
        const tombol = el.matches('input + span') ? el.previousElementSibling : el;
        tombol.setAttribute('data-coret', '');
        if (el.matches('input[type=file]')) el.after(garis);
        else el.append(garis);

        // Sentuhan harus langsung terlihat, tanpa menunda klik atau gulir.
        tombol.addEventListener('pointerdown', event => {
            if (event.isPrimary && event.pointerType !== 'mouse' && !tombol.matches(':disabled,[aria-disabled=true]')) {
                garis.setAttribute('data-sentuh', '');
            }
        }, { passive: true });
        const selesai = () => garis.removeAttribute('data-sentuh');
        for (const jenis of ['pointerup', 'pointercancel', 'pointerleave', 'lostpointercapture']) {
            tombol.addEventListener(jenis, selesai);
        }
    }
</script>
