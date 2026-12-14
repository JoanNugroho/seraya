# UI Tahap 7 — Permintaan Pengadaan

Ekstrak zip ini di root folder `seraya` (timpa file yang sama). Isinya hanya file yang berubah sejak Tahap 6.
Zip ini tidak berisi `auth/register.blade.php`, `RegisterController`, `layouts/public`, atau `landing/sections/*`, jadi perubahan di file-file itu aman.

## File
- `resources/views/buyer/procurement/index.blade.php` (daftar permintaan pengrajin, berupa kartu)
- `resources/views/buyer/procurement/show.blade.php` (detail permintaan)
- `resources/views/provider/requests/index.blade.php` (permintaan masuk penyedia)
- `resources/views/components/pengadaan/bar-progres.blade.php` (baru)
- `resources/css/app.css` (tambahan `.pola-menunggu` di akhir file). Kalau `app.css` di folder lokal sudah diubah sejak Tahap 6, cukup salin blok "Permintaan pengadaan" di akhir file ini.
- `tests/Feature/Ui/PengadaanUiTest.php` (baru, 10 tes)
- `docs/superpowers/plans/2026-12-14-ui-tahap-7-pengadaan.md` (plan)

## Yang berubah
- Detail permintaan: "X dari Y penyedia sudah menerima", bar progres (Diterima = teal penuh + centang, Menunggu = arsir, Belum diminta = arsir tipis, Ditolak hanya di legenda dengan tanda silang). Status tidak dibedakan dengan warna saja.
- Panel biru "Sisa kebutuhan yang belum diminta: X kg" berdampingan dengan tombol "Cari pengganti untuk sisa X kg".
- Daftar jawaban penyedia: nomor telepon (tautan `tel:`) hanya untuk yang Diterima, alasan untuk yang Ditolak.
- Batalkan jadi tombol sekunder dengan dialog konfirmasi (menggantikan `confirm()` bawaan browser).
- Permintaan masuk penyedia: kelompok "Perlu dijawab" dan "Sudah dijawab atau dibatalkan"; Diminta vs Stok sekarang, peringatan + tautan "Perbarui stok" kalau stok kurang; Tolak dua langkah (lipatan `<details>`), tetap satu form POST dengan `provider_note`.
- Logika tombol dan tampil/sembunyi nomor telepon sama seperti sebelumnya. Controller, route, dan service tidak disentuh.

## Cek
- `npm run build` lalu `php artisan test` (di cloud: 251 tes lulus).
- Screenshot memakai data contoh lokal. Nomor telepon Penyedia C (0812-0000-0003) hanya diisi di database lokal untuk screenshot, tidak ada di seeder.
