# UI Tahap 2 — Masuk, Daftar, dan Profil: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Halaman masuk, daftar, dan profil memakai komponen Tahap 1, dengan pilihan peran berupa kartu radio yang aksesibel dan petunjuk singkat untuk lokasi dan telepon.

**Architecture:** Hanya view + komponen. Kerangka dua kolom auth jadi komponen `x-auth.kerangka`; input password dengan tombol tampilkan jadi `x-form.password` (JS di `aplikasi.js`). Controller, request, route tidak berubah.

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, JS tanpa library.

**Spec:** `2026-12-14-ui-tahap-2-auth.md` (project files) + komponen dari plan `2026-12-14-ui-tahap-1-layout.md`.

**Pengiriman:** `seraya-ui-tahap-2.zip` berisi file yang berubah sejak Tahap 1 (path relatif root repo). Tidak commit, tidak push.

## Global Constraints

- Semua aturan Global Constraints Tahap 1 berlaku.
- `name` field tetap: masuk `email`, `password`, `remember`; daftar `name`, `email`, `phone`, `location`, `role`, `password`, `password_confirmation`; profil `name`, `phone`, `location`. `action`/`method` form tetap.
- Pilihan peran hanya dari `$roles` (`UserRole::registrable()`); tidak ada pilihan admin.
- Panel penjelas di kolom kanan tanpa angka statistik atau testimoni.
- Teks yang dicek tes lama: "Masuk", "Daftar", nama pengguna di profil.

## Review Focus

1. Setelah validasi gagal, peran yang dipilih tetap tercentang → `AuthUiTest::test_peran_lama_tetap_tercentang`.
2. Error login muncul sebagai `role="alert"` di atas form dan tetap terhubung ke field email → `test_error_login_tampil_sebagai_alert`.
3. Kartu peran tetap radio asli (`type="radio" name="role"`), tanpa nilai `admin` → `test_kartu_peran_memakai_radio_asli`.
4. Tombol tampilkan password tidak mengirim form dan memakai `aria-pressed` → `test_password_punya_tombol_tampilkan`.
5. Profil menampilkan petunjuk lokasi dan telepon → `test_profil_menampilkan_petunjuk`.

---

### Task 1: Komponen `x-auth.kerangka` dan `x-form.password`

**Files:**
- Create: `resources/views/components/auth/kerangka.blade.php`, `resources/views/components/form/password.blade.php`
- Modify: `resources/js/aplikasi.js` (handler `[data-tampilkan-password]`)

**Interfaces — Produces:**
- `<x-auth.kerangka judul="..." deskripsi="...">` slot form + slot bernama `bawah` (tautan silang). Kolom kanan (≥ `lg`): panel `bg-biru` berisi satu kalimat tentang SERAYA dan potongan kain dekoratif CSS.
- `<x-form.password name label hint required autocomplete>`: sama seperti `x-form.field type=password` + tombol `type="button" data-tampilkan-password aria-pressed="false" aria-controls="{id}"` teks "Tampilkan"/"Sembunyikan".

### Task 2: Halaman masuk, daftar, profil

**Files:**
- Modify: `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `resources/views/profile/edit.blade.php`
- Test: `tests/Feature/Ui/AuthUiTest.php`

- [ ] Step 1: Tes `AuthUiTest`:
  - `test_kartu_peran_memakai_radio_asli`: GET `register` → `assertSee('type="radio" name="role" value="provider"', false)`, sama untuk `buyer`, `assertDontSee('value="admin"', false)`, teks "Saya punya sisa kain" dan "Saya butuh bahan".
  - `test_peran_lama_tetap_tercentang`: `withSession(['_old_input' => ['role' => 'buyer']])` → `assertSee('value="buyer" checked', false)`.
  - `test_error_login_tampil_sebagai_alert`: `from(route('login'))->followingRedirects()->post(route('login'), salah)` → `role="alert"`, "Email atau password salah.", `aria-invalid="true"`.
  - `test_password_punya_tombol_tampilkan`: GET `login` → `data-tampilkan-password`, `aria-pressed="false"`, `type="button"`.
  - `test_profil_menampilkan_petunjuk`: profil → "Dipakai untuk mencari penyedia terdekat."
- [ ] Step 2: Jalankan → FAIL.
- [ ] Step 3: Implementasi. Kartu peran: `<label>` membungkus radio asli + judul + satu kalimat; terpilih `has-checked:border-teal has-checked:bg-biru-tipis`; `fieldset` + `legend` "Saya mendaftar sebagai", error `role` lewat `x-alert`-gaya teks dengan `id="role-error"` dan `aria-describedby` di fieldset. Petunjuk: lokasi "Dipakai untuk mencari penyedia terdekat.", telepon "Ditampilkan ke pengrajin/penyedia setelah permintaan diterima.", password "Minimal 8 karakter."
- [ ] Step 4: `php artisan test` → semua PASS.

### Task 3: Verifikasi dan zip

- [ ] `npm run build`, `php artisan test` PASS; screenshot masuk/daftar/profil di 1280 dan 360 (tanpa scroll horizontal); error validasi daftar di 360.
- [ ] Zip file yang berubah sejak Tahap 1 + `CATATAN-UI-TAHAP-2.md`.
