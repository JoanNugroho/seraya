@props(['href'])
@php
    $aksiAdmin = request()->routeIs('admin.dashboard');
    $coretanKain = $aksiAdmin || request()->routeIs(
        'admin.categories.index',
        'buyer.dashboard', 'buyer.plans.index', 'buyer.needs.index', 'buyer.needs.show', 'buyer.procurement.index', 'buyer.impact.index',
        'provider.dashboard', 'provider.offers.index', 'provider.demand', 'provider.impact.index'
    );
@endphp
@once
    @unless ($aksiAdmin)
        <link rel="stylesheet" href="{{ asset('css/aksi-kain-v43.css') }}">
    @endunless
    @if ($coretanKain)
        <link rel="stylesheet" href="{{ asset('css/coretan-kain-v53.css') }}">
        <script type="module">
            // Beri umpan balik sejak jari menyentuh tombol tanpa menunda tautan.
            for (const aksi of document.querySelectorAll('a[data-coretan-kain]')) {
                aksi.addEventListener('pointerdown', e => {
                    if (e.isPrimary && e.pointerType !== 'mouse') aksi.setAttribute('data-sentuh', '');
                }, { passive: true });
                const selesai = () => aksi.removeAttribute('data-sentuh');
                for (const jenis of ['pointerup', 'pointercancel', 'pointerleave', 'lostpointercapture']) {
                    aksi.addEventListener(jenis, selesai);
                }
            }
        </script>
    @endif
@endonce
<a href="{{ $href }}" @if ($coretanKain) data-coretan-kain @endif {{ $attributes->class(['aksi-kain' => !$aksiAdmin]) }}>
    <svg class="{{ $aksiAdmin ? 'kelim-aksi' : 'kelim-kain' }}" aria-hidden="true" focusable="false"><rect width="100%" height="100%" rx="3"/></svg>
    @if ($coretanKain)
        {{-- Tiga goresan berbeda bergantian seperti pada rekaman, mulai dari kiri atas. --}}
        <svg class="lingkar-kain" viewBox="0 0 298 128" preserveAspectRatio="none"
             aria-hidden="true" focusable="false" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path pathLength="1" vector-effect="non-scaling-stroke"
                d="M25 45 C38 31 57 27 72 23 S101 21 117 20
                   C135 19 146 22 167 21 S215 25 229 29
                   C248 35 279 41 281 60 C282 73 265 84 243 94
                   S199 104 174 105 Q148 109 130 105
                   C101 103 71 102 49 98 Q36 96 31 87
                   C23 76 25 74 20 66 Q17 61 17 49
                   C14 41 31 34 42 30 Q72 17 107 21
                   C136 23 163 17 191 22 Q216 23 243 34
                   C264 41 284 47 284 63 S257 87 238 95
                   C219 103 189 109 163 106 Q140 104 123 105
                   L75 104" />
            <path pathLength="1" vector-effect="non-scaling-stroke"
                d="M13 54 Q5 44 26 35 Q48 26 63 20
                   Q110 2 178 21 Q202 27 238 35
                   C268 41 290 52 277 66 Q265 77 257 84
                   C223 113 181 119 143 112 S63 100 40 85
                   Q15 68 11 55 Q4 45 23 37
                   C51 24 82 11 105 11 S139 11 164 18
                   Q222 33 257 43 C275 49 286 53 277 64
                   L258 82 Q221 115 175 115
                   C143 115 120 106 92 104 Q48 95 24 72" />
            <path pathLength="1" vector-effect="non-scaling-stroke"
                d="M14 55 Q6 43 34 32 Q64 24 94 15
                   C124 6 149 11 178 17 C205 24 244 36 266 46
                   Q292 57 266 73 Q236 94 215 106
                   C176 122 128 118 91 104 Q58 95 37 83
                   Q2 60 13 45 C20 34 58 26 79 20 S125 5 145 11
                   Q183 13 218 27 Q255 39 272 49
                   C291 64 264 74 244 91 Q215 113 165 116
                   Q111 121 58 94" />
        </svg>
        <span class="isi-aksi-kain">{{ $slot }}</span>
    @else
        {{ $slot }}
    @endif
</a>
