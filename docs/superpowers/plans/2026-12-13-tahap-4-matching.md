# Tahap 4 — Collective Fabric Matching: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans. Unit test ditulis lebih dulu (brief Jo).

**Goal:** Dari satu kebutuhan, sistem menyaring penawaran, menilai kecocokan, membentuk paling banyak 3 paket pasokan dari ≤ 4 penyedia, mengurutkannya, dan menyimpan hasil beserta parameter, rincian skor, dan alasan yang mudah dibaca.

**Architecture:** Algoritma berbasis aturan (bukan ML/AI), dipecah sesuai README di `app/Services/Matching/`: `CandidateFilter` → `CompatibilityScorer` → `BundleGenerator` → `BundleRanker` → `MatchingResultFormatter`, diorkestrasi `CollectiveMatchingService` yang juga menyimpan `matching_runs`, `match_bundles`, `match_bundle_items`. Empat komponen pertama murni (tanpa database) sehingga bisa diuji unit. Struktur data antarkomponen di `app/DTOs/Matching/`. Semua angka di `config/matching.php`.

**Spec:** brief Jo (aturan matching, Tahap 4, skenario uji) + README "Collective Fabric Matching". Atribut kebutuhan dibaca lewat `MaterialNeed::criteria()` (Tahap 3).

## Global Constraints

- Tidak commit, tidak push. Tanpa API AI/ML.
- Filter wajib: penawaran aktif, stok > 0, satuan sama, pemilik aktif, semua atribut wajib terpenuhi.
- Skor penawaran 0–100, bobot: jenis 30, ketebalan 25, dimensi 20, kondisi 15, warna/pola 10. Atribut yang tidak diisi dikeluarkan, bobot dinormalisasi ulang.
- Paket: maks 4 penyedia, heuristik (bukan semua kombinasi), maks 3 alternatif berbeda, alokasi ≤ stok, warna/pola seragam bila diwajibkan, kebutuhan yang tidak terpenuhi ditampilkan sebagai pemenuhan sebagian.
- Ranking paket: kecocokan 40, pemenuhan 35, biaya 10, lokasi 10, jumlah penyedia 5.
- Setiap paket menyimpan parameter, rincian skor, dan alasan.

## Rumus

### A. Filter wajib (CandidateFilter)

Penawaran ditolak (dengan alasan) jika salah satu berlaku:

| Syarat | Ditolak jika |
|---|---|
| Status | `status ≠ active` |
| Stok | `quantity_available ≤ 0` |
| Satuan | `unit ≠ kebutuhan.unit` |
| Pemilik | status penyedia `inactive` |
| Jenis wajib | `category_id ≠ target` |
| Ketebalan wajib | `thickness ≠ target` |
| Dimensi wajib | `length < panjang_min` atau `width < lebar_min` (dimensi penawaran kosong = gagal) |
| Kondisi wajib | `level(kondisi) < level(kondisi_min)` |
| Warna/pola wajib | `color ≠ target` / `pattern ≠ target` |
| Warna/pola seragam | warna/pola penawaran kosong (tidak bisa dijamin seragam) |

### B. Skor kecocokan penawaran (CompatibilityScorer)

Nilai per atribut `s_a` (0–100), hanya untuk atribut yang diisi di kebutuhan (wajib maupun preferensi):

- Jenis: `100` jika kategori sama, selain itu `0`.
- Ketebalan: `100` jika sama, `50` jika berdekatan (selisih level 1: tipis–sedang, sedang–tebal), selain itu `0`.
- Dimensi: rata-rata dari dimensi yang diisi, `min(tersedia / dibutuhkan, 1) × 100`; dimensi penawaran kosong = `0`.
- Kondisi: `100` jika level ≥ minimal, `50` jika satu tingkat di bawah, selain itu `0`.
- Warna/pola: rata-rata dari yang diisi; tiap bagian `100` jika sama (huruf kecil), selain itu `0`.

`Skor = Σ (w_a × s_a) / Σ w_a`, hanya atas atribut yang diisi. Jika tidak ada atribut yang diisi, skor = `100`.

### C. Pembentukan paket (BundleGenerator)

1. **Kelompok.** Jika warna/pola wajib seragam, kandidat dikelompokkan per (warna, pola); tiap paket hanya dari satu kelompok. Diambil maks 5 kelompok dengan total stok terbesar; tiap kelompok maks 30 kandidat dengan skor tertinggi.
2. **Greedy dengan 4 urutan** di setiap kelompok, alokasi `min(sisa, stok)`, berhenti saat sisa = 0, dan penawaran dari penyedia ke-5 dilewati:
   - `kecocokan`: skor ↓, stok ↓
   - `sedikit_penyedia`: total stok penyedia ↓, stok ↓
   - `biaya`: harga ↑ (tanpa harga paling akhir), skor ↓
   - `lokasi`: satu kota dengan pembeli dulu, lalu skor ↓
3. **Variasi leave-one-out:** dari paket `kecocokan`, jalankan ulang greedy tanpa masing-masing penawaran di dalamnya, supaya ada alternatif yang benar-benar berbeda.
4. Paket dengan isi identik (penawaran + jumlah) digabung. Total run greedy ≤ 5 kelompok × (4 + 4) = 40.

### D. Ranking paket (BundleRanker)

Untuk paket dengan alokasi `q_i`, skor penawaran `s_i`, harga `p_i`, jumlah penyedia `n`, kebutuhan `Q`:

- **Kecocokan** `K = Σ(q_i × s_i) / Σ q_i`
- **Pemenuhan** `P = min(Σ q_i / Q, 1) × 100`
- **Biaya** pakai harga rata-rata per satuan `ā = Σ(q_i × p_i) / Σ q_i`. `B = ā_min / ā × 100`, dengan `ā_min` = harga rata-rata termurah di antara paket yang harganya lengkap (jika `ā = 0`, `B = 100`). Paket dengan harga tidak lengkap: `B = 0` dan diberi catatan. Jika tidak ada satu pun paket berharga lengkap, komponen biaya dikeluarkan untuk semua paket.
- **Lokasi** `L = (Σ q_i dari penyedia yang kotanya sama dengan pembeli) / Σ q_i × 100`. "Kota" = bagian terakhir setelah koma, huruf kecil (`"Laweyan, Surakarta"` → `surakarta`). Jika lokasi pembeli kosong, komponen dikeluarkan.
- **Jumlah penyedia** `J = (5 − n) / 4 × 100` → 1 penyedia 100, 2 → 75, 3 → 50, 4 → 25.
- **Skor akhir** `= Σ w_c × c / Σ w_c` atas komponen yang dipakai (40, 35, 10, 10, 5).
- Seri: pemenuhan ↓, jumlah penyedia ↑, biaya total ↑. Diambil 3 teratas.

### E. Penjelasan (MatchingResultFormatter)

Per paket: `ringkasan` ("Memenuhi 10 dari 10 kg dari 3 penyedia."), `alasan` (komponen ranking dalam kalimat), `peringatan` (sebagian terpenuhi: "Kurang 1 kg dari kebutuhan."; harga tidak lengkap), dan per item catatan skor. Untuk run: daftar penawaran yang ditolak beserta alasannya.

---

## Review Focus

1. Satu penyedia punya beberapa penawaran → dihitung satu penyedia untuk batas 4 dan skor `J`.
2. Kebutuhan pecahan (7,5 meter) → alokasi 2 desimal, total tepat, tidak melebihi stok.
3. Tidak ada kandidat sama sekali → run tetap tersimpan, 0 paket, halaman menjelaskan alasan tiap penolakan.
4. Kebutuhan berstatus ditutup/terpenuhi → matching tidak bisa dijalankan.
5. Pengrajin lain membuka hasil matching orang lain → 403.

## Tasks

1. **Unit test dulu** (`tests/Unit/Services/Matching/`): `CandidateFilterTest`, `CompatibilityScorerTest`, `BundleGeneratorTest`, `BundleRankerTest`, `MatchingResultFormatterTest`. Termasuk skenario wajib 1–4 di level generator.
2. **Implementasi** `config/matching.php`, DTO (`ScoredOffer`, `FilterResult`, `BundleAllocation`, `BundleCandidate`, `RankedBundle`), lima komponen.
3. **Service + HTTP:** `CollectiveMatchingService::run(MaterialNeed): MatchingRun`, `Buyer\MatchingController` (`POST /pengrajin/kebutuhan/{need}/matching` → `buyer.matching.store`, `GET /pengrajin/matching/{run}` → `buyer.matching.show`), view `matching/show`, tombol di detail kebutuhan.
4. **Feature test** `tests/Feature/Matching/CollectiveMatchingTest.php`: skenario wajib 1–4 lewat database, hasil tersimpan (parameter, rincian, alasan), hak akses.
