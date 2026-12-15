@php
    // Pisahkan inisial Latin dan huruf i tanpa memutus aksen gabungan.
    $bagian = preg_split('/(^(?=\p{Latin})\p{L}\p{M}*|i(?!\p{M}))/u', $judul, -1, PREG_SPLIT_DELIM_CAPTURE);
    $label = isset($salam) ? $salam.' '.$judul : $judul;
@endphp
<h1 class="judul-perca" aria-label="{{ $label }}">@isset($salam)<span class="sapaan">{{ $salam }}</span> @endisset<?php
    // Hindari spasi antarhuruf dari indentasi templat.
    foreach ($bagian as $k => $teks) {
        if ($k % 2 === 0) {
            echo e($teks);
            continue;
        }
        $kelas = Arr::toCssClasses([
            'inisial-kain' => $k === 1 && $bagian[0] === '',
            'titik-kain' => $teks === 'i',
            'ujung-kain' => $teks === 'i' && $k === count($bagian) - 2 && end($bagian) === '',
        ]);
        ?><span class="{{ $kelas }}">{{ $teks }}</span><?php
    }
?></h1>
