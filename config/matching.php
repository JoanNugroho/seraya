<?php

/*
|--------------------------------------------------------------------------
| Collective Fabric Matching
|--------------------------------------------------------------------------
| Angka awal dari tim (brief Tahap 4). Ini parameter rancangan yang perlu
| diuji bersama pengguna, bukan hasil pelatihan model: algoritmanya berbasis
| aturan, tanpa Machine Learning atau AI generatif.
| Rumus lengkap: docs/superpowers/plans/2026-12-13-tahap-4-matching.md
*/

return [

    // Bobot skor kecocokan per penawaran (0–100). Atribut yang tidak diisi
    // di kebutuhan dikeluarkan, lalu bobot sisanya dinormalisasi ulang.
    'compatibility_weights' => [
        'jenis' => 30,
        'ketebalan' => 25,
        'dimensi' => 20,
        'kondisi' => 15,
        'warna_pola' => 10,
    ],

    // Ketebalan selisih satu tingkat (tipis–sedang, sedang–tebal).
    'thickness_adjacent_score' => 50,

    // Kondisi satu tingkat di bawah kondisi minimal.
    'condition_one_below_score' => 50,

    // Pembentukan paket.
    'max_providers' => 4,
    'max_alternatives' => 3,
    'max_groups' => 5,               // kelompok warna/pola saat wajib seragam
    'max_candidates_per_group' => 30,

    // Bobot ranking paket.
    'ranking_weights' => [
        'kecocokan' => 40,
        'pemenuhan' => 35,
        'biaya' => 10,
        'lokasi' => 10,
        'jumlah_penyedia' => 5,
    ],

];
