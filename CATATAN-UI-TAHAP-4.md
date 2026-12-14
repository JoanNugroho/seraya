# Catatan UI Tahap 4 — Katalog Material

Pasang **setelah zip Tahap 1–3**. Ekstrak ke root folder `seraya`, izinkan menimpa. File ini boleh dihapus setelah dibaca.

## Halaman yang didesain ulang
- `marketplace/index.blade.php` — panel filter biru di kiri (desktop) atau terlipat di balik tombol "Filter (N aktif)" (ponsel); kotak cari besar; chip filter aktif yang bisa dihapus satu per satu + "Hapus semua filter"; "Filter lainnya" (ketebalan, lokasi, warna, stok minimal, harga maks) otomatis terbuka kalau dipakai; grid kartu 1/2/3 kolom.
- `marketplace/show.blade.php` — galeri foto (atau placeholder "Belum ada foto"), ringkasan stok/harga/penyedia/lokasi, spesifikasi, deskripsi. Pengrajin melihat ajakan "Buat kebutuhan"; pemilik melihat "Ini penawaranmu" + tombol Ubah. Form lapor di panel lipat yang otomatis terbuka kalau ada error.

## File baru/berubah lain
- `components/katalog/kartu.blade.php` (baru) — kartu penawaran; seluruh kartu bisa diklik.
- `layouts/app.blade.php` — kelas `js` di `<html>` (supaya panel filter hanya dilipat kalau JavaScript jalan).
- `resources/css/app.css` — aturan panel filter terlipat di bawah lebar 1024px.
- `resources/js/aplikasi.js` — tombol Filter (buka/tutup, Escape menutup).
- Tes: `tests/Feature/Ui/KatalogUiTest.php` (6 tes). Di sini: 226 tes lulus.

Semua parameter GET (`q`, `category_id`, `thickness`, `min_condition`, `unit`, `location`, `color`, `min_quantity`, `max_price`, `sort`) dan field lapor (`reason`, `description`) sama seperti sebelumnya.

## Cek manual
1. Masuk sebagai pengrajin, buka Katalog, pilih Satuan kg + Lokasi → chip muncul; hapus satu chip → filter lain tetap.
2. Ponsel (lebar < 1024px): tombol "Filter" membuka panel.
3. Buka detail, buka "Laporkan penawaran ini", kirim tanpa alasan → error muncul, panel tetap terbuka.
4. Masuk sebagai penyedia, buka penawaran sendiri di katalog → ada "Ini penawaranmu", tidak ada form lapor.
