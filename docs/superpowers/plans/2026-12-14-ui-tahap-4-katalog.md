# UI Tahap 4 — Katalog Material: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pengguna yang login bisa mencari dan menyaring material dengan cepat (desktop dan ponsel), melihat filter yang aktif, membuka detail penawaran dengan foto, dan melaporkan penawaran bermasalah.

**Architecture:** Hanya view, komponen, CSS, dan JS kecil. Data dari `MarketplaceController` (`$offers`, `$filters`, `$categories`, `$thicknesses`, `$conditions`, `$units`, `$offer` + `category`, `provider`, `images`). Chip filter dibuat di view dari `$filters` dan `request()->except([...])`. Panel filter ponsel: tombol `aria-expanded` + `aplikasi.js`; tanpa JS panel tetap terbuka.

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, JS tanpa library.

**Spec:** `2026-12-14-ui-tahap-4-katalog.md` (project files) + komponen UI Tahap 1–3.

**Pengiriman:** `seraya-ui-tahap-4.zip`, file yang berubah sejak Tahap 3. Tidak commit, tidak push.

## Global Constraints

- Aturan Tahap 1 berlaku.
- Parameter GET tetap: `q`, `category_id`, `thickness`, `min_condition`, `unit`, `location`, `color`, `min_quantity`, `max_price`, `sort` (`terbaru|harga_termurah|stok_terbanyak`). Paginasi lewat `$offers->links()` (membawa query).
- Form lapor tetap: POST `reports.store`, field `reason` (opsi `Report::REASONS`), `description`; hanya untuk `@can('report', $offer)`.
- Tidak ada tombol "Beli"; pengadaan lewat kebutuhan + matching.
- Teks tes lama: judul penawaran, nama penyedia, "Laporkan penawaran ini", "Foto tidak sesuai", `unit=kg&amp;page=2`.

## Review Focus

1. Filter aktif tampil sebagai chip; menghapus satu chip mempertahankan filter lain → `KatalogUiTest::test_chip_filter_aktif_bisa_dihapus`.
2. Penawaran tanpa harga dan tanpa foto tampil rapi → `test_penawaran_tanpa_harga_dan_foto`.
3. Pemilik membuka penawarannya sendiri: tidak ada form lapor, ada tautan ubah → `test_pemilik_melihat_ubah_bukan_lapor`.
4. Lapor tanpa alasan: panel lapor terbuka dan error tampil → `test_error_lapor_membuka_panel`.
5. Filter tambahan yang sedang dipakai membuat "Filter lainnya" terbuka → `test_filter_lainnya_terbuka_jika_dipakai`.

---

### Task 1: Halaman katalog

**Files:** Modify `resources/views/marketplace/index.blade.php`, `resources/views/layouts/app.blade.php` (kelas `js` di `<html>`), `resources/css/app.css`, `resources/js/aplikasi.js`; Create `resources/views/components/katalog/kartu.blade.php`; Test `tests/Feature/Ui/KatalogUiTest.php`

**Interfaces — Produces:**
- `<x-katalog.kartu :offer="$offer" />`: foto pertama (rasio 4:3, `loading="lazy"`) atau placeholder "Belum ada foto"; judul (tautan ke `marketplace.show`, seluruh kartu dapat diklik lewat stretched link); kategori · ketebalan · kondisi; stok + satuan menonjol; harga "Rp20.000 / kg" atau "Harga belum dicantumkan"; lokasi; penyedia.
- Panel filter `#panel-filter[data-panel-filter]`, tombol `[data-filter-tombol]` "Filter (N aktif)" hanya di bawah `lg`.
- Chip: label → param: Cari (`q`), Kategori, Ketebalan, Kondisi minimal, Satuan, Lokasi, Warna, Stok minimal, Harga maks. Href = `route('marketplace.index', request()->except([$param, 'page']))`. Tautan "Hapus semua filter" ke `marketplace.index`.
- `<details data-filter-lainnya>` berisi ketebalan, lokasi, warna, stok minimal, harga maks; `open` bila salah satunya terisi.

- [ ] Tes: `test_chip_filter_aktif_bisa_dihapus` (GET `?unit=kg&color=biru` → "Satuan: kg", href `route('marketplace.index', ['color' => 'biru'])`), `test_penawaran_tanpa_harga_dan_foto` ("Harga belum dicantumkan", "Belum ada foto"), `test_filter_lainnya_terbuka_jika_dipakai` (`?location=Solo` → `data-filter-lainnya open`).
- [ ] Implementasi: desktop dua kolom (panel filter `bg-biru` kiri ±300px, hasil kanan), ponsel panel terlipat di balik tombol. Kotak cari besar di atas hasil. Jumlah hasil "N penawaran ditemukan". Grid kartu 1/2/3 kolom. Kosong → `x-empty-state` dengan tautan reset.
- [ ] `php artisan test` PASS.

### Task 2: Detail penawaran + lapor

**Files:** Modify `resources/views/marketplace/show.blade.php`; Test `tests/Feature/Ui/KatalogUiTest.php`

- [ ] Tes: `test_pemilik_melihat_ubah_bukan_lapor` (pemilik → "Ini penawaranmu", href `provider.offers.edit`, tidak ada "Laporkan penawaran ini"), `test_error_lapor_membuka_panel` (POST lapor tanpa `reason` dari halaman detail, follow → `data-panel-lapor open` + pesan error), `test_pengrajin_diajak_membuat_kebutuhan` (pengrajin → href `buyer.needs.create`).
- [ ] Implementasi: `x-page-header` (kembali ke katalog). Dua kolom ≥ `lg`: galeri (foto besar + foto lain, `alt="Foto N {judul}"`, placeholder bila kosong) dan panel ringkasan (stok besar, harga, lokasi, penyedia, badge status bila bukan Aktif). Spesifikasi `dl` dua kolom; deskripsi. Ajakan pengrajin: "Butuh material seperti ini? Buat kebutuhan, lalu SERAYA mencocokkannya dengan stok dari beberapa penyedia." Lapor di `<details data-panel-lapor>` (open bila error `reason`) memakai `x-form.select` + `x-form.textarea`.
- [ ] `php artisan test` PASS.

### Task 3: Verifikasi dan zip

- [ ] `npm run build`, `php artisan test` PASS. Screenshot katalog (dengan filter aktif), panel filter ponsel terbuka, detail dengan foto, detail tanpa foto, lapor error; 1280 dan 360 tanpa scroll horizontal.
- [ ] Zip file yang berubah sejak Tahap 3 + `CATATAN-UI-TAHAP-4.md`.
