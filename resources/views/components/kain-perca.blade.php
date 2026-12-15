@props([
    'jenis' => 'merah', // merah | lurik | denim
    'bentuk' => 'tombol', // tombol | stiker (bentuk potongan berbeda supaya bervariasi)
])

@php
    // Potongan kain abstrak: bentuk kain, tekstur, dan jahitan putus-putus di sepanjang tepinya.
    // Dipakai di belakang teks tombol dan stiker hero (gaya di resources/css/app.css: .kain-perca).
    // Bentuk tombol juga diberi benang merah yang melilit saat disorot (components/benang-lilit.blade.php).
    // Garis lurik hanya di dekat tepi atas dan bawah, supaya bagian tengah di belakang tulisan polos dan terbaca.
    $potongan = [
        'tombol' => [
            'merah' => 'M9 13C31 1 66 9 99 5C134 1 169-1 192 11C201 21 197 39 194 50C171 61 132 54 101 58C66 62 31 61 10 52C1 42-1 24 9 13Z',
            'lurik' => 'M5 19C22 5 58 13 90 5C121-2 160 10 196 5C200 24 192 37 198 56C161 51 130 60 96 55C61 50 31 61 3 54C9 41 0 32 5 19Z',
        ],
        'stiker' => [
            'merah' => 'M4 10C40 3 72 0 110 4C145 8 176 1 197 9C200 26 193 40 196 54C160 59 128 55 92 58C58 61 26 57 5 52C0 38 7 24 4 10Z',
            'lurik' => 'M8 6C45 10 80 2 118 5C150 8 178 3 195 12C199 28 196 41 192 55C158 51 122 60 86 56C52 52 24 60 4 50C7 35 1 20 8 6Z',
            'denim' => 'M8 6C45 10 80 2 118 5C150 8 178 3 195 12C199 28 196 41 192 55C158 51 122 60 86 56C52 52 24 60 4 50C7 35 1 20 8 6Z',
        ],
    ];
    $d = $potongan[$bentuk][$jenis] ?? $potongan['tombol']['merah'];
    $id = 'tekstur-perca-'.$jenis;
    $tekstur = match ($jenis) {
        'lurik' => '<pattern id="'.$id.'" width="200" height="60" patternUnits="userSpaceOnUse"><path d="M0 9H200M0 51H200" stroke="#2F5E6B" stroke-opacity=".35" stroke-width="1.5"/><path d="M0 12.5H200M0 47.5H200" stroke="#E53935" stroke-opacity=".4" stroke-width="1.5"/><path d="M0 15.5H200M0 44.5H200" stroke="#2F5E6B" stroke-opacity=".2"/></pattern>',
        // Denim: serat kepar miring yang rapat dan sedikit belang terang-gelap
        'denim' => '<pattern id="'.$id.'" width="4" height="4" patternUnits="userSpaceOnUse" patternTransform="rotate(-30)"><path d="M0 0V4" stroke="white" stroke-opacity=".35" stroke-width="1.2"/><path d="M2 0V4" stroke="#2F5E6B" stroke-opacity=".12" stroke-width=".8"/></pattern>',
        default => '<pattern id="'.$id.'" width="5" height="5" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 0V5" stroke="white" stroke-opacity=".12" stroke-width="1.6"/></pattern>',
    };
@endphp

<svg class="kain-perca" viewBox="0 0 200 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><defs>{!! $tekstur !!}</defs><path class="kain" d="{{ $d }}"/><path d="{{ $d }}" fill="url(#{{ $id }})"/><path class="jahitan" transform="translate(100 30) scale(.93 .74) translate(-100 -30)" d="{{ $d }}"/></svg>
@if ($bentuk === 'tombol')<x-benang-lilit />@endif
