<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Landing page publik SERAYA.
 *
 * Semua angka di halaman ini adalah contoh ilustrasi dari README
 * (contoh kasus 10 kg jeans tebal), bukan data dari database.
 */
class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing.index', [
            'fitur' => [
                ['ikon' => 'cari', 'judul' => 'Material Marketplace', 'isi' => 'Cari kain berdasarkan jenis, ukuran, dan lokasi.', 'poin' => ['Saring jenis dan ketebalan', 'Lihat stok terkini', 'Saring berdasarkan lokasi']],
                ['ikon' => 'daftar', 'judul' => 'Kebutuhan material', 'isi' => 'Tulis kebutuhanmu, tandai yang wajib sama.', 'poin' => ['Syarat wajib dan preferensi', 'Jumlah dan satuan', 'Pantau status kebutuhan']],
                ['ikon' => 'gabung', 'judul' => 'Collective Fabric Matching', 'isi' => 'Gabungkan stok beberapa penyedia jadi satu paket.', 'poin' => ['Gabungkan beberapa penyedia', 'Bandingkan alternatif paket', 'Alasan rekomendasi jelas'], 'inti' => true],
                ['ikon' => 'kirim', 'judul' => 'Permintaan pengadaan', 'isi' => 'Kirim permintaan dan pantau jawaban penyedia.', 'poin' => ['Satu permintaan, banyak penyedia', 'Status tiap penyedia', 'Stok dicek ulang']],
            ],

            'penyedia' => [
                ['kode' => 'A', 'material' => 'Jeans tebal', 'stok' => 4, 'diambil' => 4],
                ['kode' => 'B', 'material' => 'Jeans tebal', 'stok' => 3, 'diambil' => 3],
                ['kode' => 'C', 'material' => 'Jeans tebal', 'stok' => 5, 'diambil' => 3],
                ['kode' => 'D', 'material' => 'Katun tipis', 'stok' => 10, 'diambil' => 0, 'alasan' => 'Tidak sesuai jenis'],
            ],

            'syarat' => [
                ['label' => 'Wajib: jenis jeans', 'wajib' => true],
                ['label' => 'Wajib: ketebalan tebal', 'wajib' => true],
                ['label' => 'Wajib: warna seragam', 'wajib' => true],
                ['label' => 'Preferensi: dekat Surakarta', 'wajib' => false],
            ],

            'paket' => [
                ['nama' => 'Paket 1', 'total' => 10, 'skor' => 86, 'isi' => ['Penyedia A' => 4, 'Penyedia B' => 3, 'Penyedia C' => 3], 'utama' => true,
                    'kenapa' => ['Memenuhi seluruh 10 kg kebutuhan.', 'Semua material lolos syarat wajib: jeans, tebal, warna seragam.', 'Sisa stok Penyedia C (2 kg) tetap bisa dijual ke pengrajin lain.']],
                ['nama' => 'Paket 2', 'total' => 9, 'skor' => 78, 'isi' => ['Penyedia C' => 5, 'Penyedia A' => 4]],
                ['nama' => 'Paket 3', 'total' => 8, 'skor' => 71, 'isi' => ['Penyedia C' => 5, 'Penyedia B' => 3]],
            ],
            // Jalur penyaringan (Data contoh): 4 penawaran diperiksa, Penyedia D gugur karena jenis kain.
            'matching' => ['diperiksa' => 4, 'lolos' => 3],
            'kebutuhanKg' => 10,

            'langkah' => [
                ['judul' => 'Unggah stok kain', 'isi' => 'Penyedia mencatat jenis, ukuran, ketebalan, jumlah, dan lokasi kain.', 'siapa' => 'Penyedia'],
                ['judul' => 'Tulis kebutuhan', 'isi' => 'Pengrajin menentukan spesifikasi, jumlah, dan syarat yang wajib dipenuhi.', 'siapa' => 'Pengrajin'],
                ['judul' => 'Pilih paket', 'isi' => 'Sistem menyaring, mencocokkan, dan menyusun beberapa alternatif paket.', 'siapa' => 'Sistem dan pengrajin'],
                ['judul' => 'Konfirmasi permintaan', 'isi' => 'Setiap penyedia menerima atau menolak bagiannya. Stok diperiksa ulang sebelum disepakati.', 'siapa' => 'Penyedia'],
            ],

            'nilai' => [
                ['judul' => 'Bahan mudah didapat', 'isi' => 'Kain dari banyak penyedia, satu paket.'],
                ['judul' => 'Pesan sesuai kebutuhan', 'isi' => 'Bandingkan paket, pilih yang paling cocok.'],
                ['judul' => 'Kain tidak terbuang', 'isi' => 'Sisa produksi dipakai lagi.'],
            ],
        ]);
    }
}
