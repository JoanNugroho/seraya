# UI Tahap 3 — Penyedia: Dashboard, Penawaran, dan Foto: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Penyedia bisa melihat ringkasan, mengelola daftar penawaran, dan menambah/mengubah material lewat form bertahap dengan satuan terlihat serta pratinjau dan hapus foto, nyaman di ponsel.

**Architecture:** Hanya view, komponen, CSS, dan `aplikasi.js`. Data memakai variabel controller yang sudah ada (`$jumlahPenawaran`, `$permintaanMenunggu`, `$offers` dengan `images_count`, `$offer->images`, opsi enum). Form hapus foto berada di luar form utama; tombolnya memakai atribut `form="..."` supaya bisa tampil di dalam bagian Foto tanpa form bersarang.

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, JS tanpa library.

**Spec:** `2026-12-14-ui-tahap-3-penyedia.md` (project files) + komponen plan UI Tahap 1–2.

**Pengiriman:** `seraya-ui-tahap-3.zip`, file yang berubah sejak Tahap 2. Tidak commit, tidak push.

## Global Constraints

- Aturan Tahap 1 berlaku (token, 48px, tanpa pola template AI, status selalu bertulisan).
- `name` field tetap: `category_id`, `title`, `description`, `thickness`, `condition`, `length`, `width`, `quantity_available`, `unit`, `color`, `pattern`, `price`, `location`, `status`, `photos[]`. Form utama tetap `enctype="multipart/form-data"`, `action`/`method` sama.
- Foto: JPG/PNG/WebP, maks 2 MB, maks `MaterialOfferImage::MAX_PER_OFFER` (3) termasuk foto lama. Error `photos` dan `photos.*` ditampilkan.
- Tidak ada query di Blade. Thumbnail di daftar tidak dibuat (controller hanya memberi `images_count`); tampilkan "N dari 3 foto".
- Teks tes lama: judul penawaran milik sendiri tampil di daftar, judul tampil di halaman ubah.

## Review Focus

1. Ada permintaan menunggu → dashboard menampilkan ajakan dengan jumlah dan tautan ke permintaan masuk → `PenyediaUiTest::test_dashboard_mengajak_menjawab_permintaan`.
2. Stok 0 → badge "Stok habis" (teks) di daftar → `test_stok_habis_ditandai_teks`.
3. Form hapus foto tidak bersarang di form utama → `test_form_hapus_foto_di_luar_form_utama` (cek tombol punya `form="hapus-foto-{id}"` dan form utama ditutup sebelum form hapus).
4. Kuota foto: penawaran dengan 3 foto menampilkan "Kuota foto penuh" dan input file tetap ada untuk mengganti setelah menghapus → `test_kuota_foto_ditampilkan`.
5. Hapus penawaran memakai dialog konfirmasi dengan penjelasan "dinonaktifkan" → `test_hapus_penawaran_memakai_konfirmasi`.

---

### Task 1: Komponen field dengan awalan/akhiran

**Files:** Modify `resources/views/components/form/field.blade.php`; Test `tests/Feature/Ui/KomponenFormTest.php`

**Interfaces — Produces:** props baru `awalan` (mis. "Rp") dan `akhiran` (mis. "kg"); akhiran dirender `<span data-akhiran>` supaya bisa diperbarui JS. Input diberi padding kiri/kanan sesuai.

- [ ] Tes `test_field_dengan_awalan_dan_akhiran`: `<x-form.field name="price" label="Harga" awalan="Rp" akhiran="per kg" />` → mengandung "Rp", `data-akhiran`, "per kg".
- [ ] Implementasi, tes PASS.

### Task 2: Dashboard penyedia dan daftar penawaran

**Files:** Modify `resources/views/provider/dashboard.blade.php`, `resources/views/provider/offers/index.blade.php`; Test `tests/Feature/Ui/PenyediaUiTest.php`

- [ ] Tes:
  - `test_dashboard_mengajak_menjawab_permintaan`: skenario `BuildsProcurement` + `createFromBundle` → penyedia A GET `provider.dashboard` → "menunggu jawabanmu", href `provider.requests.index`.
  - `test_dashboard_kosong_mengajak_tambah_material`: penyedia tanpa penawaran → "Tambah material pertamamu" + href `provider.offers.create`.
  - `test_stok_habis_ditandai_teks`: penawaran `quantity_available` 0 → "Stok habis".
  - `test_hapus_penawaran_memakai_konfirmasi`: daftar → `data-konfirmasi=` dan "dinonaktifkan".
- [ ] Implementasi:
  - Dashboard: `x-page-header` judul "Dashboard penyedia", aksi "Tambah material". Jika `$permintaanMenunggu > 0`: kartu biru "Ada N permintaan yang menunggu jawabanmu." + tombol "Lihat permintaan masuk". Dua `x-stat` (Penawaran material → `provider.offers.index`; Permintaan menunggu jawaban → `provider.requests.index`). Jika `$jumlahPenawaran === 0`: `x-empty-state` "Tambah material pertamamu...".
  - Daftar: `x-page-header` + aksi "Tambah material"; `.tabel-responsif` kolom Material (judul tautan ke edit), Kategori, Stok (+ `x-badge nada="merah"` "Stok habis" bila 0), Status (`x-badge :status`), Foto ("N dari 3"), Aksi (Ubah `x-button variant=kedua size=md`, Hapus tombol teks dalam form `data-konfirmasi="Hapus penawaran ini? Kalau sudah dipakai dalam paket atau permintaan, penawaran akan dinonaktifkan, bukan dihapus."`). Kosong → `x-empty-state`. Paginasi.
- [ ] Tes PASS.

### Task 3: Form tambah/ubah bertahap + foto

**Files:** Modify `resources/views/provider/offers/{_form,create,edit}.blade.php`, `resources/js/aplikasi.js`, `resources/css/app.css` bila perlu; Test `tests/Feature/Ui/PenyediaUiTest.php`

**Interfaces — Produces:**
- `_form` menerima variabel yang sama dari controller; lima `fieldset` berurutan: "1. Jenis material", "2. Spesifikasi", "3. Stok dan harga", "4. Foto", "5. Status".
- Jumlah stok `akhiran` = label satuan terpilih; harga `awalan="Rp"`, `akhiran="per {satuan}"`. JS: `select#unit[data-satuan-sumber]` memperbarui semua `[data-akhiran][data-pola]` (pola `{satuan}`).
- Foto: `input#photos[data-pratinjau-foto][data-sisa="{sisa}"]` → JS menampilkan pratinjau (URL.createObjectURL) di `[data-pratinjau-wadah]` dan peringatan bila jumlah file > sisa atau ada file > 2 MB (validasi tetap di server).
- Foto lama (ubah): grid gambar + tombol `type="submit" form="hapus-foto-{id}"`; form `id="hapus-foto-{id}"` (DELETE `provider.offers.images.destroy`, `data-konfirmasi="Hapus foto ini?"`) dirender setelah form utama.

- [ ] Tes:
  - `test_form_hapus_foto_di_luar_form_utama`: penawaran + `MaterialOfferImage::factory()` → GET edit → `form="hapus-foto-{id}"` ada, dan posisi `</form>` pertama < posisi `id="hapus-foto-{id}"`.
  - `test_kuota_foto_ditampilkan`: 3 foto → "Kuota foto penuh"; 1 foto → "Bisa tambah 2 foto lagi".
  - `test_form_dibagi_per_bagian`: GET create → urutan "Jenis material", "Spesifikasi", "Stok dan harga", "Foto", "Status"; `enctype="multipart/form-data"`.
- [ ] Implementasi; create/edit memakai `x-page-header` dengan kembali ke daftar, form dalam kartu (maks ±760px), tombol simpan di bawah.
- [ ] `php artisan test` PASS.

### Task 4: Verifikasi dan zip

- [ ] `npm run build`, `php artisan test` PASS. Screenshot dashboard, daftar, tambah, ubah (dengan foto) di 1280 dan 360; tidak ada scroll horizontal.
- [ ] Zip file yang berubah sejak Tahap 2 + `CATATAN-UI-TAHAP-3.md`.
