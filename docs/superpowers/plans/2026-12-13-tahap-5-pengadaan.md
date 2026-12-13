# Tahap 5 — Pengadaan: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans. Test ditulis lebih dulu.

**Goal:** Pengrajin mengajukan permintaan ke semua penyedia dalam satu paket; tiap penyedia menerima atau menolak bagiannya; stok dikurangi saat diterima secara aman (transaksi + `lockForUpdate()`); jika ada penolakan, pengrajin bisa mencocokkan ulang sisa kebutuhan dan menambahkan paket baru ke permintaan yang sama.

**Architecture:** `App\Services\Procurement\ProcurementService` memegang semua aturan; controller tipis (`Buyer\ProcurementController`, `Provider\ProcurementItemController`). Pelanggaran aturan bisnis dilempar sebagai `ProcurementException` (pesan siap tampil). Pencocokan ulang memakai `CollectiveMatchingService::run()` yang diberi jumlah sisa dan daftar penawaran yang dikecualikan.

**Spec:** brief Jo (Tahap 5, skenario "dua permintaan diterima untuk stok yang sama") + README FR-07, FR-08, NFR-05, "Procurement Confirmation".

## Global Constraints

- Tidak commit, tidak push. Tanpa notifikasi, pembayaran, kurir.
- Stok **tidak** berubah saat permintaan dikirim; dikurangi saat penyedia menerima.
- Saat menerima: transaksi DB, baris penawaran dikunci `lockForUpdate()`, stok diperiksa ulang, lalu dikurangi dengan update bersyarat `WHERE quantity_available >= jumlah` (pengaman tambahan, tetap benar di SQLite yang mengabaikan `lockForUpdate`). Stok tidak pernah minus.
- Satu kebutuhan hanya boleh punya satu permintaan aktif (`pending` / `partially_accepted`).

## Aturan

**Membuat permintaan dari paket** (`createFromBundle(User $buyer, MatchBundle $bundle, ?string $note)`): kebutuhan milik pembeli dan berstatus terbuka; belum ada permintaan aktif; setiap penawaran di paket masih aktif, pemiliknya aktif, dan stoknya saat ini ≥ jumlah alokasi (jika tidak: "Stok … berubah sejak matching. Jalankan matching lagi."). Satu item per penawaran, `provider_id` = pemilik penawaran.

**Respons penyedia:** hanya pemilik item; item masih `pending`; permintaan tidak dibatalkan. Terima → `agreed_price` = harga penawaran saat itu, stok dikurangi. Tolak → catatan opsional, stok tetap.

**Status permintaan** (dihitung ulang setiap ada perubahan):

| Item | Status |
|---|---|
| semua diterima | `accepted` |
| semua ditolak | `rejected` |
| ada yang diterima (sisanya menunggu/ditolak) | `partially_accepted` |
| tidak ada yang diterima, masih ada yang menunggu | `pending` |

Kebutuhan menjadi `fulfilled` bila total diterima (semua permintaannya) ≥ jumlah kebutuhan.

**Batal:** pembeli bisa membatalkan selama belum ada item diterima.

**Pencocokan ulang** (`rematch(ProcurementRequest)`): sisa = kebutuhan − diterima − menunggu; harus > 0. Jalankan matching untuk sisa, mengecualikan semua penawaran yang sudah ada di permintaan. Snapshot run menyimpan `pencocokan_ulang: {permintaan_id, sisa, dikecualikan}`. Paket dari run itu ditambahkan lewat `appendBundle(ProcurementRequest, MatchBundle)` dengan pemeriksaan stok yang sama.

## Review Focus

1. Dua permintaan atas stok yang sama diterima berurutan → yang kedua gagal dengan pesan, stok tetap ≥ 0, item kedua tetap `pending` (bisa ditolak penyedia).
2. Model penawaran yang sudah usang di memori saat menerima → service membaca ulang dengan kunci, bukan memakai nilai lama.
3. Menerima/menolak dua kali, atau pada permintaan yang dibatalkan → ditolak.
4. Pengrajin lain melihat/membatalkan permintaan orang lain, atau mengajukan dari paket milik orang lain → 403. Penyedia lain merespons item yang bukan miliknya → 403.
5. Paket dari run pencocokan ulang tidak bisa dipakai untuk permintaan yang lain.

## Tasks

1. **Test** `tests/Feature/Procurement/`: `ProcurementRequestTest`, `ProviderResponseTest`, `StockIntegrityTest`, `RematchTest`.
2. **Service** `app/Services/Procurement/{ProcurementService,ProcurementException}.php`; perluasan `CollectiveMatchingService::run(MaterialNeed $need, ?float $quantity = null, array $excludeOfferIds = [], ?int $forRequestId = null)`.
3. **Policy** `ProcurementRequestPolicy` (view: pembeli pemilik/admin; update: pembeli pemilik), `ProcurementRequestItemPolicy` (respond: penyedia pemilik item).
4. **HTTP + view:** pengrajin `/pengrajin/permintaan` (index, show, store dari paket, batal, cocokkan ulang, tambah paket); penyedia `/penyedia/permintaan` (daftar item, terima, tolak). Tombol "Ajukan permintaan" di halaman hasil matching.
