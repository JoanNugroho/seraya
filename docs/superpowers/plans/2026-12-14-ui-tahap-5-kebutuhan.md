# UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pengrajin bisa mencatat kebutuhan, memahami beda atribut **wajib** dan **preferensi** tanpa membaca README, lalu menjalankan Collective Fabric Matching dari detail kebutuhan.

**Architecture:** Hanya view, komponen, CSS, dan `aplikasi.js`. Data dari `Buyer\DashboardController` (`$jumlahKebutuhan`, `$jumlahPermintaan`) dan `Buyer\MaterialNeedController` (`$needs`, `$need`, `$criteria`, opsi enum, `$statuses`). Sakelar wajib adalah checkbox asli dengan `role="switch"` (komponen baru `x-form.sakelar`).

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, JS tanpa library.

**Spec:** `2026-12-14-ui-tahap-5-kebutuhan.md` (project files) + komponen UI Tahap 1–4.

**Pengiriman:** `seraya-ui-tahap-5.zip`, file yang berubah sejak Tahap 4. Tidak commit, tidak push.

## Global Constraints

- Aturan Tahap 1 berlaku. Matching disebut "algoritma berbasis aturan", bukan AI.
- `name` field tetap: `title`, `required_quantity`, `unit`, `status` (ubah), `category_id`+`category_required`, `thickness`+`thickness_required`, `length`, `width`+`dimension_required`, `condition`+`condition_required`, `color`+`color_required`, `pattern`+`pattern_required`, `uniform_color`, `uniform_pattern`. Nilai checkbox `1`.
- Sakelar wajib tidak pernah `disabled` (data yang terkirim tidak boleh berubah); saat nilai kosong hanya diredupkan + keterangan.
- Detail: urutan HTML label atribut → nilai → badge Wajib/Preferensi tetap; "Warna seragam dalam satu paket"; tombol "Jalankan Collective Fabric Matching"; tautan riwayat ke `buyer.matching.show`.
- Tidak ada query di Blade.

## Review Focus

1. Setelah validasi gagal, sakelar wajib yang dicentang tetap tercentang → `PengrajinUiTest::test_sakelar_wajib_mengikuti_old_input`.
2. Kebutuhan berstatus Ditutup: tombol matching diganti keterangan → `test_kebutuhan_ditutup_tanpa_tombol_matching`.
3. Hapus kebutuhan memakai dialog yang menjelaskan bisa ditutup, bukan dihapus → `test_hapus_kebutuhan_memakai_konfirmasi`.
4. Enam sakelar wajib ada dan memakai `role="switch"` → `test_form_punya_sakelar_wajib`.
5. Dashboard kosong mengajak membuat kebutuhan pertama → `test_dashboard_kosong_mengajak_buat_kebutuhan`.

---

### Task 1: Komponen `x-form.sakelar`

**Files:** Create `resources/views/components/form/sakelar.blade.php`; Modify `resources/css/app.css` (`.sakelar`); Test `tests/Feature/Ui/KomponenFormTest.php`

**Interfaces — Produces:** `<x-form.sakelar name="color_required" label="Wajib" :checked="bool" hint="..." />` → `<input type="checkbox" role="switch" name="..." value="1" [checked]>` di dalam `<label>` (≥48px). Old input dipakai bila ada (`session()->hasOldInput()`).

- [ ] Tes `test_sakelar_memakai_role_switch`: render dengan `:checked="true"` → `role="switch"`, `name="color_required" value="1" checked`.
- [ ] Implementasi, tes PASS.

### Task 2: Dashboard pengrajin + daftar kebutuhan

**Files:** Modify `resources/views/buyer/dashboard.blade.php`, `resources/views/buyer/needs/index.blade.php`; Test `tests/Feature/Ui/PengrajinUiTest.php`

- [ ] Tes `test_dashboard_kosong_mengajak_buat_kebutuhan` ("Tulis kebutuhan material pertamamu", href `buyer.needs.create`), `test_dashboard_menautkan_ringkasan` (href `buyer.needs.index` dan `buyer.procurement.index`).
- [ ] Implementasi: dashboard `x-page-header` + aksi "Buat kebutuhan"; dua `x-stat`; "Cara kerjanya" 3 langkah bernomor (tulis kebutuhan → jalankan Collective Fabric Matching → ajukan permintaan ke penyedia) dengan kalimat "berbasis aturan, bukan AI". Daftar: `.tabel-responsif` (Kebutuhan, Jenis, Jumlah, Status badge) + `x-empty-state`.

### Task 3: Form kebutuhan

**Files:** Modify `resources/views/buyer/needs/{_form,create,edit}.blade.php`, `resources/js/aplikasi.js`; Test `tests/Feature/Ui/PengrajinUiTest.php`

**Interfaces:** bagian (`x-form.bagian`) 1 "Apa yang kamu butuhkan?", 2 "Spesifikasi" (penjelasan Wajib / tidak dicentang / dikosongkan; setiap atribut satu baris `[data-atribut]` berisi input + `x-form.sakelar`), 3 "Kalau digabung dari beberapa penyedia", 4 "Status" (hanya ubah). Jumlah memakai `akhiran` satuan dinamis (`data-satuan-sumber` dari Tahap 3). JS: baris `[data-atribut]` yang semua inputnya kosong diberi `data-kosong` (CSS meredupkan sakelar + menampilkan "Isi nilainya dulu kalau ingin dijadikan wajib.").

- [ ] Tes `test_form_punya_sakelar_wajib` (6 nama `_required`, `role="switch"`), `test_sakelar_wajib_mengikuti_old_input` (`_old_input` `color_required=1` → `name="color_required" value="1" checked`), `test_form_bertahap` (urutan "Apa yang kamu butuhkan?", "Spesifikasi", "Kalau digabung").
- [ ] Implementasi, tes PASS.

### Task 4: Detail kebutuhan

**Files:** Modify `resources/views/buyer/needs/show.blade.php`; Test `tests/Feature/Ui/PengrajinUiTest.php`

- [ ] Tes `test_kebutuhan_ditutup_tanpa_tombol_matching` (status Closed → tidak ada "Jalankan Collective Fabric Matching", ada "hanya bisa dijalankan"), `test_hapus_kebutuhan_memakai_konfirmasi` (`data-konfirmasi=` + "ditutup").
- [ ] Implementasi: `x-page-header` (kembali ke daftar, aksi Ubah); jumlah + badge status; dua kolom: tabel spesifikasi (Atribut | Nilai | badge Wajib teal / Preferensi biru) dan panel biru Collective Fabric Matching (penjelasan, error `matching`, tombol, riwayat sebagai daftar tautan tanggal + "N paket"). Hapus di bawah sebagai tombol teks dengan `data-konfirmasi`.
- [ ] `php artisan test` PASS.

### Task 5: Verifikasi dan zip

- [ ] `npm run build`, `php artisan test` PASS. Screenshot dashboard, daftar, form (dengan error), detail, 1280 & 360.
- [ ] Zip file yang berubah sejak Tahap 4 + `CATATAN-UI-TAHAP-5.md`.
