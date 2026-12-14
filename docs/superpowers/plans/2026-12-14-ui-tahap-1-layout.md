# UI Tahap 1 — Layout Aplikasi dan Komponen Dasar: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Semua halaman setelah login (dan halaman masuk/daftar) memakai satu layout baru dengan navigasi per peran, plus komponen dasar yang dipakai ulang di UI Tahap 2–8.

**Architecture:** Hanya lapisan tampilan: `layouts/app.blade.php`, komponen Blade anonim di `resources/views/components/`, gaya di `@layer components` pada `resources/css/app.css`, dan satu file JS kecil `resources/js/aplikasi.js` untuk menu ponsel dan dialog konfirmasi. Tidak ada perubahan controller, route, model, atau tes lama.

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4 (Vite), JS tanpa library.

**Spec:** `2026-12-14-ui-00-ringkasan.md` + `2026-12-14-ui-tahap-1-layout.md` (project files).

**Pengiriman:** hasil dibungkus `seraya-ui-tahap-1.zip` berisi file yang berubah dengan path relatif dari root repo, untuk ditimpa ke folder `seraya`. Tidak commit, tidak push.

## Global Constraints

- Pakai token `app.css` (`bg-krem`, `bg-biru`, `bg-biru-tipis`, `text-teal`, `bg-merah-tombol`, `hover:bg-merah-tua`, `text-tinta`, `text-abu`, `border-garis`), tanpa hex mentah di view.
- Judul Young Serif (`font-serif`), isi Plus Jakarta Sans 18px, header `font-nav`. Font dimuat dengan `@fonts` seperti landing.
- Target sentuh tombol/tautan aksi minimal 48px (`min-h-12`).
- Hindari pola template AI: ikon di kotak di atas judul, label kapital di atas judul, satu kata judul berwarna lain.
- Jangan ubah `landing/*`, `layouts/public.blade.php`, `resources/js/app.js`, controller, route, tes lama.
- Status tidak hanya dibedakan warna; selalu ada teks label enum.
- `php artisan test` (191 tes lama + tes baru) dan `npm run build` lulus.

## Review Focus

1. Pengguna peran X tidak melihat menu peran Y → `LayoutTest::test_menu_sesuai_peran` (dataset tiga peran).
2. Menu aktif ditandai `aria-current="page"`, bukan hanya warna → `test_menu_aktif_memakai_aria_current`.
3. Pesan error `x-form.select` terhubung lewat `aria-describedby` → `KomponenFormTest::test_select_error_terhubung_aria`.
4. Paginasi tetap membawa query string filter (tes katalog lama `unit=kg&amp;page=2`) → tes lama `CatalogTest`.
5. Tamu di `/masuk` tidak melihat menu aplikasi atau tombol Keluar → `test_tamu_melihat_masuk_dan_daftar`.

---

### Task 1: Layout, header, navigasi per peran

**Files:**
- Modify: `resources/views/layouts/app.blade.php`
- Create: `resources/views/components/app/nav.blade.php` (daftar menu per peran, dipakai header desktop dan panel ponsel)
- Create: `resources/js/aplikasi.js`; Modify: `vite.config.js` (tambah input `resources/js/aplikasi.js`)
- Modify: `resources/css/app.css` (`@layer components`: `.nav-app`, gaya menu ponsel)
- Test: `tests/Feature/Ui/LayoutTest.php`

**Interfaces — Produces:**
- `<x-app.nav :mobile="false" />` merender `<ul>` tautan; tautan aktif memakai `aria-current="page"` berdasarkan `request()->routeIs(...)`.
- Menu (label → route, pola aktif): semua: Katalog → `marketplace.index` (`marketplace.*`); Penyedia: Penawaran saya → `provider.offers.index` (`provider.offers.*`), Permintaan masuk → `provider.requests.index` (`provider.requests.*`); Pengrajin: Kebutuhan saya → `buyer.needs.index` (`buyer.needs.*`, `buyer.matching.*`), Permintaan saya → `buyer.procurement.index` (`buyer.procurement.*`); Admin: Kategori, Pengguna, Laporan (`admin.categories.*`, `admin.users.*`, `admin.reports.*`). Dashboard → `dashboard` (aktif saat `*.dashboard`).
- Layout menyediakan: `@yield('title')`, `@yield('content')`, flash `session('status')` lewat `<x-alert>`, satu `<dialog data-dialog-konfirmasi>` untuk Task 3.
- `aplikasi.js`: tombol `[data-menu-tombol]` toggle `aria-expanded` + `hidden` pada `#menu-ponsel`, Escape menutup dan mengembalikan fokus.

- [ ] Step 1: Tulis tes `LayoutTest`:
  - `test_menu_sesuai_peran` (data provider provider/buyer/admin): GET dashboard peran → `assertSee` label menu perannya, `assertDontSee` label menu dua peran lain (mis. penyedia: lihat "Penawaran saya", tidak lihat "Kebutuhan saya" dan "Pengguna").
  - `test_menu_aktif_memakai_aria_current`: pengrajin GET `buyer.needs.index` → `assertSee('href="'.route('buyer.needs.index').'" aria-current="page"', false)`.
  - `test_tamu_melihat_masuk_dan_daftar`: GET `login` → lihat "Daftar", tidak lihat "Keluar".
  - `test_pesan_status_memakai_role_status`: pengrajin `withSession(['status' => 'Tersimpan.'])` GET `buyer.needs.index` → `assertSee('role="status"', false)` dan "Tersimpan.".
- [ ] Step 2: `php artisan test --filter=LayoutTest` → FAIL (aria-current belum ada).
- [ ] Step 3: Implementasi layout + `x-app.nav` + `aplikasi.js` + input Vite. Header putih sticky, logo `<x-logo prioritas />` ke `dashboard` (login) atau `landing` (tamu); desktop (`lg:`) menu sebaris, nama + peran, Profil, Keluar (form POST `logout`); ponsel tombol "Menu" membuka panel berisi menu yang sama. `@fonts` dan Cabinet Grotesk dimuat seperti `public.blade.php`. Footer satu baris.
- [ ] Step 4: `php artisan test` → semua PASS.

### Task 2: Komponen form

**Files:**
- Modify: `resources/views/components/form/field.blade.php`, `resources/views/components/form/select.blade.php`
- Create: `resources/views/components/form/textarea.blade.php`, `resources/views/components/form/checkbox.blade.php`
- Test: `tests/Feature/Ui/KomponenFormTest.php` (render dengan `$this->blade(...)` + `ViewErrorBag`)

**Interfaces — Produces:**
- `x-form.field` props tetap (`name`, `label`, `type`, `value`, `required`) + `hint` (opsional). `aria-describedby` menggabung `{name}-hint` dan `{name}-error` yang ada.
- `x-form.select` props tetap + `hint`; saat error: `aria-invalid="true" aria-describedby="{name}-error"`, pesan `<p id="{name}-error">`.
- `x-form.textarea` props: `name`, `label`, `value`, `rows=3`, `required`, `hint`.
- `x-form.checkbox` props: `name`, `label`, `checked=false`, `value='1'`, `hint`; label membungkus input, tinggi baris ≥48px, kotak `size-5`.
- Semua komponen meneruskan atribut lain lewat `$attributes` dan memakai `old($name, $value)` (kecuali password).
- Untuk nama array/bertitik (`photos[]`), `id` diubah jadi aman: `Str::slug` tidak dipakai; cukup ganti `[`, `]`, `.` dengan `-` lalu trim.

- [ ] Step 1: Tes `KomponenFormTest`:
  - `test_select_error_terhubung_aria`: render `<x-form.select name="unit" label="Satuan" :options="['kg'=>'kg']" />` dengan error `unit` → string mengandung `aria-invalid="true"`, `aria-describedby="unit-error"`, `id="unit-error"`.
  - `test_field_hint_dan_error_digabung`: field dengan `hint` + error → `aria-describedby="title-hint title-error"`.
  - `test_textarea_memakai_old_value`: session old `note=abc` → textarea berisi `abc`.
  - `test_checkbox_tercentang`: `:checked="true"` → atribut `checked`.
- [ ] Step 2: Jalankan → FAIL.
- [ ] Step 3: Implementasi. Gaya input: `min-h-12 rounded-xl border-garis bg-white px-4`, fokus `focus:border-teal`, error `border-merah-tombol`.
- [ ] Step 4: Jalankan semua tes → PASS (form lama tetap merender `name` yang sama).

### Task 3: Komponen tampilan (page-header, alert, card, badge, empty-state, stat, tabel responsif, dialog konfirmasi)

**Files:**
- Create: `resources/views/components/{page-header,alert,card,badge,empty-state,stat}.blade.php`
- Modify: `resources/css/app.css` (`.tabel-responsif`), `resources/js/aplikasi.js` (dialog konfirmasi)
- Test: `tests/Feature/Ui/KomponenTampilanTest.php`

**Interfaces — Produces:**
- `<x-page-header judul="..." deskripsi="..." :kembali="route(...)" kembali-label="...">` + slot `aksi`. Judul `h1`.
- `<x-alert jenis="sukses|error|info">` slot; `sukses`/`info` → `role="status"`, `error` → `role="alert"`.
- `<x-card>` slot; prop `nada="putih|biru"`.
- `<x-badge :status="$enum" />` → menampilkan `$status->label()`; nada dari `$status->value`: `pending`, `open` → biru; `accepted`, `active`, `resolved`, `fulfilled`, `partially_accepted` → teal; `rejected`, `cancelled` → merah; `inactive`, `closed`, `dismissed` → abu. Juga `<x-badge nada="...">teks</x-badge>`.
- `<x-empty-state :aksi-href="..." aksi-label="...">pesan</x-empty-state>`.
- `<x-stat label="..." :nilai="..." :href="..." />` → tautan satu baris (angka besar serif + label), bukan kartu dekoratif.
- `.tabel-responsif`: di bawah `sm`, `thead` disembunyikan secara visual, tiap `tr` jadi kartu, `td::before { content: attr(data-label) }`.
- Dialog konfirmasi: `<form data-konfirmasi="Hapus penawaran ini?">` → `aplikasi.js` mencegah submit, membuka `<dialog data-dialog-konfirmasi>` dengan pesan + tombol "Ya, lanjutkan" / "Batal"; "Ya" memanggil `form.submit()`. Tanpa JS, form terkirim biasa.

- [ ] Step 1: Tes `KomponenTampilanTest`:
  - `test_badge_menampilkan_label_enum`: `<x-badge :status="\App\Enums\ProviderItemStatus::Pending" />` → "Menunggu".
  - `test_alert_error_memakai_role_alert`.
  - `test_page_header_dengan_tautan_kembali`: mengandung `<h1` dan teks label kembali.
  - `test_empty_state_dengan_aksi`: mengandung href aksi.
- [ ] Step 2: Jalankan → FAIL.
- [ ] Step 3: Implementasi.
- [ ] Step 4: Jalankan → PASS.

### Task 4: Paginasi Bahasa Indonesia

**Files:**
- Create: `resources/views/vendor/pagination/tailwind.blade.php`, `resources/views/vendor/pagination/simple-tailwind.blade.php`
- Test: tes lama `tests/Feature/Material/CatalogTest.php` (query string ikut)

**Interfaces — Produces:** teks "Sebelumnya", "Berikutnya", "Menampilkan X–Y dari Z"; halaman aktif `aria-current="page"`; tiap tautan `min-h-12 min-w-12`; URL dari `$paginator->url()`/`$element` dicetak dengan `{{ }}` (menghasilkan `&amp;`).

- [ ] Step 1: Implementasi (berdasarkan view bawaan Laravel, diterjemahkan dan diberi gaya token).
- [ ] Step 2: `php artisan test --filter=CatalogTest` → PASS.

### Task 5: Verifikasi dan paket zip

- [ ] Step 1: `npm run build` dan `php artisan test` → semua PASS.
- [ ] Step 2: Screenshot 1280px dan 360px: dashboard penyedia, kebutuhan pengrajin, pengguna admin, halaman masuk, menu ponsel terbuka. Cek tidak ada scroll horizontal di 360px.
- [ ] Step 3: Buat `seraya-ui-tahap-1.zip` berisi semua file baru/berubah (path relatif root repo, termasuk plan ini) + `CATATAN-TAHAP-1.md` (daftar file, cara pasang, cara cek).
