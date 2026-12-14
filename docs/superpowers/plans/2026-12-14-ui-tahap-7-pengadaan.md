# UI Tahap 7 — Permintaan Pengadaan: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pengrajin memantau jawaban tiap penyedia, membatalkan, dan mencari pengganti untuk sisa. Penyedia menerima atau menolak bagian yang ditujukan kepadanya.

**Architecture:** Hanya view, satu komponen baru (`x-pengadaan.bar-progres`), dan sedikit CSS. Controller, route, service, dan request tidak berubah. Data: `Buyer\ProcurementController` (`$requests`, `$procurement`, `$remaining`) dan `Provider\ProcurementItemController` (`$items`, item Menunggu sudah di atas).

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, tanpa JS baru (dua langkah tolak memakai `<details>`; konfirmasi memakai `data-konfirmasi` dari Tahap 1).

**Spec:** `2026-12-14-ui-tahap-7-pengadaan.md` (project files) + komponen UI Tahap 1–6.

**Pengiriman:** `seraya-ui-tahap-7.zip`, file yang berubah sejak Tahap 6. Tidak commit, tidak push. Zip tidak boleh berisi `auth/register.blade.php`, `RegisterController`, `layouts/public`, atau `landing/sections/*` (sedang diubah di folder lokal Jo).

## Rencana desain

- Warna dan font mengikuti sistem desain (krem, biru, teal, merah-tombol; Young Serif + Plus Jakarta Sans). Angka memakai font-sans.
- Satu elemen yang menonjol: **bar progres permintaan** di detail, gaya sama dengan bar paket Tahap 6. Panjang bar = jumlah kebutuhan. Segmen Diterima: teal penuh + jumlah di dalam. Segmen Menunggu: arsir teal-logo. Sisa yang belum diminta: arsir tipis seperti "Belum terpenuhi" di Tahap 6. Item Ditolak tidak mengisi bar; tetap muncul di legenda dengan ikon silang. Status tidak dibedakan hanya dengan warna: pola + teks + ikon.
- Daftar penyedia di detail adalah daftar baris, bukan kotak kartu yang seragam: nama + material, jumlah, badge status, lalu kolom "tindak lanjut" (kontak `tel:` untuk Diterima, alasan untuk Ditolak, "Menunggu jawaban penyedia" untuk Menunggu).
- Sisa > 0: panel biru dengan kalimat "Sisa kebutuhan yang belum diminta: X kg" dan tombol "Cari pengganti untuk sisa X kg" berdampingan. Batalkan: tombol `kedua` dengan dialog konfirmasi.
- Penyedia: dua kelompok "Perlu dijawab (N)" dan "Sudah dijawab". Kartu Menunggu memperlihatkan "Diminta X" di samping "Stok sekarang Y"; kalau Y < X ada peringatan dan tautan ubah stok. Tolak = `<details>` "Tolak" yang membuka form berisi alasan opsional + "Kirim penolakan".
- Tanpa kesan keranjang/checkout: tidak ada total harga, tidak ada kata "bayar"/"checkout".

## Global Constraints

- Aturan Tahap 1 berlaku (token warna, tombol ≥48px, tanpa pola template AI).
- Logika tetap: "Cari pengganti untuk sisa X" hanya bila status Menunggu respons / Diterima sebagian / Ditolak, `$remaining > 0`, dan kebutuhan Terbuka. "Batalkan permintaan" hanya bila Menunggu respons atau Ditolak. Nomor telepon hanya untuk item Diterima (dua sisi).
- Terima/Tolak hanya untuk item Menunggu yang permintaannya tidak Dibatalkan. Form tolak tetap satu POST dengan `provider_note` (maks 500).
- Kalimat tetap: "Stok baru dikurangi saat kamu menerima. Harga, pengiriman, dan serah terima disepakati langsung dengan pengrajin." dan "Permintaan dibatalkan pengrajin".
- Teks yang dicek tes lama: judul kebutuhan di daftar, judul penawaran + "Menunggu" di detail, "Jeans A" di permintaan masuk.

## Review Focus

1. Status campuran (A diterima, B ditolak dengan alasan): nomor A tampil sebagai `tel:`, nomor B tidak, alasan B tampil, tombol cari pengganti ada → `test_detail_status_campuran`.
2. Stok penyedia sudah kurang dari yang diminta: peringatan tampil sebelum menekan Terima → `test_peringatan_stok_kurang`.
3. Permintaan dibatalkan: penyedia melihat "Permintaan dibatalkan pengrajin" tanpa form terima/tolak → `test_permintaan_dibatalkan_tanpa_tombol`.
4. Galat validasi alasan tolak: lipatan tolak item yang sama terbuka lagi dengan pesan galat → `test_galat_alasan_membuka_lipatan_item_itu`.
5. Permintaan Diterima penuh: tidak ada tombol batal maupun cari pengganti → `test_permintaan_diterima_tanpa_aksi`.

---

### Task 1: Komponen `x-pengadaan.bar-progres` + CSS

**Files:** Create `resources/views/components/pengadaan/bar-progres.blade.php`; Modify `resources/css/app.css` (`.pola-menunggu`)

**Interfaces — Produces:** `<x-pengadaan.bar-progres :items="$procurement->items" :dibutuhkan="float" :sisa="float" :satuan="string" />`. Bar `aria-hidden`, segmen `data-segmen="accepted|pending"` untuk item Diterima/Menunggu (urut: Diterima dulu), lalu sisa. Legenda `<ol>` berisi semua item (termasuk Ditolak, dengan "tidak dihitung") dan baris "Belum diminta" bila sisa > 0.

### Task 2: Daftar dan detail permintaan pengrajin

**Files:** Modify `resources/views/buyer/procurement/index.blade.php`, `resources/views/buyer/procurement/show.blade.php`; Test `tests/Feature/Ui/PengadaanUiTest.php`

- [ ] Tes `test_daftar_permintaan_berupa_kartu`: judul kebutuhan, `#id`, label status, tautan ke detail.
- [ ] Tes `test_daftar_kosong_mengarah_ke_kebutuhan`: `href` `buyer.needs.index`.
- [ ] Tes `test_detail_status_campuran`: A diterima, B ditolak alasan "Stok dipakai pesanan lain" → `tel:` + nomor A, tidak ada nomor B, alasan B, "1 dari 3 penyedia sudah menerima", "Sisa kebutuhan yang belum diminta", "Cari pengganti untuk sisa".
- [ ] Tes `test_batal_memakai_konfirmasi`: form `buyer.procurement.cancel` punya `data-konfirmasi`, tanpa `onsubmit`.
- [ ] Tes `test_permintaan_diterima_tanpa_aksi`: semua item diterima → tidak ada "Batalkan permintaan" maupun "Cari pengganti".
- [ ] Implementasi; index berupa daftar tautan kartu (`<ul>`), empty state ke `buyer.needs.index`. Detail: header + badge, kalimat progres, bar, panel sisa + aksi, daftar penyedia, catatan pengrajin, aksi batal.

### Task 3: Permintaan masuk penyedia

**Files:** Modify `resources/views/provider/requests/index.blade.php`; Test `tests/Feature/Ui/PengadaanUiTest.php`

- [ ] Tes `test_permintaan_masuk_dikelompokkan`: setelah A menerima satu item dan ada item Menunggu lain untuk penyedia yang sama → `assertSeeInOrder(['Perlu dijawab', 'Sudah dijawab'])`.
- [ ] Tes `test_tolak_dua_langkah_satu_form`: `assertSeeInOrder(['<details', 'action="…/tolak"', 'name="provider_note"', 'Kirim penolakan'])`.
- [ ] Tes `test_peringatan_stok_kurang`: stok penawaran diubah jadi 1 → "kurang dari yang diminta".
- [ ] Tes `test_permintaan_dibatalkan_tanpa_tombol`: setelah `cancel` → "Permintaan dibatalkan pengrajin", tidak ada `action` terima.
- [ ] Tes `test_galat_alasan_membuka_lipatan_item_itu`: POST tolak dengan alasan 501 karakter + `item`, ikuti redirect → `<details open` dan "Catatan maksimal 500 karakter." (`withViewErrors` tidak bisa dipakai di tes HTTP karena middleware menimpa `$errors`).
- [ ] Implementasi: partisi `$items` menjadi Menunggu-dan-bisa-dijawab vs lainnya; form tolak berisi `input type="hidden" name="item"` (diabaikan controller, dipakai untuk membuka lipatan yang benar setelah galat).

### Task 4: Build, screenshot, zip

- [ ] `npx vite build --config vite.lokal.config.js`; `php artisan test`.
- [ ] Screenshot 1280 + 360: Menunggu, Diterima sebagian, Ditolak, Dibatalkan (pengrajin) dan permintaan masuk (penyedia). Cek tidak ada scroll horizontal.
- [ ] Zip file berubah + `CATATAN-UI-TAHAP-7.md` ke `/mnt/project-files/ui-tahap-7/`.
