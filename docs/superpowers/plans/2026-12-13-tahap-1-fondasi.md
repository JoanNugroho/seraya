# Tahap 1 — Fondasi Backend SERAYA: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menyiapkan fondasi backend MVP: konfigurasi, skema database seluruh tabel MVP, enum, model + relasi, factory, seeder data contoh, autentikasi email/password, dan hak akses berbasis peran serta kepemilikan.

**Architecture:** Laravel 13 MVC + domain service (README "Struktur Folder Proyek"). Nilai tetap disimpan sebagai kolom `string` di database dan di-cast ke PHP backed enum di `app/Enums/` (portabel SQLite/MySQL). Autentikasi ditulis sendiri (tanpa starter kit) dengan controller tipis, Form Request, dan view Blade polos. Hak akses: middleware `role:` untuk peran, middleware `active` untuk akun nonaktif, Policy untuk kepemilikan data.

**Tech Stack:** PHP 8.4.28, Laravel 13.17, Composer 2.8.4 (Laragon), Node 26 / npm 11, PHPUnit 12, SQLite (dev & test) dengan `.env.example` siap MySQL 8.4 (Laragon).

**Spec:** `README.md` + brief Joan di thread proyek (bagian "Keputusan yang melengkapi README" menang jika berbeda).

## Global Constraints

- Peran: `provider`, `buyer`, `admin`. Admin tidak bisa dibuat lewat registrasi.
- `users.status`: `active`, `inactive`. Akun nonaktif tidak bisa login.
- Login memakai email dan password.
- `thickness`: `tipis`, `sedang`, `tebal`. `condition`: `sangat_baik`, `baik`, `cacat_ringan`. Satuan: `kg`, `meter`, `lembar` (tanpa konversi).
- `material_offers` punya kolom `color` dan `pattern`.
- `production_plan_id` belum dipakai → kolom tidak dibuat (tabel `production_plans` di luar MVP).
- Di luar MVP (tidak dibuat): `production_plans`, `impact_records`, notifikasi, pembayaran, kurir.
- Tidak ada password/secret di repo. Seeder membaca `SEED_DEMO_PASSWORD` dari `.env`; jika kosong, buat password acak dan cetak ke konsol.
- Semua data seeder diberi label "Data contoh" (di nama/deskripsi).
- Jangan ubah README, landing page (`LandingController`, `resources/views/landing/*`, `layouts/public`, `resources/js/*`), atau migration bawaan; perubahan `users` lewat migration baru.
- Sebelum commit: `npm run build` dan `php artisan test` lulus. Commit lokal, tanpa push.

## Review Focus

1. Akun nonaktif yang **sudah login** lalu dinonaktifkan admin → request berikutnya harus ter-logout, bukan hanya diblok saat login. (Test di Task 4.)
2. Registrasi dengan `role=admin` dikirim manual lewat form palsu → harus ditolak validasi. (Test di Task 3.)
3. Email beda huruf besar/kecil (`Rani@X.com` vs `rani@x.com`) → dianggap sama saat registrasi dan login. (Test di Task 3.)
4. Pengguna peran lain membuka URL dashboard peran lain → 403, bukan 500/redirect loop. (Test di Task 4.)
5. Penyedia mencoba mengubah penawaran milik penyedia lain; pembeli melihat kebutuhan milik pembeli lain → Policy menolak. (Test di Task 5.)

---

## Struktur File

| File | Tanggung jawab |
|---|---|
| `app/Enums/{UserRole,UserStatus,Thickness,MaterialCondition,Unit,OfferStatus,NeedStatus,ProcurementStatus,ProviderItemStatus,ReportStatus}.php` | Nilai tetap + `label()` bahasa Indonesia |
| `database/migrations/2026_12_13_*` | 1 migration ubah `users` + 1 migration per tabel MVP |
| `app/Models/*` | Model, cast enum, relasi |
| `database/factories/*` | Factory tiap model (state `provider()`, `buyer()`, `admin()`, `inactive()`) |
| `database/seeders/{CategorySeeder,DemoDataSeeder}.php` | Kategori + data contoh skenario README |
| `app/Http/Controllers/Auth/*`, `app/Http/Requests/Auth/*` | Registrasi, login, logout |
| `app/Http/Controllers/{Provider,Buyer,Admin}/DashboardController.php`, `ProfileController.php` | Halaman sederhana per peran + profil |
| `app/Http/Middleware/{EnsureUserHasRole,EnsureUserIsActive}.php` | Hak akses peran & status |
| `app/Policies/{MaterialOfferPolicy,MaterialNeedPolicy}.php` | Kepemilikan data |
| `resources/views/layouts/app.blade.php`, `resources/views/auth/*`, `resources/views/{provider,buyer,admin}/dashboard.blade.php`, `resources/views/profile/edit.blade.php` | View polos untuk mencoba alur |
| `config/matching.php` | Disiapkan di Tahap 4, **tidak** di Tahap 1 |

---

### Task 1: Konfigurasi + Enum

**Files:**
- Modify: `.env.example` (APP_NAME=SERAYA, APP_LOCALE=id, APP_FAKER_LOCALE=id_ID, blok DB MySQL tanpa password, `SEED_DEMO_PASSWORD=`)
- Create: 10 enum di `app/Enums/`
- Test: `tests/Unit/EnumTest.php`

**Interfaces — Produces:**
- `UserRole: string { Provider='provider'; Buyer='buyer'; Admin='admin' }`, `UserRole::registrable(): array` → `[Provider, Buyer]`
- `UserStatus { Active='active'; Inactive='inactive' }`
- `Thickness { Tipis='tipis'; Sedang='sedang'; Tebal='tebal' }` + `level(): int` (0,1,2)
- `MaterialCondition { SangatBaik='sangat_baik'; Baik='baik'; CacatRingan='cacat_ringan' }` + `level(): int` (2,1,0 — lebih tinggi lebih baik)
- `Unit { Kg='kg'; Meter='meter'; Lembar='lembar' }`
- `OfferStatus { Active='active'; Inactive='inactive' }` (stok habis tetap `active` dengan quantity 0; filter matching memakai stok > 0)
- `NeedStatus { Open='open'; Fulfilled='fulfilled'; Closed='closed' }`
- `ProcurementStatus { Pending='pending'; PartiallyAccepted='partially_accepted'; Accepted='accepted'; Rejected='rejected'; Cancelled='cancelled' }`
- `ProviderItemStatus { Pending='pending'; Accepted='accepted'; Rejected='rejected' }`
- `ReportStatus { Open='open'; Resolved='resolved'; Dismissed='dismissed' }`
- Semua enum punya `label(): string` (Indonesia) dan `static values(): array`.

- [ ] Step 1: Test `test_level_ketebalan_dan_kondisi_berurutan` (`Thickness::Tipis->level() < Sedang < Tebal`; `SangatBaik->level() > Baik > CacatRingan`) dan `test_admin_tidak_bisa_registrasi` (`UserRole::registrable()` tidak berisi `Admin`).
- [ ] Step 2: `php artisan test --filter=EnumTest` → FAIL (class tidak ada).
- [ ] Step 3: Buat enum + ubah `.env.example`.
- [ ] Step 4: Jalankan lagi → PASS.

### Task 2: Migration, Model, Relasi, Factory

**Files:**
- Create migrations (urutan): `add_role_status_profile_to_users_table` (role string index default `buyer`, status string default `active`, phone nullable, location nullable), `material_categories` (name unique, description nullable), `material_offers`, `material_offer_images`, `material_needs`, `matching_runs`, `match_bundles`, `match_bundle_items`, `procurement_requests`, `procurement_request_items`, `reports`.
- Create models: `MaterialCategory, MaterialOffer, MaterialOfferImage, MaterialNeed, MatchingRun, MatchBundle, MatchBundleItem, ProcurementRequest, ProcurementRequestItem, Report`; modify `User`.
- Create factories untuk semua model; modify `UserFactory` (state `provider()`, `buyer()`, `admin()`, `inactive()`).
- Test: `tests/Feature/DatabaseSchemaTest.php`

**Kolom yang diputuskan (selain id/timestamps):**
- `material_offers`: provider_id FK users, category_id FK, title, description?, thickness, length? (cm), width? (cm), quantity_available decimal(12,2), unit, condition, color?, pattern?, price? decimal(12,2) **per satuan**, location, status. Index `(status, unit, category_id)`.
- `material_offer_images`: offer_id FK cascade, file_path.
- `material_needs`: user_id FK, category_id? FK, title, required_quantity decimal(12,2), unit, required_attributes json, preferred_attributes json, status.
- `matching_runs`: need_id FK cascade, run_id uuid unique, matching_parameters json.
- `match_bundles`: matching_run_id FK cascade, rank, total_quantity, fulfillment_ratio decimal(5,4), estimated_total_cost?, compatibility_score decimal(5,2), final_score decimal(5,2), provider_count, score_breakdown json, explanation json.
- `match_bundle_items`: bundle_id FK cascade, offer_id FK, allocated_quantity, unit, item_score decimal(5,2), score_breakdown json.
- `procurement_requests`: buyer_id FK users, need_id FK, bundle_id? FK nullOnDelete, status, note?.
- `procurement_request_items`: request_id FK cascade, offer_id FK, provider_id FK users, requested_quantity, unit, agreed_price?, provider_status, provider_note?, responded_at?.
- `reports`: reporter_id FK users, offer_id FK cascade, reason, description?, status, reviewed_by? FK users nullOnDelete, reviewed_at?.
- FK ke users dan offers di tabel transaksi memakai restrict (akun dinonaktifkan, bukan dihapus).

**Interfaces — Produces (relasi):**
- `User`: `offers()` hasMany MaterialOffer (provider_id), `needs()` hasMany MaterialNeed, `procurementRequests()` hasMany (buyer_id), `isRole(UserRole): bool`, `isActive(): bool`, `dashboardRoute(): string`; casts `role`→UserRole, `status`→UserStatus. Fillable **tidak** memuat `role`/`status` (diisi eksplisit).
- `MaterialOffer`: `provider()`, `category()`, `images()`, `scopeActive($q)`, `scopeAvailable($q)` (active + quantity > 0 + provider aktif); casts enum + decimal.
- `MaterialNeed`: `user()`, `category()`, `matchingRuns()`; casts `required_attributes`/`preferred_attributes` → array.
- `MatchingRun→bundles()`, `MatchBundle→run(), items()`, `MatchBundleItem→bundle(), offer()`, `ProcurementRequest→buyer(), need(), bundle(), items()`, `ProcurementRequestItem→request(), offer(), provider()`, `Report→reporter(), offer(), reviewer()`.

- [ ] Step 1: Test `test_relasi_inti_terhubung` (buat provider + offer + images via factory; assert `$provider->offers` berisi offer, `$offer->category` dan `$offer->images` benar, `$offer->thickness === Thickness::Tebal`); `test_scope_available_mengecualikan_stok_nol_nonaktif_dan_pemilik_nonaktif` (4 offer: normal, qty 0, status inactive, pemilik inactive → hanya 1); `test_rantai_matching_dan_pengadaan_terhubung` (need→run→bundle→item→offer; request→items→provider).
- [ ] Step 2: Jalankan → FAIL.
- [ ] Step 3: Migration, model, factory.
- [ ] Step 4: `php artisan migrate:fresh` di SQLite lokal sukses; test PASS.

### Task 3: Autentikasi (registrasi, login, logout, profil)

**Files:**
- Create: `app/Http/Controllers/Auth/{RegisterController,LoginController}.php`, `app/Http/Requests/Auth/{RegisterRequest,LoginRequest}.php`, `app/Http/Controllers/ProfileController.php`, `app/Http/Requests/ProfileUpdateRequest.php`, `resources/views/layouts/app.blade.php`, `resources/views/auth/{login,register}.blade.php`, `resources/views/profile/edit.blade.php`
- Modify: `routes/web.php` (tambah route; route `landing` tetap)
- Test: `tests/Feature/Auth/{RegistrationTest,LoginTest,ProfileTest}.php`

**Routes:** `GET/POST /daftar` (`register`), `GET/POST /masuk` (`login`), `POST /keluar` (`logout`), `GET/PATCH /profil` (`profile.edit`/`profile.update`). Guest-only untuk daftar/masuk.

**Aturan:**
- Register: name required max 100; email required email lowercase unique; password confirmed `Password::defaults()` (min 8); role `in:provider,buyer` (dari `UserRole::registrable()`); phone nullable max 20; location required max 100. Email di-lowercase sebelum validasi.
- Login: email lowercase; rate limit 5 kali/menit per email+IP (`RateLimiter`); gagal → error generik "Email atau password salah."; akun `inactive` dengan kredensial benar → ditolak dengan pesan "Akun kamu sedang nonaktif. Hubungi administrator.", tidak login.
- Setelah login/registrasi: regenerate session, redirect ke `$user->dashboardRoute()`.
- Profil: ubah name, phone, location (email & role tidak bisa diubah di sini).

- [ ] Step 1: Tests: `test_buyer_dan_provider_bisa_daftar_lalu_diarahkan_ke_dashboardnya`, `test_registrasi_sebagai_admin_ditolak` (POST role=admin → session error `role`, user tidak dibuat), `test_email_disimpan_huruf_kecil_dan_duplikat_beda_kapital_ditolak`, `test_login_berhasil`, `test_login_password_salah_gagal`, `test_akun_nonaktif_tidak_bisa_login` (`assertGuest`), `test_login_dibatasi_setelah_5_percobaan`, `test_logout`, `test_profil_bisa_diubah_tanpa_mengubah_role`.
- [ ] Step 2: Jalankan → FAIL.
- [ ] Step 3: Implementasi.
- [ ] Step 4: PASS.

### Task 4: Hak akses peran + status + dashboard sederhana

**Files:**
- Create: `app/Http/Middleware/{EnsureUserHasRole,EnsureUserIsActive}.php`, `app/Http/Controllers/{Provider,Buyer,Admin}/DashboardController.php`, `resources/views/{provider,buyer,admin}/dashboard.blade.php`
- Modify: `bootstrap/app.php` (alias `role`, `active`; `active` di-append ke grup `web`), `routes/web.php`
- Test: `tests/Feature/Auth/RoleAccessTest.php`

**Interfaces — Produces:** alias middleware `role:provider|buyer|admin` (boleh beberapa, dipisah koma), grup route `provider.*` prefix `/penyedia`, `buyer.*` prefix `/pengrajin`, `admin.*` prefix `/admin`; route name `provider.dashboard`, `buyer.dashboard`, `admin.dashboard`.
- `EnsureUserIsActive`: jika user login dan `status=inactive` → logout, invalidate session, redirect `login` dengan pesan akun nonaktif.

- [ ] Step 1: Tests: `test_tiap_peran_bisa_membuka_dashboardnya` (data provider 3 peran), `test_peran_lain_mendapat_403` (buyer → /penyedia, provider → /admin, dst.), `test_tamu_diarahkan_ke_login`, `test_akun_yang_dinonaktifkan_saat_login_langsung_dikeluarkan`.
- [ ] Step 2: FAIL. Step 3: implementasi. Step 4: PASS.

### Task 5: Policy kepemilikan

**Files:**
- Create: `app/Policies/{MaterialOfferPolicy,MaterialNeedPolicy}.php` (auto-discovery Laravel)
- Test: `tests/Feature/Auth/OwnershipPolicyTest.php`

**Aturan:**
- `MaterialOfferPolicy`: `viewAny`/`view` → semua user aktif (katalog publik untuk yang login; offer `inactive` hanya pemilik & admin); `create` → provider; `update`/`delete` → pemilik saja (admin tidak mengedit data penyedia, admin menonaktifkan lewat fitur admin di Tahap 6).
- `MaterialNeedPolicy`: `viewAny` → buyer & admin; `view` → pemilik atau admin; `create` → buyer; `update`/`delete` → pemilik.

- [ ] Step 1: Tests via `Gate::forUser()`: `test_penyedia_tidak_bisa_mengubah_penawaran_milik_orang_lain`, `test_pembeli_tidak_bisa_membuat_penawaran`, `test_penawaran_nonaktif_hanya_terlihat_pemilik_dan_admin`, `test_pembeli_tidak_bisa_melihat_atau_mengubah_kebutuhan_orang_lain`, `test_penyedia_tidak_bisa_membuat_kebutuhan`.
- [ ] Step 2: FAIL. Step 3: implementasi. Step 4: PASS.

### Task 6: Seeder data contoh

**Files:**
- Create: `database/seeders/{CategorySeeder,DemoDataSeeder}.php`; Modify: `DatabaseSeeder.php`
- Test: `tests/Feature/SeederTest.php`

**Isi:**
- Kategori: Jeans/Denim, Katun, Kanvas, Drill, Flanel, Linen, Perca campuran (deskripsi singkat).
- Pengguna (email `@contoh.seraya.test`, nama diawali "Data contoh –"): 1 admin, 4 penyedia A–D (lokasi area Surakarta), 1 pengrajin.
- Penawaran skenario README: A 4 kg, B 3 kg, C 5 kg jeans tebal (warna biru, kondisi baik), D 10 kg katun tipis. Deskripsi berisi "Data contoh".
- Password: `env('SEED_DEMO_PASSWORD')` atau `Str::password(16)` dan dicetak sekali lewat `$this->command->warn()`.

- [ ] Step 1: Test `test_seeder_membuat_skenario_readme` (`$this->seed()`; 1 admin, 4 provider, 1 buyer; total stok jeans tebal kg = 12; semua offer berlabel "Data contoh").
- [ ] Step 2: FAIL. Step 3: implementasi. Step 4: PASS; `php artisan migrate:fresh --seed` lokal sukses.

### Task 7: Verifikasi + commit

- [ ] `vendor/bin/pint --dirty`
- [ ] `npm run build` → sukses
- [ ] `php artisan test` → semua PASS (termasuk 3 test landing lama)
- [ ] Commit lokal di `main`: `feat: fondasi backend tahap 1 (skema, auth, hak akses)`. Tanpa push.
