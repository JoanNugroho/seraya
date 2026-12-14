# UI Tahap 8 — Administrator

Ekstrak zip ini di root folder `seraya` (timpa file yang sama). Isinya hanya file yang berubah sejak Tahap 7.
Tidak ada file landing, register, layout publik, CSS, atau JS di zip ini.

## File
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/categories/index.blade.php`, `_form.blade.php`, `create.blade.php`, `edit.blade.php`
- `resources/views/admin/users/index.blade.php`, `show.blade.php`
- `resources/views/admin/reports/index.blade.php`, `show.blade.php`
- `resources/views/buyer/procurement/show.blade.php` (perbaikan kecil dari Tahap 7: nomor "#1" di judul memakai font-sans supaya tidak terbaca "#I")
- `tests/Feature/Ui/AdminUiTest.php` (baru, 8 tes)
- `docs/superpowers/plans/2026-12-14-ui-tahap-8-admin.md` (plan)

## Yang berubah
- Dashboard: "Laporan terbuka" ditonjolkan (tombol "Tinjau laporan" kalau ada), panel Pengguna (tiap baris menautkan ke daftar pengguna yang sudah terfilter), Material dan kebutuhan, dan Permintaan pengadaan sebagai bar horizontal dengan angka tertulis. Semua angka hanya dari `$summary`.
- Kategori: tabel nama + deskripsi → penawaran → kebutuhan → aksi. Hapus hanya untuk kategori kosong (dengan dialog konfirmasi); yang masih dipakai tertulis "Masih dipakai".
- Pengguna: pencarian + peran + status satu baris di panel biru, jumlah hasil, tabel dengan badge status (kartu di ponsel). Filter tetap terbawa ke halaman berikutnya.
- Detail pengguna: Akun dan Aktivitas berdampingan; panel "Nonaktifkan akun" dengan akibatnya dan dialog konfirmasi. Akun sendiri tidak bisa dinonaktifkan (`@unless` tetap).
- Laporan: segmen Baru / Ditindaklanjuti / Diabaikan dengan `aria-current`. Detail: keterangan pelapor sebagai kutipan, panel penawaran (status + penyedia), form tindak lanjut (catatan, centang nonaktifkan penawaran, Selesaikan, Abaikan via `formaction`).
- Semua `name`, parameter GET, route, dan logika tampil/sembunyi tetap. Controller tidak disentuh.

## Cek
- `npm run build` lalu `php artisan test` (di cloud: 259 tes lulus).
- Screenshot memakai data contoh lokal; dua laporan di screenshot dibuat di database lokal untuk contoh.
