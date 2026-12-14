# UI Tahap 6 — Hasil Collective Fabric Matching: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Pengrajin bisa membandingkan paket pasokan, memahami kenapa tiap paket direkomendasikan, melihat porsi tiap penyedia, lalu mengajukan permintaan untuk satu paket.

**Architecture:** Hanya view, satu komponen baru (`x-matching.bar-pemenuhan`), dan sedikit CSS. Data dari `Buyer\MatchingController@show` (`$run`, `$need`, `$labels`, `$rematchRequest`, `$activeRequest`) tidak berubah. Angka untuk baris perbandingan diambil dari kolom paket yang sudah ada (`total_quantity`, `fulfillment_ratio`, `estimated_total_cost`, `provider_count`, `final_score`). Penyebut bar = `matching_parameters['kebutuhan']['jumlah']` (pada pencocokan ulang ini adalah sisa, bukan jumlah awal).

**Tech Stack:** Laravel 13 Blade, Tailwind CSS 4, tanpa JS baru.

**Spec:** `2026-12-14-ui-tahap-6-matching.md` (project files) + komponen UI Tahap 1–5.

**Pengiriman:** `seraya-ui-tahap-6.zip`, file yang berubah sejak Tahap 5. Tidak commit, tidak push.

## Global Constraints

- Aturan Tahap 1 berlaku (token warna, tombol ≥48px, tanpa pola template AI).
- Matching disebut "algoritma berbasis aturan". Kata "AI" hanya muncul di kalimat "bukan AI".
- Logika tombol per paket tetap: `$rematchRequest` → form `buyer.procurement.append` "Tambahkan ke permintaan #N"; `elseif $activeRequest` → tautan ke permintaan berjalan; `elseif` kebutuhan Terbuka → form `buyer.procurement.store` dengan `textarea name="note"` dan "Ajukan permintaan untuk paket ini".
- Teks yang dicek tes tetap ada: "Paket {rank}", `explanation['ringkasan']` apa adanya, "berbasis aturan", "Belum ada kombinasi yang layak", judul + alasan penawaran ditolak, "Pencocokan ulang untuk sisa X {satuan}", "Tambahkan ke permintaan".
- Penawaran yang tidak ikut dirender server di dalam `<details>`, tidak lewat JS.
- Urutan komponen skor mengikuti `$labels`. Format angka memakai `$angka` / `$rupiah` yang sudah ada.
- Tidak ada query di Blade.

## Review Focus

1. Jumlah segmen bar = jumlah item paket, dan tiap segmen punya teks pendamping (nama penyedia + jumlah) → `test_bar_pemenuhan_satu_segmen_per_penyedia`.
2. Paket pemenuhan sebagian: peringatan tampil dan bar menyisakan bagian "Belum terpenuhi" → `test_paket_sebagian_menampilkan_peringatan_dan_sisa`.
3. Setelah permintaan diajukan, form ajukan hilang dan diganti tautan ke permintaan berjalan → `test_permintaan_berjalan_mengganti_form`.
4. Kalau tidak ada paket, penawaran yang tidak ikut langsung terbuka dan ada tautan ubah kebutuhan → `test_tanpa_paket_mengarah_ke_ubah_kebutuhan`.
5. Catatan untuk penyedia tetap di dalam form yang sama walau disembunyikan → `test_catatan_ada_di_dalam_form_ajukan`.

---

### Task 1: Komponen `x-matching.bar-pemenuhan`

**Files:** Create `resources/views/components/matching/bar-pemenuhan.blade.php`; Modify `resources/css/app.css`

**Interfaces — Produces:** `<x-matching.bar-pemenuhan :items="$bundle->items" :dibutuhkan="float" :satuan="string" />`. Bar visual `aria-hidden="true"`, segmen `data-segmen` dengan lebar `allocated/dibutuhkan*100%`, warna bergantian `bg-teal` / `bg-teal-logo`, label jumlah di dalam segmen bila lebar ≥ 14%. Di bawahnya `<ol>` legenda (penyedia + jumlah + persen) dan, bila kurang, baris "Belum terpenuhi: X {satuan}". Isi bar memakai `.bar-isi`.

- [ ] Tes (Task 3) mengecek `data-segmen` berjumlah = jumlah item dan nama penyedia ada di legenda.

### Task 2: Ringkasan atas + banner pencocokan ulang

**Files:** Modify `resources/views/matching/show.blade.php`

- [ ] `x-page-header` "Hasil Collective Fabric Matching", kembali ke `buyer.needs.show`.
- [ ] Kartu kebutuhan: judul, jumlah + satuan, kategori, waktu matching; jalur tiga angka "{diperiksa} penawaran diperiksa / {kandidat} lolos syarat wajib / {paket} paket disusun" dan kalimat "… penawaran lolos syarat wajib. Rekomendasi disusun dengan algoritma berbasis aturan, bukan AI."
- [ ] Banner biru pencocokan ulang: "Pencocokan ulang untuk sisa X {satuan} dari permintaan #N." + penjelasan penawaran lama tidak diikutkan.
- [ ] `@error('procurement')` sebagai `x-alert` (role=alert).

### Task 3: Kartu paket, perbandingan, rincian

**Files:** Modify `resources/views/matching/show.blade.php`; Test `tests/Feature/Ui/MatchingUiTest.php`

- [ ] Tes `test_paket_teratas_ditandai_dengan_teks`: "Paket 1" + "Rekomendasi teratas" + "berbasis aturan".
- [ ] Tes `test_bar_pemenuhan_satu_segmen_per_penyedia`: `substr_count(data-segmen)` = jumlah item paket 1 (+ item paket lain), nama penyedia tampil.
- [ ] Tes `test_paket_sebagian_menampilkan_peringatan_dan_sisa`: kebutuhan 20 kg dari stok 12 kg → "pemenuhan sebagian" + "Belum terpenuhi".
- [ ] Tes `test_catatan_ada_di_dalam_form_ajukan`: `assertSeeInOrder(['action="…/permintaan"', 'name="note"', 'Ajukan permintaan untuk paket ini'])`.
- [ ] Tes `test_permintaan_berjalan_mengganti_form`: setelah `createFromBundle`, tidak ada "Ajukan permintaan untuk paket ini", ada tautan `buyer.procurement.show`.
- [ ] Tes `test_penawaran_tidak_ikut_dilipat`: `<details` sebelum "Penawaran yang tidak ikut (1)", judul + alasan ada.
- [ ] Tes `test_tanpa_paket_mengarah_ke_ubah_kebutuhan`: "Belum ada kombinasi yang layak" + `href` `buyer.needs.edit`.
- [ ] Jalankan, pastikan FAIL.
- [ ] Implementasi: tabel "Bandingkan paket" (hanya bila > 1 paket, `tabel-responsif`, tautan `#paket-N`); `<article id="paket-N">` berisi judul + "Rekomendasi teratas" untuk rank 1 + skor akhir, ringkasan, bar, peringatan (`border-l-4 border-merah bg-krem`), dua kolom "Kenapa paket ini" / kotak aksi, tabel rincian penyedia (`tabel-responsif` + `data-label`), `<details>` rincian skor dengan bar kecil per komponen dan bobot %. Form ajukan: `<details>` "Tambah catatan untuk penyedia" berisi textarea di dalam form, `data-konfirmasi` menyebut jumlah penyedia.
- [ ] Bagian "Penawaran yang tidak ikut (N)" dalam `<details>` (terbuka bila tidak ada paket); bila daftar terpotong, tulis "Menampilkan N dari M".
- [ ] Tes PASS, lalu seluruh suite (`php artisan test`).

### Task 4: Build, screenshot, zip

- [ ] `npx vite build --config vite.lokal.config.js` (lokal; di repo Jo cukup `npm run build`).
- [ ] Screenshot 1280 + 360: normal (data contoh 10 kg jeans), sebagian, tanpa paket, pencocokan ulang. Cek tidak ada scroll horizontal.
- [ ] Zip file berubah + `CATATAN-UI-TAHAP-6.md` ke `/mnt/project-files/ui-tahap-6/`.
