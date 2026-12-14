# UI Tahap 8 — Administrator: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Admin memantau ringkasan platform, mengelola kategori, mengaktifkan/menonaktifkan akun, dan menindaklanjuti laporan penawaran, dengan sistem desain yang sama tetapi lebih padat.

**Architecture:** Hanya view (9 file di `resources/views/admin/`). Controller, route, request, dan `PlatformSummaryService` tidak berubah. Tidak ada komponen atau CSS baru; memakai `x-page-header`, `x-card`, `x-badge`, `x-alert`, `x-empty-state`, `x-form.*`, `.tabel-responsif`, dan `data-konfirmasi` dari Tahap 1.

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4.

**Spec:** `2026-12-14-ui-tahap-8-admin.md` (project files) + komponen UI Tahap 1–7.

**Pengiriman:** `seraya-ui-tahap-8.zip`, file yang berubah sejak Tahap 7. Tidak commit, tidak push.

## Rencana desain

- Warna, font, dan komponen tetap dari sistem desain. Angka memakai font-sans dengan `tabular-nums` supaya kolom angka rata.
- Dashboard bukan deretan kartu statistik besar. Satu hal yang ditonjolkan: **laporan terbuka**. Kalau > 0, tampil sebagai baris peringatan (krem + garis kiri merah) dengan tombol "Tinjau laporan". Kalau 0, satu kalimat tenang.
- Di bawahnya tiga panel daftar angka: Pengguna (tiap peran + Nonaktif, masing-masing tautan ke daftar pengguna yang sudah terfilter), Material dan kebutuhan, dan Permintaan pengadaan (bar horizontal per status, lebar relatif terhadap status terbanyak, angka tertulis di samping).
- Tabel memakai `.tabel-responsif` (kartu di ponsel). Aksi berbahaya (hapus kategori, nonaktifkan akun) memakai dialog konfirmasi, bukan `confirm()`.
- Segmen status laporan: tautan pil dengan `aria-current="page"`; yang aktif teal penuh.

## Global Constraints

- Aturan Tahap 1 berlaku (token warna, tombol ≥48px, tanpa pola template AI).
- Dashboard hanya menampilkan angka dari `$summary`. Tanpa grafik tren, tanpa angka "dampak".
- Nama field, parameter GET, dan logika tetap: kategori `name`, `description`; pengguna GET `q`, `role`, `status`; status akun PATCH dengan `input hidden name="status"`; `@unless (auth()->user()->is($user))`; laporan `admin_note`, `deactivate_offer` (checkbox nilai 1), tombol Abaikan dengan `formaction` ke `admin.reports.dismiss`; form tindak lanjut hanya untuk laporan Baru. Kunci error `category`, `status`, `report`.
- Teks yang dicek tes lama: "Laporan terbuka"; urutan nama kategori → jumlah; "Penawaran" → jumlahnya di detail pengguna; judul penawaran di daftar laporan Baru saja; keterangan + nama pelapor di detail laporan.

## Review Focus

1. Kategori yang masih dipakai: tidak ada form hapus, tertulis "Masih dipakai" → `test_kategori_dipakai_tanpa_tombol_hapus`.
2. Filter pengguna terbawa ke halaman 2 → `test_filter_pengguna_terbawa_ke_paginasi`.
3. Admin membuka detail akunnya sendiri: tidak ada tombol nonaktifkan → `test_admin_tidak_bisa_menonaktifkan_diri`.
4. Nonaktifkan akun memakai dialog dengan akibatnya → `test_nonaktifkan_akun_memakai_konfirmasi`.
5. Laporan yang sudah ditindaklanjuti tidak punya form; segmen aktif memakai `aria-current` → `test_segmen_laporan_dan_form_tindak_lanjut`.

---

### Task 1: Dashboard

**Files:** Modify `resources/views/admin/dashboard.blade.php`; Test `tests/Feature/Ui/AdminUiTest.php`

- [ ] Tes `test_dashboard_menonjolkan_laporan_terbuka`: satu laporan Baru → "Laporan terbuka", "Tinjau laporan", `href` `admin.reports.index`.
- [ ] Tes `test_dashboard_menautkan_peran_ke_daftar_pengguna`: `href` `admin.users.index?role=provider` dan `?status=inactive`.
- [ ] Implementasi sesuai rencana desain; label peran dipetakan ke nilai enum lewat `UserRole::cases()`.

### Task 2: Kategori

**Files:** Modify `admin/categories/index`, `_form`, `create`, `edit`

- [ ] Tes `test_kategori_dipakai_tanpa_tombol_hapus` dan `test_kategori_kosong_bisa_dihapus_dengan_konfirmasi`.
- [ ] Implementasi: tabel nama (+ deskripsi) → penawaran → kebutuhan → aksi; form satu kartu dengan `x-form.field` + `x-form.textarea`, tombol Simpan dan Batal.

### Task 3: Pengguna

**Files:** Modify `admin/users/index`, `admin/users/show`

- [ ] Tes `test_filter_pengguna_terbawa_ke_paginasi` (30 pengguna bernama "Penjahit …", `?q=Penjahit` → tautan halaman 2 memuat `q=Penjahit`).
- [ ] Tes `test_admin_tidak_bisa_menonaktifkan_diri`, `test_nonaktifkan_akun_memakai_konfirmasi`.
- [ ] Implementasi: panel filter biru satu baris, jumlah hasil, tabel dengan badge status; detail dua kolom (Akun, Aktivitas) + panel status akun.

### Task 4: Laporan

**Files:** Modify `admin/reports/index`, `admin/reports/show`

- [ ] Tes `test_segmen_laporan_dan_form_tindak_lanjut`: `aria-current="page"` pada "Baru"; detail laporan Baru punya `name="admin_note"`, `name="deactivate_offer"`, `formaction` dismiss; laporan Ditindaklanjuti tidak punya `name="admin_note"`.
- [ ] Implementasi: segmen pil, tabel; detail = keterangan pelapor sebagai kutipan, panel penawaran (status + penyedia), tinjauan admin bila ada, form tindak lanjut di panel biru.

### Task 5: Build, screenshot, zip

- [ ] `npx vite build --config vite.lokal.config.js`; `php artisan test`.
- [ ] Screenshot 1280 + 360 semua halaman admin; cek tidak ada scroll horizontal.
- [ ] Zip + `CATATAN-UI-TAHAP-8.md` ke `/mnt/project-files/ui-tahap-8/`.
