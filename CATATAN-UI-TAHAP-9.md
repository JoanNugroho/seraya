# UI Tahap 9 — Tampilan ramah lansia (kerangka + dashboard admin)

Ekstrak zip ini di root folder `seraya` (timpa file yang sama), **setelah Tahap 1–8**. Lalu jalankan `npm run build`.

## File
- `resources/css/app.css` (kelas `.skala-besar`, `.nav-utama`, `.nav-bawah`, `.ubin`)
- `resources/views/layouts/app.blade.php` (header, pita menu, bar menu bawah)
- `resources/views/components/app/nav.blade.php` (menu berikon, dua tampilan: pita desktop dan bar bawah)
- `resources/views/components/ikon.blade.php` (baru, ikon garis SVG)
- `resources/views/components/button.blade.php` (tinggi dan huruf tombol mengikuti variabel CSS)
- `resources/views/admin/dashboard.blade.php`
- `tests/Feature/Ui/TampilanLansiaTest.php` (baru, 9 tes)

## Yang berubah
- **Huruf lebih besar di semua halaman setelah login.** `<body class="skala-besar">` menaikkan skala teks: isi 20 px, terkecil 16 px, judul 38–46 px. Warna abu-abu digelapkan (kontras ±7:1). Tidak perlu mengubah view lain, karena utilitas `text-sm/base/lg/...` memakai variabel yang di-override. Landing dan halaman publik tidak terpengaruh.
- **Tombol** setinggi 60 px (kecil 52 px), huruf 20 px, hanya di halaman aplikasi.
- **Menu.** Desktop: header putih (logo, profil, Keluar) + pita teal berisi menu ikon + tulisan, menu aktif berupa pil putih, pita tetap terlihat saat digulir. Ponsel: bar menu di bawah layar (mudah dijangkau ibu jari), menu aktif bergaris merah di atas. Tombol "Menu" hamburger dihapus.
- **Profil** di header berupa lingkaran inisial + nama + peran; di ponsel hanya lingkaran (aria-label lengkap).
- **Dashboard admin.** "Laporan terbuka" jadi kartu utama (angka besar berwarna merah bila ada laporan, tanda centang bila tidak ada). Angka pengguna, penawaran, dan kebutuhan jadi ubin besar yang seluruhnya bisa disentuh; ubin "Akun nonaktif" menyala merah hanya bila ada akun nonaktif. Permintaan pengadaan: bar lebih tebal dengan angka besar.
- **Angka memakai huruf sans tebal**, bukan serif: pada Young Serif "1" terbaca seperti "I" dan "0" seperti "o".

## Tidak berubah
Controller, route, logika, nama field, dan semua teks yang dicek tes lama. Dashboard pengrajin dan penyedia belum didesain ulang seperti dashboard admin, tetapi sudah ikut huruf besar dan menu baru.

## Cek
- `npm run build` lalu `php artisan test` (268 tes lulus; 259 lama + 9 baru).
- Diperiksa di Firefox (1366 px dan 500 px): dashboard admin, pengguna, kategori, katalog, dashboard penyedia dan pengrajin, tanpa scroll horizontal. Font Cabinet Grotesk (Fontshare) tidak termuat di lingkungan uji, jadi menu tampil dengan Plus Jakarta Sans.
