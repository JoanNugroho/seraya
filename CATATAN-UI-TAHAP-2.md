# Catatan UI Tahap 2 — Masuk, Daftar, Profil

Pasang **setelah zip Tahap 1**. Ekstrak ke root folder `seraya`, izinkan menimpa. File ini boleh dihapus setelah dibaca.

## File yang berubah
- `resources/views/auth/login.blade.php` — kerangka baru, error login tampil di atas form (`role="alert"`) dan di field email, tombol tampilkan password, "Ingat saya" memakai `x-form.checkbox`.
- `resources/views/auth/register.blade.php` — pilihan peran jadi dua kartu radio (Penyedia / Pengrajin) dengan penjelasan singkat; petunjuk untuk nama, lokasi, telepon, password.
- `resources/views/profile/edit.blade.php` — form di kartu putih + panel info akun (email, peran).
- `resources/views/layouts/app.blade.php` — tombol "Daftar" di header tamu diberi `aria-current` saat di halaman daftar.
- `resources/js/aplikasi.js` — ditambah handler tombol "Tampilkan" password (berisi juga kode Tahap 1).

## File baru
- `resources/views/components/auth/kerangka.blade.php` — form kiri + panel biru penjelas kanan (desktop). Tanpa angka atau testimoni.
- `resources/views/components/form/password.blade.php` — input password + tombol Tampilkan/Sembunyikan (`aria-pressed`).
- `tests/Feature/Ui/AuthUiTest.php` — 5 tes baru.
- `docs/superpowers/plans/2026-12-14-ui-tahap-2-auth.md` — plan.

## Cek
1. `npm run build` lalu `php artisan test` (di sini: 212 lulus).
2. Buka `/daftar`: pilih peran dengan klik dan dengan keyboard (Tab ke grup, panah atas/bawah). Kirim form kosong: error muncul di field masing-masing, peran tetap terpilih.
3. Buka `/masuk`, salah password: pesan muncul di atas form. Tombol "Tampilkan" mengubah password jadi terlihat.
4. Masuk, buka `/profil`, simpan: pesan "Profil tersimpan." muncul di atas.

Semua `name` field, `action`, dan `method` form sama seperti sebelumnya. Tidak ada perubahan controller, route, atau tes lama.
