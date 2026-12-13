# Tahap 2 — Material: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Penyedia bisa mengelola penawaran material beserta foto; semua pengguna yang login bisa menelusuri katalog dengan pencarian dan filter.

**Architecture:** Controller tipis (`Provider\MaterialOfferController`, `MarketplaceController`) memanggil `App\Services\Material\MaterialOfferService` (tulis) dan `MaterialCatalogService` (baca). Validasi di `app/Http/Requests/Material/`. Otorisasi lewat `MaterialOfferPolicy` dari Tahap 1. Filter katalog dibawa oleh DTO `App\DTOs\CatalogFilters`.

**Spec:** brief Jo (Tahap 2) + README FR-02, FR-03, NFR-04.

## Global Constraints

- Tidak commit (Jo yang commit). Tidak push.
- Foto: hanya `jpg`, `jpeg`, `png`, `webp`; maks **2 MB** per foto; maks **3 foto** per penawaran (PHP lokal `upload_max_filesize=2M`, `post_max_size=8M`). Disimpan di disk `public`, folder `offers/{offer_id}/`.
- `color` dan `pattern` disimpan huruf kecil dan di-trim (untuk aturan "warna seragam" di Tahap 4).
- Katalog hanya menampilkan penawaran `available()` (aktif, stok > 0, pemilik aktif).
- Kategori: Tahap 2 memakai kategori hasil seeder; kelola kategori oleh admin di Tahap 6.
- Katalog butuh login (FR-02 "semua pengguna" = semua peran).

## Review Focus

1. Penyedia B membuka/mengubah/menghapus penawaran penyedia A lewat URL langsung → 403. (CRUD test)
2. File `.svg`, `.php` yang di-rename `.jpg`, atau > 2 MB → ditolak; foto ke-4 → ditolak. (Upload test)
3. Menghapus penawaran yang sudah dipakai paket/permintaan → tidak dihapus (FK), tapi dinonaktifkan dengan pesan jelas. (CRUD test)
4. Kata kunci berisi `%` atau `_` → dicari sebagai teks biasa, bukan wildcard. (Katalog test)
5. Penawaran milik penyedia nonaktif → tidak tampil di katalog dan detailnya 404/403 untuk pembeli. (Katalog test)

---

### Task 1: CRUD penawaran (penyedia)

**Files:** Create `app/Services/Material/MaterialOfferService.php`, `app/Http/Requests/Material/MaterialOfferRequest.php`, `app/Http/Controllers/Provider/MaterialOfferController.php`, `resources/views/provider/offers/{index,create,edit,_form}.blade.php`; Modify `routes/web.php`, `app/Policies/MaterialOfferPolicy.php` (view: pemilik penawaran juga harus aktif untuk non-pemilik/non-admin). Test `tests/Feature/Material/ProviderOfferCrudTest.php`.

**Interfaces — Produces:**
- `MaterialOfferService::create(User $provider, array $data, array $photos = []): MaterialOffer`
- `MaterialOfferService::update(MaterialOffer $offer, array $data, array $photos = []): MaterialOffer`
- `MaterialOfferService::delete(MaterialOffer $offer): bool` — `true` dihapus permanen, `false` dinonaktifkan karena sudah dipakai `match_bundle_items`/`procurement_request_items`.
- Route `provider.offers.{index,create,store,edit,update,destroy}` di `/penyedia/penawaran`.

**Validasi:** category_id exists; title ≤150; description ≤2000; thickness/unit/condition `Rule::enum`; length, width nullable numeric 0.01–100000 (cm); quantity_available numeric 0–99.999.999 (2 desimal); price nullable numeric ≥0 (per satuan); location ≤100; color, pattern nullable ≤50; status `Rule::enum(OfferStatus)`.

**Tests:** buat (provider_id = penyedia login, warna dinormalisasi), daftar hanya milik sendiri, ubah, hapus permanen, hapus yang sudah dipakai → nonaktif, validasi satuan/ketebalan tak dikenal ditolak, penyedia lain → 403 untuk edit/update/destroy, pembeli → 403 di `/penyedia/penawaran`.

### Task 2: Foto

**Files:** Modify service + request (`photos` array maks 3, `photos.*` `File::image()->types([jpg,jpeg,png,webp])->max(2048)`, total foto lama + baru ≤ 3), `MaterialOfferImage` (accessor `url`), route `provider.offers.images.destroy`. Test `tests/Feature/Material/OfferImageUploadTest.php`.

**Tests:** jpg/png/webp tersimpan di `Storage::fake('public')`; svg ditolak; > 2 MB ditolak; foto ke-4 ditolak; hapus foto menghapus file; hapus penawaran menghapus semua file; penyedia lain tidak bisa menghapus foto.

### Task 3: Katalog

**Files:** Create `app/DTOs/CatalogFilters.php`, `app/Services/Material/MaterialCatalogService.php`, `app/Http/Requests/Material/CatalogFilterRequest.php`, `app/Http/Controllers/MarketplaceController.php`, `resources/views/marketplace/{index,show}.blade.php`. Route `marketplace.index` `/katalog`, `marketplace.show` `/katalog/{offer}`. Test `tests/Feature/Material/CatalogTest.php`.

**Interfaces — Produces:**
- `CatalogFilters { ?string q; ?int categoryId; ?Thickness thickness; ?MaterialCondition minCondition; ?Unit unit; ?string location; ?string color; ?float minQuantity; ?float maxPrice; string sort = 'terbaru' }`, `CatalogFilters::fromArray(array $validated): self`
- `MaterialCatalogService::search(CatalogFilters $f, int $perPage = 12): LengthAwarePaginator`

**Aturan filter:** `q` → LIKE pada title/description/color/pattern (wildcard di-escape); `minCondition` → kondisi ≥ yang dipilih; `location`, `color` → LIKE; `sort` ∈ `terbaru|harga_termurah|stok_terbanyak`. Paginasi membawa query string.

**Tests:** hanya penawaran available yang tampil; pencarian kata kunci; tiap filter; `%` literal; kondisi minimal; urutan harga; detail tampil; detail penawaran nonaktif → 403 untuk pembeli; tamu diarahkan ke login.
