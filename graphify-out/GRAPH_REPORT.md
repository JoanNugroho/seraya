# Graph Report - seraya  (2026-12-16)

## Corpus Check
- 393 files · ~138,872 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 54 file(s) not represented in the graph (top: (none) 35, .woff2 15, .example 1)

## Summary
- 2155 nodes · 4513 edges · 233 communities (66 shown, 167 thin omitted)
- Extraction: 93% EXTRACTED · 7% INFERRED · 0% AMBIGUOUS · INFERRED: 326 edges (avg confidence: 0.87)
- Token cost: 303,174 input · 0 output

## Graph Freshness
- Built from commit: `2ef35d8b`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Status Laporan dan Pengadaan
- Dependensi Composer
- Dependensi JS dan Gulungan Kain 3D
- Illuminate\Foundation\Testing\RefreshDatabase
- Test Pengadaan
- Illuminate\Database\Eloquent\Relations\BelongsTo
- Prototype UI dan Konsep Inti
- Policy Kepemilikan dan User
- MaterialOffer
- Alokasi Paket (Generator)
- Controller Dashboard dan Profil
- Matching Run dan Test Matching
- Konsep Produk, SDG, dan Kompetisi
- BundleGenerator dan Strategi Greedy
- ProcurementItemController.php
- Spesifikasi Collective Matching
- BundleCandidate (Paket Calon)
- MaterialNeed
- Illuminate\View\View
- Unit
- UserStatus
- Illuminate\Database\Eloquent\Relations\HasMany
- Config dan Factory User
- UserRole
- Illuminate\Http\RedirectResponse
- Report
- Illuminate\Database\Eloquent\Factories\Factory
- CandidateFilter (Filter Wajib)
- CompatibilityScorer dan NeedCriteria
- Rencana Tahap 5 Pengadaan
- ProcurementRequest
- Ranking dan Penjelasan Paket
- Test Laporan
- CatalogTest
- Rencana Tahap 3 Kebutuhan
- Test CRUD Kebutuhan
- Admin Tindak Lanjut Laporan
- Rencana Tahap 1 Fondasi
- ProcurementRequest.php
- PengrajinUiTest
- ProductionPlanService
- 0001_01_01_000000_create_users_table
- DemoDataSeeder.php
- OfferImageUploadTest
- ProviderOfferCrudTest
- Illuminate\Foundation\Http\FormRequest
- DemoDataSeeder
- 2026-12-13-tahap-2-material
- 2026-12-13-tahap-6-admin
- TestCase.php
- UserStatus
- ImpactService
- seraya-logo
- README
- index.blade
- ProductionPlan
- RegistrationTest
- AuthUiTest
- ProductionPlanTest
- ImpactTrackerTest
- kain-gulung.js
- ProductionPlanService.php
- AppServiceProvider
- MarketplaceController.php
- app.js
- UserManagementTest
- LandingLinksTest
- 0001_01_01_000001_create_cache_table
- 2026_12_13_000001_add_role_status_profil
- 2026_12_13_000003_create_material_offers
- 2026_12_13_000005_create_material_needs_
- 2026_12_13_000012_add_admin_note_to_repo
- seraya-logo
- ProcurementRequestItem
- DemandIntelligenceService
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Migrations\Migration
- 2026_12_13_000006_create_matching_runs_t
- 2026_12_13_000007_create_match_bundles_t
- 2026_12_13_000008_create_match_bundle_it
- Controller.php
- 2026_12_13_000010_create_procurement_req
- 2026_12_13_000011_create_reports_table
- create.blade
- edit.blade
- create.blade
- edit.blade
- create.blade
- edit.blade
- README
- index.blade
- admin/dashboard.blade.php
- index.blade
- show.blade
- index.blade
- show.blade
- buyer/dashboard.blade.php
- index.blade
- show.blade
- index.blade
- show.blade
- index.blade
- show.blade
- show.blade
- edit.blade
- provider/dashboard.blade.php
- index.blade
- index.blade
- robots
- needs/_form.blade.php
- Review Focus
- MatchingRun
- aplikasi.js
- StoreProcurementRequest
- Global Constraints
- .offer
- ImpactServiceTest
- BundleAllocation
- pasangBenang
- pasang
- SeederTest
- page-header.blade.php
- AdminUiTest
- DemandIntelligenceServiceTest
- LoginRequest
- TampilanLansiaTest
- PengrajinUiTest
- ImpactRecordRequest
- MaterialOfferRequest
- dashboard/provider.blade.php
- DashboardDataTest.php
- MaterialNeedRequest
- 2026_12_16_000002_add_production_plan_id_to_material_needs_table.php
- Review Focus
- UpdateUserStatusRequest
- dashboard/admin.blade.php
- dashboard/buyer.blade.php
- 2026_12_16_000001_create_production_plans_table.php
- 2026_12_16_000003_create_impact_records_table.php
- Task 1: Perbaiki 3 tes yang gagal di main
- benang-v26.js
- stiker-mencar.js
- analytics/admin.blade.php
- ReviewReportRequest
- dashboard/index.blade.php
- analytics/provider.blade.php
- impact/buyer.blade.php
- impact/provider.blade.php
- production/create.blade.php
- production/edit.blade.php
- production._baris
- foto.blade.php
- material.blade.php
- notifications/index.blade.php
- production/index.blade.php
- production/show.blade.php

## God Nodes (most connected - your core abstractions)
1. `User` - 153 edges
2. `MaterialOffer` - 75 edges
3. `MaterialNeed` - 67 edges
4. `TestCase` - 66 edges
5. `NeedCriteria` - 47 edges
6. `ProcurementRequestItem` - 44 edges
7. `Unit` - 40 edges
8. `ProcurementRequest` - 33 edges
9. `MaterialCondition` - 33 edges
10. `ProductionPlan` - 32 edges

## Surprising Connections (you probably didn't know these)
- `Task 6: Data contoh untuk fitur baru` --references--> `SeederTest`  [INFERRED]
  docs/superpowers/plans/2026-12-16-uji-penuh-dan-roadmap.md → tests/Feature/SeederTest.php
- `UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi` --references--> `DashboardController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-5-kebutuhan.md → app/Http/Controllers/Buyer/DashboardController.php
- `UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi` --references--> `MaterialNeedController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-5-kebutuhan.md → app/Http/Controllers/Buyer/MaterialNeedController.php
- `Bug dan perbaikan` --references--> `NotificationController`  [INFERRED]
  docs/testing/2026-12-16-uji-penuh.md → app/Http/Controllers/NotificationController.php
- `Task 3: Circular Impact Tracker` --references--> `ImpactException`  [INFERRED]
  docs/superpowers/plans/2026-12-16-uji-penuh-dan-roadmap.md → app/Services/Impact/ImpactException.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Collective Fabric Matching pipeline components** — docs_superpowers_plans_2026_12_13_tahap_4_matching_collectivematchingservice, docs_superpowers_plans_2026_12_13_tahap_4_matching_candidatefilter, docs_superpowers_plans_2026_12_13_tahap_4_matching_compatibilityscorer, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundlegenerator, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundleranker, docs_superpowers_plans_2026_12_13_tahap_4_matching_matchingresultformatter, config_matching [EXTRACTED 1.00]
- **Needs-to-Request Procurement Flow** — docs_ui_ux_prototype_index_material_needs, docs_ui_ux_prototype_index_collective_fabric_matching, docs_ui_ux_prototype_index_package_recommendation, docs_ui_ux_prototype_index_procurement_request, docs_ui_ux_prototype_index_stock_recheck [EXTRACTED 1.00]
- **SERAYA Value Pillars** — docs_ui_ux_prototype_index_value_economic_empowerment, docs_ui_ux_prototype_index_value_smart_procurement, docs_ui_ux_prototype_index_value_circular_economy [EXTRACTED 1.00]
- **Trust and Explainability Mechanisms** — docs_ui_ux_prototype_index_explainable_recommendation, docs_ui_ux_prototype_index_mandatory_requirements_rule, docs_ui_ux_prototype_index_partial_fulfillment_warning, readme_circular_impact_tracker [INFERRED 0.75]
- **Role, status and ownership access control** — docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserhasrole, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserisactive, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialofferpolicy, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialneedpolicy, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementrequestpolicy [INFERRED 0.85]
- **Stock integrity safeguards across design and procurement** — readme_nfr_stock_integrity, readme_data_integrity_notes, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_stock_lock_guard, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementservice, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_scope_available [INFERRED 0.85]

## Communities (233 total, 167 thin omitted)

### Community 0 - "Status Laporan dan Pengadaan"
Cohesion: 0.14
Nodes (9): MatchBundle, ProcurementException, {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+1 more)

### Community 1 - "Dependensi Composer"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 2 - "Dependensi JS dan Gulungan Kain 3D"
Cohesion: 0.10
Nodes (25): dependencies, lenis@^1.3.30, three@^0.187.0, devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0 (+17 more)

### Community 3 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.05
Nodes (9): MaterialCategory, MaterialOfferImage, AdminDashboardTest, CategoryManagementTest, LoginTest, ProfileTest, RoleAccessTest, DatabaseSchemaTest (+1 more)

### Community 4 - "Test Pengadaan"
Cohesion: 0.06
Nodes (14): Global Constraints, Review Focus, Task 1: Komponen field dengan awalan/akhiran, Task 2: Dashboard penyedia dan daftar penawaran, Task 3: Form tambah/ubah bertahap + foto, Task 4: Verifikasi dan zip, UI Tahap 3 — Penyedia: Dashboard, Penawaran, dan Foto: Rencana Implementasi, BuildsProcurement (+6 more)

### Community 6 - "Prototype UI dan Konsep Inti"
Cohesion: 0.08
Nodes (33): Dashboard Pengrajin (Craftsman Dashboard Mockup), CTA Section (Mulai dari satu kebutuhan), Design Tokens (60/30/10 color palette), Example Case: 10 kg from Suppliers A, B, C, Features Section (Fitur), Footer, Hero Section, Cara Kerja (4-step How It Works) (+25 more)

### Community 7 - "Policy Kepemilikan dan User"
Cohesion: 0.11
Nodes (4): User, MaterialNeedPolicy, ProcurementRequestItemPolicy, ProductionPlanPolicy

### Community 8 - "MaterialOffer"
Cohesion: 0.10
Nodes (7): FilterResult, OfferStatus, Active, Inactive, MaterialOffer, MaterialOfferPolicy, OwnershipPolicyTest

### Community 9 - "Alokasi Paket (Generator)"
Cohesion: 0.14
Nodes (12): ScoredOffer, {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#5}(), {closure#6}(), {closure#7}() (+4 more)

### Community 10 - "Controller Dashboard dan Profil"
Cohesion: 0.18
Nodes (5): EnsureUserHasRole, EnsureUserIsActive, {closure#1}(), {closure#3}(), {closure#4}()

### Community 12 - "Konsep Produk, SDG, dan Kompetisi"
Cohesion: 0.08
Nodes (23): Circular Economy, Demand Intelligence / Demand Intelligence Dashboard, Economic Empowerment, FOSTIFEST 2026, Target Dampak dan Indikator, Wawancara awal 27 Oktober 2026, JARtim, Universitas Muhammadiyah Surakarta, Production Material Planner (+15 more)

### Community 14 - "ProcurementItemController.php"
Cohesion: 0.10
Nodes (6): ProcurementController, ProcurementItemController, ProcurementNotifier, Global Constraints, Rencana desain, UI Tahap 7 — Permintaan Pengadaan: Rencana Implementasi

### Community 15 - "Spesifikasi Collective Matching"
Cohesion: 0.14
Nodes (17): MaterialOffer::scopeAvailable (aktif + stok > 0 + penyedia aktif), BundleRanker (K, P, B, L, J; 40/35/10/10/5), Buyer\MatchingController, CandidateFilter (filter wajib), CollectiveMatchingService::run(MaterialNeed): MatchingRun, DTO Matching (ScoredOffer, FilterResult, BundleAllocation, BundleCandidate, RankedBundle), MatchingResultFormatter (ringkasan, alasan, peringatan), Tahap 4 — Collective Fabric Matching (plan) (+9 more)

### Community 16 - "BundleCandidate (Paket Calon)"
Cohesion: 0.16
Nodes (10): BundleCandidate, RankedBundle, {closure#1}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 17 - "MaterialNeed"
Cohesion: 0.18
Nodes (4): MaterialNeedController, MaterialNeed, MaterialNeedService, Task 2: Production Material Planner

### Community 18 - "Illuminate\View\View"
Cohesion: 0.14
Nodes (6): UserController, DashboardController, LandingController, MarketplaceController, DashboardController, MaterialOfferController

### Community 19 - "Unit"
Cohesion: 0.06
Nodes (17): CatalogFilters, MaterialCondition, Baik, CacatRingan, SangatBaik, Thickness, Sedang, Tebal (+9 more)

### Community 20 - "UserStatus"
Cohesion: 0.08
Nodes (22): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}() (+14 more)

### Community 21 - "Illuminate\Database\Eloquent\Relations\HasMany"
Cohesion: 0.06
Nodes (14): CategoryController, CategoryRequest, DashboardData, PlatformSummaryService, MaterialCategoryService, Global Constraints, Rencana desain, Review Focus (+6 more)

### Community 23 - "UserRole"
Cohesion: 0.16
Nodes (7): MakeAdminCommand, UserRole, Admin, Buyer, Provider, {closure#1}(), {closure#1}()

### Community 24 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.10
Nodes (6): LoginController, RegisterController, Controller, DashboardController, NotificationController, ProfileController

### Community 25 - "Report"
Cohesion: 0.07
Nodes (12): ReportStatus, Dismissed, Open, Resolved, StoreReportRequest, Report, {closure#1}(), {closure#2}() (+4 more)

### Community 26 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.09
Nodes (9): MatchBundleItemFactory, MaterialCategoryFactory, MaterialNeedFactory, MaterialOfferFactory, MaterialOfferImageFactory, ProcurementRequestFactory, ProcurementRequestItemFactory, ProductionPlanFactory (+1 more)

### Community 28 - "CompatibilityScorer dan NeedCriteria"
Cohesion: 0.24
Nodes (3): NeedCriteria, CompatibilityScorer, CompatibilityScorerTest

### Community 29 - "Rencana Tahap 5 Pengadaan"
Cohesion: 0.20
Nodes (12): Buyer\ProcurementController (/pengrajin/permintaan), Tahap 5 — Pengadaan (plan), ProcurementException, ProcurementRequestPolicy + ProcurementRequestItemPolicy, ProcurementService (createFromBundle, respond, cancel, rematch, appendBundle), Provider\ProcurementItemController (/penyedia/permintaan), Pencocokan ulang (rematch + appendBundle), Aturan status permintaan (accepted/rejected/partially_accepted/pending) (+4 more)

### Community 30 - "ProcurementRequest"
Cohesion: 0.07
Nodes (20): {closure#1}(), HasValues, NeedStatus, Closed, Fulfilled, Open, ProcurementStatus, Accepted (+12 more)

### Community 31 - "Ranking dan Penjelasan Paket"
Cohesion: 0.20
Nodes (4): BundleRanker, CollectiveMatchingService, MatchingResultFormatter, MatchingResultFormatterTest

### Community 33 - "CatalogTest"
Cohesion: 0.07
Nodes (12): Global Constraints, Review Focus, Task 1: Layout, header, navigasi per peran, Task 2: Komponen form, Task 3: Komponen tampilan (page-header, alert, card, badge, empty-state, stat, tabel responsif, dialog konfirmasi), Task 4: Paginasi Bahasa Indonesia, Task 5: Verifikasi dan paket zip, UI Tahap 1 — Layout Aplikasi dan Komponen Dasar: Rencana Implementasi (+4 more)

### Community 34 - "Rencana Tahap 3 Kebutuhan"
Cohesion: 0.18
Nodes (11): MaterialNeedPolicy, Thickness enum with level(), Buyer\MaterialNeedController (/pengrajin/kebutuhan), MaterialNeedRequest validation, MaterialNeedService (create/update/delete), NeedCriteria value object, Tahap 3 — Kebutuhan Material (plan), Format JSON required_attributes / preferred_attributes (+3 more)

### Community 37 - "Rencana Tahap 1 Fondasi"
Cohesion: 0.19
Nodes (12): CategorySeeder + DemoDataSeeder (data contoh), EnsureUserHasRole middleware (role:), EnsureUserIsActive middleware (active), MaterialCondition enum with level(), MaterialOfferPolicy, Tahap 1 — Fondasi Backend SERAYA (plan), Status enums (OfferStatus, NeedStatus, ProcurementStatus, ProviderItemStatus, ReportStatus), User model (offers, needs, isRole, dashboardRoute) (+4 more)

### Community 38 - "ProcurementRequest.php"
Cohesion: 0.06
Nodes (8): PermintaanBaru, PermintaanDibatalkan, ResponsPenyedia, {closure#2}(), {closure#3}(), {closure#5}(), NotificationTest, PengadaanUiTest

### Community 39 - "PengrajinUiTest"
Cohesion: 0.20
Nodes (8): Global Constraints, Review Focus, Task 1: Komponen `x-form.sakelar`, Task 2: Dashboard pengrajin + daftar kebutuhan, Task 3: Form kebutuhan, Task 4: Detail kebutuhan, Task 5: Verifikasi dan zip, UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi

### Community 40 - "ProductionPlanService"
Cohesion: 0.08
Nodes (11): {closure#3}(), {closure#1}(), {closure#2}(), ProductionPlanService, Alur end-to-end (lewat browser, 1280 px), Bug dan perbaikan, Cakupan, Temuan yang tidak diperbaiki (+3 more)

### Community 41 - "0001_01_01_000000_create_users_table"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 46 - "DemoDataSeeder"
Cohesion: 0.23
Nodes (3): CategorySeeder, DatabaseSeeder, DemoDataSeeder

### Community 47 - "2026-12-13-tahap-2-material"
Cohesion: 0.31
Nodes (8): CatalogFilters DTO, MarketplaceController (/katalog), MaterialCatalogService::search, MaterialOfferRequest validation, MaterialOfferService (create/update/delete), Tahap 2 — Material (plan), Provider\MaterialOfferController, Material Catalog Service

### Community 48 - "2026-12-13-tahap-6-admin"
Cohesion: 0.31
Nodes (10): Controller Admin (kategori, pengguna, laporan), MaterialCategoryService (hapus aman), OfferReportService (lapor, selesaikan, abaikan), Tahap 6 — Admin (plan), PlatformSummaryService (ringkasan dashboard admin), Aturan laporan (alasan tetap, satu laporan terbuka per pengguna per penawaran), seraya:admin {email} {--name=} command, UserManagementService (ubah status) (+2 more)

### Community 49 - "TestCase.php"
Cohesion: 0.09
Nodes (5): DemandDashboardTest, LandingPageTest, BukuPolaTest, DashboardPeranTest, PanelKartuTest

### Community 50 - "UserStatus"
Cohesion: 0.11
Nodes (5): UserStatus, Active, Inactive, UserManagementService, MakeAdminCommandTest

### Community 51 - "ImpactService"
Cohesion: 0.17
Nodes (5): ImpactController, ImpactController, ImpactException, ImpactService, ReportException

### Community 52 - "seraya-logo"
Cohesion: 0.36
Nodes (9): Red Batik-Patterned Ribbon 'R' Letterform, Logo Palette: Dusty Teal-Blue, Coral Red, Cream Background, Seraya Logo, Name Concept: Se(rat) + (Da)ya = Seraya, Red Four-Point Star Sparkle Accent, Tagline: Serat dan Daya, Indonesian Textile / Batik Heritage Concept, Light Blue Wave Swoosh Underline (+1 more)

### Community 53 - "README"
Cohesion: 0.36
Nodes (9): Migrations seluruh tabel MVP, Rancangan Basis Data (ERD), impact_records table, matching_runs / match_bundles / match_bundle_items tables, material_needs table, material_offers table, Penyesuaian pada implementasi MVP (skema), procurement_requests / procurement_request_items tables (+1 more)

### Community 54 - "index.blade"
Cohesion: 0.22
Nodes (8): landing.sections.cara-kerja, landing.sections.contoh-kasus, landing.sections.cta, landing.sections.dashboard, landing.sections.fitur, landing.sections.hero, landing.sections.penyedia-dampak, layouts.public

### Community 55 - "ProductionPlan"
Cohesion: 0.16
Nodes (3): ProductionPlanController, ProductionPlanRequest, ProductionPlan

### Community 57 - "AuthUiTest"
Cohesion: 0.09
Nodes (10): RegisterRequest, Global Constraints, Review Focus, Task 1: Komponen `x-auth.kerangka` dan `x-form.password`, Task 2: Halaman masuk, daftar, profil, Task 3: Verifikasi dan zip, UI Tahap 2 — Masuk, Daftar, dan Profil: Rencana Implementasi, AuthUiTest (+2 more)

### Community 61 - "kain-gulung.js"
Cohesion: 0.21
Nodes (15): buatCanvas(), buatRenderer(), clamp(), gambarUbinKain(), halus(), mulaiGulunganKain(), bangun(), gambar() (+7 more)

### Community 62 - "ProductionPlanService.php"
Cohesion: 0.17
Nodes (4): ProductionPlanStatus, Active, Done, Draft

### Community 65 - "MarketplaceController.php"
Cohesion: 0.13
Nodes (7): Global Constraints, Review Focus, Task 1: Halaman katalog, Task 2: Detail penawaran + lapor, Task 3: Verifikasi dan zip, UI Tahap 4 — Katalog Material: Rencana Implementasi, KatalogUiTest

### Community 66 - "app.js"
Cohesion: 0.19
Nodes (10): header, wadahKain, jalurKotak(), mulaiGuntingKain(), ketik(), mulaiKetikJudul(), pecahHuruf(), mulaiMesinJahit() (+2 more)

### Community 76 - "seraya-logo"
Cohesion: 0.60
Nodes (5): Batik Ribbon R Motif, SERAYA Color Palette (Muted Teal + Coral Red), SERAYA Logo, SeRaya Wordmark, Tagline: Serat dan Daya

### Community 78 - "DemandIntelligenceService"
Cohesion: 0.24
Nodes (3): AnalyticsController, DemandController, DemandIntelligenceService

### Community 84 - "Controller.php"
Cohesion: 0.21
Nodes (3): DashboardController, MatchingController, ReportController

### Community 140 - "Review Focus"
Cohesion: 0.25
Nodes (7): Global Constraints, Review Focus, Task 1: Komponen `x-matching.bar-pemenuhan`, Task 2: Ringkasan atas + banner pencocokan ulang, Task 3: Kartu paket, perbandingan, rincian, Task 4: Build, screenshot, zip, UI Tahap 6 — Hasil Collective Fabric Matching: Rencana Implementasi

### Community 141 - "MatchingRun"
Cohesion: 0.21
Nodes (4): MatchingRun, {closure#4}(), MatchBundleFactory, MatchingRunFactory

### Community 142 - "aplikasi.js"
Cohesion: 0.14
Nodes (19): dialog, gerakKartu(), jenisAktif, kembalikan(), kurangiGerak, panelFilter, panelMenu, pindah() (+11 more)

### Community 144 - "Global Constraints"
Cohesion: 0.18
Nodes (8): Global Constraints, Task 3: Circular Impact Tracker, Task 4: Demand Intelligence Dashboard, Task 5: Notifikasi, Task 6: Data contoh untuk fitur baru, Task 7: Uji menyeluruh di browser dan aksesibilitas, Task 8: README dan graphify, Uji Penuh dan Pelengkapan Roadmap: Rencana Implementasi

### Community 147 - "BundleAllocation"
Cohesion: 0.29
Nodes (6): BundleAllocation, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}()

### Community 148 - "pasangBenang"
Cohesion: 0.36
Nodes (9): clamp(), kurva(), mulaiBenangLangkah(), pasangBenang(), bangun(), gambar(), hitungTarget(), perbarui() (+1 more)

### Community 149 - "pasang"
Cohesion: 0.40
Nodes (9): clamp(), mulaiJahitPaket(), pasang(), bangun(), bangunUlang(), gambar(), hitungTarget(), perbarui() (+1 more)

### Community 175 - "dashboard/provider.blade.php"
Cohesion: 0.33
Nodes (5): dashboard.gaya-penyedia, dashboard.gerak-penyedia, dashboard.gulungan, dashboard.judul, dashboard.material

### Community 179 - "Review Focus"
Cohesion: 0.40
Nodes (5): Review Focus, Task 1: Komponen `x-pengadaan.bar-progres` + CSS, Task 2: Daftar dan detail permintaan pengrajin, Task 3: Permintaan masuk penyedia, Task 4: Build, screenshot, zip

### Community 181 - "dashboard/admin.blade.php"
Cohesion: 0.50
Nodes (3): dashboard.metrics, dashboard.judul, dashboard.material

### Community 182 - "dashboard/buyer.blade.php"
Cohesion: 0.50
Nodes (3): dashboard.week, dashboard.judul, dashboard.material

### Community 186 - "benang-v26.js"
Cohesion: 0.83
Nodes (3): align(), schedule(), show()

### Community 187 - "stiker-mencar.js"
Cohesion: 0.67
Nodes (3): clamp(), mulaiStikerMencar(), perbarui()

### Community 188 - "analytics/admin.blade.php"
Cohesion: 0.50
Nodes (3): analytics._permintaan, impact._ringkasan, layouts.app

## Ambiguous Edges - Review These
- `Name Concept: Se(rat) + (Da)ya = Seraya` → `Red Four-Point Star Sparkle Accent`  [AMBIGUOUS]
  docs/assets/seraya-logo.webp · relation: conceptually_related_to

## Knowledge Gaps
- **136 isolated node(s):** `Draft`, `Active`, `Done`, `layouts.app`, `admin.categories._form` (+131 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 781 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **167 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Policy Kepemilikan dan User` to `Status Laporan dan Pengadaan`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `MaterialOffer`, `Matching Run dan Test Matching`, `ProcurementItemController.php`, `MaterialNeed`, `Illuminate\View\View`, `Unit`, `UserStatus`, `Illuminate\Database\Eloquent\Relations\HasMany`, `SeederTest`, `UserRole`, `Illuminate\Http\RedirectResponse`, `Report`, `Illuminate\Database\Eloquent\Factories\Factory`, `ImpactServiceTest`, `ProcurementRequest`, `Test Laporan`, `CatalogTest`, `ProcurementRequest.php`, `ProductionPlanService`, `AdminUiTest`, `LoginRequest`, `DemoDataSeeder.php`, `PengrajinUiTest`, `DemoDataSeeder`, `DashboardDataTest.php`, `TestCase.php`, `UserStatus`, `ImpactService`, `LoginRequest.php`, `ImpactTrackerTest`, `ProductionPlanService.php`, `MaterialOffer.php`, `MarketplaceController.php`, `UserManagementTest`, `ProductionPlanTest.php`, `DemandIntelligenceService`, `.offer`?**
  _High betweenness centrality (0.134) - this node is a cross-community bridge._
- **What connects `Draft`, `Active`, `Done` to the rest of the system?**
  _136 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Status Laporan dan Pengadaan` be split into smaller, more focused modules?**
  _Cohesion score 0.13793103448275862 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `Illuminate\Foundation\Testing\RefreshDatabase` to `Test Pengadaan`, `MaterialOffer`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `BundleCandidate (Paket Calon)`, `.offer`, `Unit`, `BundleAllocation`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementRequest`, `Ranking dan Penjelasan Paket`, `Test Laporan`, `CatalogTest`, `Test CRUD Kebutuhan`, `OfferImageUploadTest`, `ProviderOfferCrudTest`, `TestCase.php`, `UserStatus`, `RegistrationTest`, `AuthUiTest`, `MarketplaceController.php`, `UserManagementTest`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Should `Dependensi Composer` be split into smaller, more focused modules?**
  _Cohesion score 0.041666666666666664 - nodes in this community are weakly interconnected._
- **Why does `MaterialOffer` connect `MaterialOffer` to `Status Laporan dan Pengadaan`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Alokasi Paket (Generator)`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `.offer`, `Illuminate\View\View`, `Unit`, `UserStatus`, `Illuminate\Database\Eloquent\Relations\HasMany`, `BundleAllocation`, `Report`, `Illuminate\Database\Eloquent\Factories\Factory`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementRequest`, `Test Laporan`, `CatalogTest`, `DemoDataSeeder`, `UserStatus`, `MaterialOffer.php`, `UserManagementTest`, `Controller.php`?**
  _High betweenness centrality (0.043) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Name Concept: Se(rat) + (Da)ya = Seraya` and `Red Four-Point Star Sparkle Accent`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._