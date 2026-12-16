# Uji Penuh dan Pelengkapan Roadmap: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: superpowers:subagent-driven-development. Steps use checkbox (`- [ ]`) syntax.

**Goal:** Website SERAYA lulus pengujian menyeluruh dan semua fitur perangkat lunak di Roadmap README terbangun: Production Material Planner, Circular Impact Tracker, Demand Intelligence Dashboard, Notifikasi, dan penyempurnaan aksesibilitas.

**Spec:** `README.md` (bagian Fitur Utama, Pengembangan Lanjutan, Kebutuhan Nonfungsional, Rancangan Basis Data, Batasan MVP, Roadmap). README adalah sumber kebenaran.

**Architecture:** Laravel 13 MVC + Domain Service. Controller tipis; logika di `app/Services/<Domain>/`. Enum string di `app/Enums/` (pakai trait `HasValues`, method `label()` berbahasa Indonesia). View Blade di folder yang sudah disiapkan README: `resources/views/production/`, `resources/views/impact/`, `resources/views/analytics/`. Service di `app/Services/Production/`, `app/Services/Impact/`, `app/Services/Analytics/`.

**Tech Stack:** Laravel 13, PHP 8.3+ (kode harus jalan di 8.3 dan 8.4), Blade, Tailwind CSS 4 (token di `resources/css/app.css`), SQLite untuk test, PHPUnit 12.

## Global Constraints

- Bahasa UI: Indonesia yang sederhana. Nama route/URL Indonesia seperti yang sudah ada (`/pengrajin/...`, `/penyedia/...`, `/admin/...`).
- Warna hanya lewat token (`bg-krem`, `text-teal`, `bg-merah-tombol`, `text-tinta`, `text-abu`, `border-garis`, `bg-biru-muda`, dst.), tidak ada hex mentah di Blade. Tombol bertulisan putih memakai `bg-merah-tombol` (bukan `#E53935`). Tombol/target sentuh minimal 48px tinggi.
- Pakai komponen yang sudah ada: `x-page-header`, `x-card`, `x-badge`, `x-alert`, `x-empty-state`, `x-button`, `x-aksi-kain`, `x-form.*`, `x-stat`, `.tabel-responsif`, dan `data-konfirmasi` untuk aksi berbahaya. Tiru pola halaman yang mirip (mis. `resources/views/buyer/needs/*`, `resources/views/admin/*`). Hindari pola template AI: ikon di dalam kotak di atas judul, label huruf kapital di atas setiap judul, satu kata diberi warna lain di judul.
- Kejujuran data: angka hanya dihitung dari database. Tanpa statistik, testimoni, atau prediksi palsu. Data seeder diberi label "Data contoh". Demand Intelligence bukan prediksi pasar. Dampak tidak pernah dihitung dari jumlah penawaran atau pesanan; hanya dari konfirmasi penerimaan/pemanfaatan oleh pengrajin. Matching tetap berbasis aturan (bukan ML/AI).
- Satuan tidak dikonversi: jumlah selalu dikelompokkan per satuan (`App\Enums\Unit`: kg, meter, lembar).
- Akses: setiap data milik pengguna hanya bisa dilihat/diubah pemiliknya (pakai Policy seperti `MaterialNeedPolicy`), dan route dibatasi middleware `role:...` yang sudah ada. Test akses wajib untuk tiap fitur.
- Pembaruan data yang menyentuh lebih dari satu baris memakai `DB::transaction`.
- Jangan mengubah `README.md` kecuali di Task 8. Jangan menambah dependensi Composer/npm kecuali disebut task.
- Jangan `git push`. Commit lokal per task (pesan Bahasa Indonesia, gaya `feat: ...`/`fix: ...`/`test: ...`).
- Sebelum commit: `php artisan test` harus lulus seluruhnya. Untuk build aset di container cloud pakai `npx vite build -c vite.cloud.config.js` (config tanpa font Bunny karena host font diblokir); jangan mengubah `vite.config.js`.
- Jangan mengubah `composer.lock` (vendor di container di-resolve untuk PHP 8.3; lock asli untuk PHP 8.4 milik tim).
- Tes yang sudah ada tidak boleh dihapus atau dilemahkan untuk membuatnya lulus, kecuali Task 1 yang secara eksplisit menilai tes basi.

---

### Task 1: Perbaiki 3 tes yang gagal di main

**Files:** `tests/Feature/Ui/DashboardPeranTest.php`, `tests/Feature/Ui/PengrajinUiTest.php`, `tests/Feature/Ui/TampilanLansiaTest.php`, dan view terkait bila perlu (`resources/views/dashboard/*`, `resources/views/layouts/*`, `resources/views/auth/*`).

Kegagalan saat ini (293 tes, 3 gagal):
1. `DashboardPeranTest::test_penyedia_bisa_membuka_stok_dan_permintaannya` mengharapkan teks "Ruang penyedia" di dashboard penyedia.
2. `PengrajinUiTest::test_dashboard_menautkan_ringkasan` mengharapkan teks "berbasis aturan" di dashboard pengrajin.
3. `TampilanLansiaTest::test_halaman_aplikasi_memakai_skala_huruf_besar` mengharapkan `class="skala-besar"` di halaman Masuk.

- [ ] Untuk tiap tes, cari dengan `git log -S'<teks>' --oneline` dan `git log -p` kapan teks/kelas itu hilang dari view dan apakah penghapusannya disengaja (commit redesign/style) atau regresi.
- [ ] Jika disengaja (redesign Jo/Adnan), perbarui tes agar memeriksa perilaku yang setara pada tampilan baru (jangan hanya menghapus asersi). Untuk "berbasis aturan": klaim README bahwa matching berbasis aturan penting untuk kejujuran; jika teks itu hilang dari dashboard pengrajin, pastikan teks penjelas itu tetap ada di halaman hasil matching dan arahkan asersi ke sana, atau kembalikan satu kalimat kecil di dashboard bila tidak ada di mana pun.
- [ ] Untuk `skala-besar`: periksa CSS (`resources/css/*.css`, `public/css/*.css`) apakah kelas `skala-besar` masih dipakai. Jika halaman masuk/daftar sengaja tidak memakainya lagi, sesuaikan tes ke mekanisme skala yang berlaku sekarang; jika regresi, kembalikan kelasnya.
- [ ] `php artisan test` lulus seluruhnya. Commit `fix: sesuaikan tes UI yang basi dengan tampilan terbaru`.
- [ ] Di laporan, jelaskan per tes: regresi atau tes basi, dan buktinya (hash commit).

### Task 2: Production Material Planner

**Spec:** README "Pengembangan Lanjutan" (P1) dan ERD `production_plans`, relasi `production_plans |o--o{ material_needs`.

**Files (buat):**
- `database/migrations/2026_12_16_000001_create_production_plans_table.php`: `id`, `user_id` FK users (restrictOnDelete), `product_name` string 150, `target_quantity` unsignedInteger, `material_recipe` json, `status` string 20 default `draft` index, `note` text nullable, timestamps.
- `database/migrations/2026_12_16_000002_add_production_plan_id_to_material_needs_table.php`: `production_plan_id` nullable FK ke production_plans, `nullOnDelete`.
- `app/Enums/ProductionPlanStatus.php`: `Draft='draft'` ("Draf"), `Active='active'` ("Berjalan"), `Done='done'` ("Selesai").
- `app/Models/ProductionPlan.php` (+ factory `database/factories/ProductionPlanFactory.php`): casts `material_recipe` array, `status` enum; relasi `user()`, `needs()` (hasMany MaterialNeed, FK `production_plan_id`). Tambah `MaterialNeed::productionPlan()` belongsTo.
- `app/Services/Production/ProductionPlanService.php`.
- `app/Policies/ProductionPlanPolicy.php` (hanya pemilik; daftarkan seperti policy lain).
- `app/Http/Requests/ProductionPlanRequest.php`.
- `app/Http/Controllers/Buyer/ProductionPlanController.php` (resource tanpa `show` terpisah bila tidak perlu; minimal index, create, store, show, edit, update, destroy) + aksi `createNeed`.
- Views `resources/views/production/{index,create,edit,show,_form}.blade.php`.
- Tests: `tests/Unit/Services/ProductionPlanServiceTest.php`, `tests/Feature/Production/ProductionPlanTest.php`.

**Resep (`material_recipe`)**: list baris, tiap baris `{ "material": string ≤100, "category_id": int|null, "usage_per_unit": decimal > 0, "unit": Unit value, "waste_percent": decimal 0–100 (default 0) }`. Minimal 1 baris, maksimal 10.

**Rumus (service):** `kebutuhan_baris = target_quantity × usage_per_unit × (1 + waste_percent / 100)`, dibulatkan **ke atas** ke 2 desimal (`ceil(x * 100) / 100`, hati-hati floating point: hitung dengan pembulatan aman, mis. `round(x, 6)` dulu). `ProductionPlanService::requirements(ProductionPlan $plan): array` mengembalikan per baris `material, category, unit, usage_per_unit, waste_percent, total_quantity, need_id|null` (need yang sudah dibuat dari baris ini). Tampilkan juga total per satuan (tanpa konversi).

**Membuat kebutuhan:** `POST /pengrajin/rencana/{plan}/baris/{index}/kebutuhan` (`buyer.plans.needs.store`) membuat `MaterialNeed` milik pengrajin: `title` = "{product_name} – {material}" (maks 150), `category_id`, `required_quantity` = total baris, `unit`, `production_plan_id`, status open, atribut kosong. Satu baris hanya bisa dijadikan kebutuhan sekali (cek need dengan plan + judul sama, atau simpan `need_id` per baris di JSON — pilih salah satu dan uji). Setelah dibuat, status rencana `draft → active`; redirect ke `buyer.needs.edit` dengan pesan status agar pengrajin melengkapi spesifikasi. Mengubah resep tidak mengubah kebutuhan yang sudah dibuat (tampilkan catatan itu).

**Route:** dalam grup `role:buyer`: `Route::resource('rencana', ProductionPlanController::class)->parameters(['rencana' => 'plan'])->names('plans')` + route kebutuhan di atas. Tambah menu "Rencana produksi" di `resources/views/components/app/nav.blade.php` untuk pengrajin (ikon yang sudah ada di `x-ikon`, aktif untuk `buyer.plans.*`). Pastikan header desktop tidak meluber di 1280px (cek kelas lebar nav; bila sempit, pendekkan label).

**Form:** baris resep dinamis dengan JS kecil progresif (tambah/hapus baris) di `resources/js/aplikasi.js` atau file baru yang diimpor olehnya; tanpa JS tetap ada minimal 3 baris kosong yang bisa diisi. Label jelas: "Pemakaian per produk", "Satuan", "Cadangan sisa potong (%)". Tampilkan pratinjau rumus di halaman detail: "50 tas × 0,4 meter × (1 + 10%) = 22 meter".

- [ ] Tes unit rumus: 50 × 0,4 × 1,10 = 22,00; 3 × 0,333 × 1 = 1,00 (pembulatan ke atas 0,999 → 1,00); waste 0.
- [ ] Tes fitur: buat rencana valid; validasi (target 0, resep kosong, usage ≤ 0, unit tidak valid, waste > 100); pengrajin lain mendapat 403/404; penyedia ditolak route; buat kebutuhan dari baris → need tersimpan dengan jumlah dan `production_plan_id` benar, status rencana `active`; baris yang sama tidak bisa dibuat dua kali; hapus rencana tidak menghapus kebutuhan (FK null).
- [ ] Halaman detail kebutuhan (`buyer/needs/show`) menampilkan tautan "Dari rencana: {product_name}" bila berasal dari rencana.
- [ ] Commit `feat: production material planner`.

### Task 3: Circular Impact Tracker

**Spec:** README alur langkah 8, ERD `impact_records`, Batasan MVP ("membedakan material yang ditawarkan, dipesan, diterima, dan benar-benar dimanfaatkan kembali"), Target Dampak (berat diterima dan berat dikonfirmasi digunakan kembali).

**Files (buat):**
- `database/migrations/2026_12_16_000003_create_impact_records_table.php`: `id`, `request_item_id` FK procurement_request_items **unique** cascadeOnDelete, `quantity_received` decimal(12,2), `quantity_reused` decimal(12,2) default 0, `unit` string 20, `note` text nullable, `confirmed_at` timestamp, timestamps.
- `app/Models/ImpactRecord.php` (+ factory), relasi `item()`; `ProcurementRequestItem::impact()` hasOne.
- `app/Services/Impact/ImpactService.php`: `record(User $buyer, ProcurementRequestItem $item, float $received, float $reused, ?string $note): ImpactRecord` (upsert; memvalidasi aturan bisnis dan melempar `ImpactException` berpesan Indonesia), `summaryForBuyer(User)`, `summaryForProvider(User)`, `platformSummary()`. Ringkasan per satuan: `diterima`, `dimanfaatkan`, `jumlah_item`; plus daftar item terbaru.
- `app/Http/Controllers/Buyer/ImpactController.php` (`index`, `store`), `app/Http/Controllers/Provider/ImpactController.php` (`index`).
- `app/Http/Requests/ImpactRecordRequest.php`.
- Views `resources/views/impact/{buyer,provider,_ringkasan}.blade.php` dan form konfirmasi di `resources/views/buyer/procurement/show.blade.php` (per item yang diterima penyedia).
- Tests `tests/Feature/Impact/ImpactTrackerTest.php`, `tests/Unit/Services/ImpactServiceTest.php`.

**Aturan:** hanya item dengan `provider_status = accepted`, milik permintaan pengrajin yang login. `0 < received ≤ requested_quantity`; `0 ≤ reused ≤ received`. Unit disalin dari item. `confirmed_at = now()`. Konfirmasi boleh diperbarui (mis. awalnya diterima, belum dimanfaatkan; kemudian dimanfaatkan).

**Route:** `POST /pengrajin/permintaan/item/{item}/dampak` (`buyer.impact.store`), `GET /pengrajin/dampak` (`buyer.impact.index`), `GET /penyedia/dampak` (`provider.impact.index`). Menu "Dampak" untuk pengrajin dan penyedia di nav (atau tautan dari dashboard bila nav penuh; putuskan dan laporkan).

**Teks jujur:** di halaman dampak tulis bahwa angka hanya berasal dari konfirmasi pengrajin, dipisah "Diterima" dan "Dimanfaatkan kembali", per satuan. Tanpa konversi ke CO₂ atau rupiah.

- [ ] Tes: konfirmasi item diterima tersimpan; item pending/ditolak ditolak; reused > received ditolak; received > requested ditolak; pengrajin lain 403; penyedia melihat ringkasan dari item miliknya saja; ringkasan per satuan tidak menjumlah kg dengan meter; update konfirmasi menimpa (unique).
- [ ] Commit `feat: circular impact tracker`.

### Task 4: Demand Intelligence Dashboard

**Spec:** README Pengembangan Lanjutan ("Merangkum permintaan material, kebutuhan yang belum terpenuhi, dan kategori yang sering dicari berdasarkan data di platform") dan Batasan MVP ("bukan prediksi pasar eksternal").

**Files (buat):**
- `app/Services/Analytics/DemandIntelligenceService.php`: `summary(?User $provider = null, int $days = 90): array` dengan:
  - `per_kategori`: tiap kategori (dan "Jenis bebas" untuk null) → jumlah kebutuhan terbuka, total jumlah terbuka per satuan, jumlah kebutuhan dibuat dalam `$days` hari terakhir; urut menurun berdasarkan kebutuhan terbuka.
  - `belum_terpenuhi`: kebutuhan berstatus open yang tidak punya permintaan pengadaan berstatus `accepted` — jumlah dan sisa jumlah per satuan (pakai logika sisa yang sama dengan `ProcurementService::remainingQuantity` bila ada permintaan aktif; jika tidak ada, sisa = required_quantity).
  - `paling_dicari`: 5 kategori teratas berdasarkan jumlah kebutuhan yang dibuat dalam `$days` hari.
  - `permintaan_per_status`: jumlah permintaan pengadaan per `ProcurementStatus` dalam `$days` hari.
  - Jika `$provider` diberikan: tiap kategori ditandai `punya_stok` (penyedia punya penawaran aktif di kategori itu) agar penyedia melihat peluang.
  - Tanpa data pribadi pengrajin (jangan tampilkan nama/kontak pengrajin ke penyedia).
- `app/Http/Controllers/Provider/DemandController.php` → `GET /penyedia/kebutuhan-pasar` (`provider.demand`).
- `app/Http/Controllers/Admin/AnalyticsController.php` → `GET /admin/analitik` (`admin.analytics`): tampilkan demand (tanpa filter penyedia) + `ImpactService::platformSummary()` dari Task 3.
- Views `resources/views/analytics/{provider,admin,_permintaan}.blade.php`. Bar horizontal sederhana CSS (lebar relatif terhadap nilai terbesar, angka tertulis) seperti pola dashboard admin; tidak perlu library grafik.
- Menu nav: penyedia "Kebutuhan pasar", admin "Analitik".
- Tests `tests/Unit/Services/DemandIntelligenceServiceTest.php`, `tests/Feature/Analytics/DemandDashboardTest.php`.

- [ ] Tes: hitungan per kategori dan per satuan benar dengan data campuran; kebutuhan closed/fulfilled tidak dihitung terbuka; kebutuhan dengan permintaan accepted tidak masuk belum_terpenuhi; jendela `$days` dihormati (pakai `travelTo`); penyedia melihat penanda `punya_stok`; nama pengrajin tidak muncul di halaman penyedia; akses pengrajin ditolak; admin bisa membuka analitik.
- [ ] Teks halaman: "Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar."
- [ ] Commit `feat: demand intelligence dashboard`.

### Task 5: Notifikasi

**Spec:** README Pengembangan Lanjutan (P2): "respons penyedia, perubahan status, dan permintaan baru".

**Files:**
- Migrasi tabel notifikasi Laravel (`php artisan make:notifications-table`, beri nama file bertanggal 2026_12_16_000004).
- `app/Notifications/PermintaanBaru.php` (ke tiap penyedia yang mendapat item di permintaan baru atau item yang ditambahkan lewat `append`), `app/Notifications/ResponsPenyedia.php` (ke pengrajin saat item diterima/ditolak), `app/Notifications/PermintaanDibatalkan.php` (ke penyedia yang itemnya masih pending saat pengrajin membatalkan). Channel `database` saja; `toArray` berisi `judul`, `pesan` (Bahasa Indonesia), `url`.
- Pengiriman dilakukan setelah transaksi berhasil (di controller setelah service sukses, atau `DB::afterCommit`), tidak boleh membuat transaksi gagal.
- `app/Http/Controllers/NotificationController.php`: `GET /notifikasi` (`notifications.index`, paginasi 20), `GET /notifikasi/{id}` (`notifications.show`: tandai dibaca lalu redirect ke `url`, hanya milik pengguna), `POST /notifikasi/baca-semua` (`notifications.readAll`). Grup `auth`.
- Header `layouts/app.blade.php`: tautan lonceng (SVG inline) di desktop dan menu ponsel dengan jumlah belum dibaca; `aria-label="Notifikasi, N belum dibaca"`; badge disembunyikan bila 0. Target 48px.
- View `resources/views/notifications/index.blade.php` dengan empty state.
- Tests `tests/Feature/Notifications/NotificationTest.php` (pakai data nyata, bukan `Notification::fake()` saja, minimal satu tes end-to-end yang memeriksa baris di tabel notifications).

- [ ] Tes: buat permintaan dari paket 3 penyedia → 3 penyedia mendapat 1 notifikasi masing-masing; terima/tolak → pengrajin mendapat notifikasi berisi status; batal → penyedia pending mendapat notifikasi; pengguna tidak bisa membuka notifikasi orang lain (404); baca-semua mengosongkan hitungan; header menampilkan jumlah.
- [ ] Commit `feat: notifikasi dalam aplikasi`.

### Task 6: Data contoh untuk fitur baru

**Files:** `database/seeders/DemoDataSeeder.php`, `tests/Feature/SeederTest.php`.

- [ ] Tambah ke data demo (label "Data contoh"): 1 rencana produksi pengrajin (mis. "Data contoh – Tas jeans" 25 tas × 0,4 kg, cadangan 10%) dengan satu kebutuhan dibuat darinya; bila seeder sudah membuat permintaan yang diterima, tambahkan satu catatan dampak (diterima sebagian dimanfaatkan); notifikasi yang wajar muncul dari alur (atau dibuat langsung) supaya halaman tidak kosong saat demo.
- [ ] Seeder tetap idempoten seperti sebelumnya (cek cara seeder sekarang menangani run berulang). `SeederTest` diperbarui.
- [ ] Commit `feat: data contoh untuk planner, dampak, dan notifikasi`.

### Task 7: Uji menyeluruh di browser dan aksesibilitas

**Files:** `tests/Browser/` tidak ada; buat skrip di luar repo atau di `tests/e2e/` (Playwright, Node) **tanpa** menambah dependensi ke `package.json`: gunakan Playwright yang sudah terpasang global di container (`require('playwright')`) dan axe-core dari `npx`/unduhan ke folder sementara. Simpan hanya laporan ringkas di `docs/testing/2026-12-16-uji-penuh.md` (Markdown) di repo.

- [ ] Jalankan server (`php artisan serve` dengan database SQLite terpisah yang di-`migrate:fresh --seed` termasuk DemoDataSeeder).
- [ ] Untuk tiap peran (tamu, pengrajin, penyedia, admin), buka setiap halaman GET (daftar dari `php artisan route:list --json`, isi parameter dengan id data contoh) di lebar 1280 dan 360: catat status HTTP, error console JS, request gagal, overflow horizontal (`scrollWidth > innerWidth`), dan pelanggaran axe-core tingkat `serious`/`critical`.
- [ ] Jalankan alur utama end-to-end lewat browser: daftar → masuk; penyedia buat penawaran; pengrajin buat rencana → kebutuhan → matching → kirim permintaan; penyedia terima satu & tolak satu; pengrajin cocokkan ulang; pengrajin konfirmasi dampak; notifikasi muncul; admin menindaklanjuti laporan dan menonaktifkan akun.
- [ ] Perbaiki setiap bug/pelanggaran yang ditemukan (kode aplikasi), tambah tes PHPUnit regresi bila bug di sisi server. Pelanggaran kontras yang berasal dari desain landing yang disetujui Jo: catat saja di laporan, jangan mengubah desain landing.
- [ ] Laporan `docs/testing/2026-12-16-uji-penuh.md`: daftar halaman × peran × lebar dengan hasil, bug yang ditemukan dan perbaikannya, temuan yang tidak diperbaiki beserta alasannya.
- [ ] Commit `test: uji menyeluruh browser dan perbaikan aksesibilitas`.

### Task 8: README dan graphify

**Files:** `README.md`, `graphify-out/*`.

- [ ] Roadmap: centang item perangkat lunak yang sekarang benar-benar selesai dan teruji (Production Planner dasar, halaman pengadaan, halaman administrator, antarmuka final, Demand Intelligence Dashboard, Circular Impact Tracker, Notifikasi dan aksesibilitas, penetapan aturan kompatibilitas dan metrik bila README memang sudah menetapkannya). **Jangan** mencentang kegiatan dengan pengguna nyata yang belum terjadi (wawancara lanjutan, validasi konsep dengan pengguna, usability testing versi terbaru, uji coba terbatas, evaluasi dan perbaikan dari umpan balik). Tambahkan keterangan singkat bahwa item itu menunggu kegiatan lapangan.
- [ ] Perbarui: jumlah tes dan assertion di "Pengujian Otomatis" (angka dari run nyata), "Penyesuaian pada implementasi MVP" (production_plans dan impact_records sekarang dibuat; kolom tambahan), daftar fitur/route di "Cara Penggunaan", struktur folder bila berubah. Pertahankan catatan FOSTIFEST (tanpa nama lama, sesuai keputusan Jo).
- [ ] Graphify: perbarui knowledge graph repo di `graphify-out/` dengan tool graphify yang sama yang membuatnya (lihat `graphify-out/manifest.json`/`GRAPH_REPORT.md` untuk versi dan cara pakai), mode update/incremental.
- [ ] Commit `docs: perbarui README dan graphify`.
