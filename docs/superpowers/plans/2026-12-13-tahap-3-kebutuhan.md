# Tahap 3 — Kebutuhan Material: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Pengrajin bisa membuat, melihat, mengubah, menutup, dan menghapus kebutuhan material dengan atribut wajib dan preferensi, dalam format yang langsung dipakai matching di Tahap 4.

**Architecture:** Satu value object `App\DTOs\NeedCriteria` menjadi satu-satunya penerjemah antara form, kolom JSON `required_attributes`/`preferred_attributes`, dan (nanti) mesin matching. Controller `Buyer\MaterialNeedController` tipis, logika simpan di `App\Services\Material\MaterialNeedService`, validasi di `App\Http\Requests\Matching\MaterialNeedRequest` (folder sesuai README).

**Spec:** brief Jo (Tahap 3 + aturan matching) + README FR-04.

## Global Constraints

- Tidak commit, tidak push.
- Satuan (`kg`, `meter`, `lembar`) selalu syarat wajib; tidak ada konversi.
- Atribut yang bisa diisi: jenis (kategori), ketebalan, dimensi (panjang dan/atau lebar, cm), kondisi minimal, warna, pola. Masing-masing bisa **wajib** atau **preferensi**; yang kosong tidak dipakai (bobot dinormalisasi ulang di Tahap 4).
- Dua syarat paket: **warna seragam** dan **pola seragam** (semua item dalam satu paket harus sama), terpisah dari nilai warna/pola.
- Warna dan pola disimpan huruf kecil.
- Status: `open` saat dibuat; pengrajin boleh mengubah ke `closed`/`open`; `fulfilled` hanya diisi sistem (Tahap 5).

## Format JSON (dipakai Tahap 4)

Satu kunci hanya ada di salah satu objek. Contoh kebutuhan "10 kg jeans tebal, warna seragam, sebaiknya biru, kondisi minimal baik":

```json
required_attributes:  {"category_id": 1, "thickness": "tebal", "uniform_color": true}
preferred_attributes: {"color": "biru", "condition": "baik"}
```

Kunci: `category_id` (int), `thickness` (Thickness), `length`, `width` (float cm, kebutuhan minimal), `condition` (MaterialCondition, minimal), `color`, `pattern` (string), `uniform_color`, `uniform_pattern` (bool, hanya di `required_attributes`). Kolom `category_id` di tabel ikut disinkronkan untuk query/ERD.

## Review Focus

1. Mencentang "wajib" tanpa mengisi nilainya (mis. ketebalan wajib tapi kosong) → ditolak validasi, bukan disimpan sebagai syarat kosong.
2. Pengrajin lain membuka/mengubah/menghapus kebutuhan lewat URL langsung → 403. Penyedia membuka `/pengrajin/kebutuhan` → 403.
3. Menghapus kebutuhan yang sudah punya permintaan pengadaan → tidak dihapus, ditutup (`closed`).
4. Pengrajin mengirim `status=fulfilled` → ditolak.
5. JSON lama/rusak (kunci tak dikenal, nilai enum salah) → `NeedCriteria::fromNeed` mengabaikan kunci tak dikenal dan tidak melempar error.

---

### Task 1: NeedCriteria

**Files:** Create `app/DTOs/NeedCriteria.php`; Modify `app/Models/MaterialNeed.php` (`criteria(): NeedCriteria`). Test `tests/Unit/DTOs/NeedCriteriaTest.php`.

**Interfaces — Produces:**
```php
final readonly class NeedCriteria {
    public function __construct(
        public ?int $categoryId = null, public bool $categoryRequired = false,
        public ?Thickness $thickness = null, public bool $thicknessRequired = false,
        public ?float $length = null, public ?float $width = null, public bool $dimensionRequired = false,
        public ?MaterialCondition $minCondition = null, public bool $conditionRequired = false,
        public ?string $color = null, public bool $colorRequired = false,
        public ?string $pattern = null, public bool $patternRequired = false,
        public bool $uniformColor = false, public bool $uniformPattern = false,
    ) {}
    public static function fromForm(array $validated): self;          // kunci form: category_id, category_required, thickness, thickness_required, length, width, dimension_required, condition, condition_required, color, color_required, pattern, pattern_required, uniform_color, uniform_pattern
    public static function fromJson(?array $required, ?array $preferred): self;
    /** @return array{0: array<string,mixed>, 1: array<string,mixed>} [required, preferred] */
    public function toJson(): array;
    /** @return list<array{key: string, label: string, required: bool}> atribut yang terisi, untuk tampilan */
    public function filledAttributes(): array;
}
```
Flag `*Required` hanya bermakna bila nilainya terisi; nilai kosong → flag dianggap false.

**Tests:** form → JSON sesuai contoh di atas; JSON → objek → JSON identik (round trip); kunci tak dikenal & enum salah diabaikan; warna dinormalisasi lowercase/trim; atribut kosong tidak muncul di JSON maupun `filledAttributes()`.

### Task 2: CRUD kebutuhan

**Files:** Create `app/Services/Material/MaterialNeedService.php`, `app/Http/Requests/Matching/MaterialNeedRequest.php`, `app/Http/Controllers/Buyer/MaterialNeedController.php`, `resources/views/buyer/needs/{index,create,edit,show,_form}.blade.php`; Modify `routes/web.php` (resource `/pengrajin/kebutuhan`, `buyer.needs.*`), nav, dashboard pengrajin. Test `tests/Feature/Matching/MaterialNeedCrudTest.php`.

**Interfaces — Produces:**
- `MaterialNeedService::create(User $buyer, array $data): MaterialNeed`
- `MaterialNeedService::update(MaterialNeed $need, array $data): MaterialNeed`
- `MaterialNeedService::delete(MaterialNeed $need): bool` — `false` = ditutup karena sudah punya permintaan pengadaan.

**Validasi:** title wajib ≤150; required_quantity numeric >0, 2 desimal; unit enum; category_id exists nullable; thickness/condition enum nullable; length, width numeric 0.01–100000 nullable; color, pattern ≤50; semua `*_required`, `uniform_*` boolean; `X_required` → `X` wajib terisi (`required_if_accepted`); `dimension_required` → panjang atau lebar terisi; status (update saja) `in:open,closed`.

**Tests:** buat kebutuhan → JSON tersimpan sesuai format; daftar hanya milik sendiri; detail menampilkan label "Wajib"/"Preferensi"; ubah; tutup lewat status; hapus; hapus yang punya permintaan → closed; validasi "wajib tanpa nilai"; status `fulfilled` ditolak; pengrajin lain 403 (show/edit/update/destroy); penyedia 403.
