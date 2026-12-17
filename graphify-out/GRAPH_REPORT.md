# Graph Report - seraya  (2026-12-17)

## Corpus Check
- 400 files · ~141,633 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 55 file(s) not represented in the graph (top: (none) 36, .woff2 15, .example 1)

## Summary
- 2182 nodes · 4562 edges · 246 communities (75 shown, 171 thin omitted)
- Extraction: 93% EXTRACTED · 7% INFERRED · 0% AMBIGUOUS · INFERRED: 323 edges (avg confidence: 0.87)
- Token cost: 303,174 input · 0 output

## Graph Freshness
- Built from commit: `184b387e`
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
- .view
- Illuminate\View\View
- Unit
- Illuminate\Database\Eloquent\Builder
- MaterialCategory
- Config dan Factory User
- UserRole
- Illuminate\Http\RedirectResponse
- Report
- Illuminate\Database\Eloquent\Factories\Factory
- CandidateFilter (Filter Wajib)
- CompatibilityScorer dan NeedCriteria
- Rencana Tahap 5 Pengadaan
- ProcurementStatus
- Ranking dan Penjelasan Paket
- Test Laporan
- CatalogTest
- Rencana Tahap 3 Kebutuhan
- ProcurementRequest.php
- Rencana Tahap 1 Fondasi
- ProcurementNotifier.php
- Illuminate\Database\Eloquent\Relations\HasMany
- ProductionPlanService
- 0001_01_01_000000_create_users_table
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
- ProductionPlanTest.php
- ImpactTrackerTest
- kain-gulung.js
- MaterialCondition
- DashboardData.php
- AppServiceProvider
- MarketplaceController.php
- app.js
- NotificationTest
- MaterialNeed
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
- CollectiveMatchingTest.php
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
- vercel.json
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
- PengrajinUiTest
- Thickness
- ImpactRecordRequest
- MaterialOfferRequest
- dashboard/provider.blade.php
- MarketplaceController.php
- MaterialNeedRequest.php
- 2026_12_16_000002_add_production_plan_id_to_material_needs_table.php
- Review Focus
- CatalogFilters
- dashboard/admin.blade.php
- dashboard/buyer.blade.php
- 2026_12_16_000001_create_production_plans_table.php
- 2026_12_16_000003_create_impact_records_table.php
- MaterialOfferService.php
- benang-v26.js
- Review Focus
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
- CategoryManagementTest
- UserController.php
- OwnershipPolicyTest
- KatalogUiTest
- ProductionPlanService.php
- MaterialNeedService.php
- Uji penuh di browser dan aksesibilitas (16 Desember 2026)
- Deploy SERAYA ke Vercel
- RespondItemRequest
- ketik-judul.js

## God Nodes (most connected - your core abstractions)
1. `User` - 149 edges
2. `MaterialOffer` - 75 edges
3. `MaterialNeed` - 66 edges
4. `TestCase` - 66 edges
5. `NeedCriteria` - 47 edges
6. `ProcurementRequestItem` - 44 edges
7. `Unit` - 40 edges
8. `MaterialCondition` - 33 edges
9. `ProcurementRequest` - 33 edges
10. `MaterialCategory` - 32 edges

## Surprising Connections (you probably didn't know these)
- `Task 6: Data contoh untuk fitur baru` --references--> `SeederTest`  [INFERRED]
  docs/superpowers/plans/2026-12-16-uji-penuh-dan-roadmap.md → tests/Feature/SeederTest.php
- `UI Tahap 7 — Permintaan Pengadaan: Rencana Implementasi` --references--> `ProcurementController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-7-pengadaan.md → app/Http/Controllers/Buyer/ProcurementController.php
- `UI Tahap 7 — Permintaan Pengadaan: Rencana Implementasi` --references--> `ProcurementItemController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-7-pengadaan.md → app/Http/Controllers/Provider/ProcurementItemController.php
- `UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi` --references--> `DashboardController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-5-kebutuhan.md → app/Http/Controllers/Buyer/DashboardController.php
- `UI Tahap 4 — Katalog Material: Rencana Implementasi` --references--> `MarketplaceController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-4-katalog.md → app/Http/Controllers/MarketplaceController.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Collective Fabric Matching pipeline components** — docs_superpowers_plans_2026_12_13_tahap_4_matching_collectivematchingservice, docs_superpowers_plans_2026_12_13_tahap_4_matching_candidatefilter, docs_superpowers_plans_2026_12_13_tahap_4_matching_compatibilityscorer, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundlegenerator, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundleranker, docs_superpowers_plans_2026_12_13_tahap_4_matching_matchingresultformatter, config_matching [EXTRACTED 1.00]
- **Needs-to-Request Procurement Flow** — docs_ui_ux_prototype_index_material_needs, docs_ui_ux_prototype_index_collective_fabric_matching, docs_ui_ux_prototype_index_package_recommendation, docs_ui_ux_prototype_index_procurement_request, docs_ui_ux_prototype_index_stock_recheck [EXTRACTED 1.00]
- **SERAYA Value Pillars** — docs_ui_ux_prototype_index_value_economic_empowerment, docs_ui_ux_prototype_index_value_smart_procurement, docs_ui_ux_prototype_index_value_circular_economy [EXTRACTED 1.00]
- **Trust and Explainability Mechanisms** — docs_ui_ux_prototype_index_explainable_recommendation, docs_ui_ux_prototype_index_mandatory_requirements_rule, docs_ui_ux_prototype_index_partial_fulfillment_warning, readme_circular_impact_tracker [INFERRED 0.75]
- **Role, status and ownership access control** — docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserhasrole, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserisactive, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialofferpolicy, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialneedpolicy, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementrequestpolicy [INFERRED 0.85]
- **Stock integrity safeguards across design and procurement** — readme_nfr_stock_integrity, readme_data_integrity_notes, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_stock_lock_guard, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementservice, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_scope_available [INFERRED 0.85]

## Communities (246 total, 171 thin omitted)

### Community 0 - "Status Laporan dan Pengadaan"
Cohesion: 0.17
Nodes (8): ProcurementException, {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), ProcurementService

### Community 1 - "Dependensi Composer"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 2 - "Dependensi JS dan Gulungan Kain 3D"
Cohesion: 0.10
Nodes (25): dependencies, lenis@^1.3.30, three@^0.187.0, devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0 (+17 more)

### Community 3 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.07
Nodes (6): AdminDashboardTest, UserManagementTest, LoginTest, ProfileTest, RoleAccessTest, TestCase

### Community 4 - "Test Pengadaan"
Cohesion: 0.06
Nodes (14): Global Constraints, Review Focus, Task 1: Komponen field dengan awalan/akhiran, Task 2: Dashboard penyedia dan daftar penawaran, Task 3: Form tambah/ubah bertahap + foto, Task 4: Verifikasi dan zip, UI Tahap 3 — Penyedia: Dashboard, Penawaran, dan Foto: Rencana Implementasi, BuildsProcurement (+6 more)

### Community 5 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.12
Nodes (4): MatchBundle, MatchBundleItem, MaterialOfferImage, MatchBundleFactory

### Community 6 - "Prototype UI dan Konsep Inti"
Cohesion: 0.08
Nodes (33): Dashboard Pengrajin (Craftsman Dashboard Mockup), CTA Section (Mulai dari satu kebutuhan), Design Tokens (60/30/10 color palette), Example Case: 10 kg from Suppliers A, B, C, Features Section (Fitur), Footer, Hero Section, Cara Kerja (4-step How It Works) (+25 more)

### Community 7 - "Policy Kepemilikan dan User"
Cohesion: 0.17
Nodes (4): ProcurementRequest, User, ProcurementRequestPolicy, ProductionPlanPolicy

### Community 8 - "MaterialOffer"
Cohesion: 0.21
Nodes (3): FilterResult, MaterialOffer, MaterialOfferPolicy

### Community 9 - "Alokasi Paket (Generator)"
Cohesion: 0.15
Nodes (11): ScoredOffer, {closure#1}(), {closure#10}(), {closure#11}(), {closure#3}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 10 - "Controller Dashboard dan Profil"
Cohesion: 0.20
Nodes (5): EnsureUserHasRole, EnsureUserIsActive, {closure#1}(), {closure#3}(), {closure#4}()

### Community 11 - "Matching Run dan Test Matching"
Cohesion: 0.17
Nodes (4): MatchingRun, {closure#4}(), MatchingRunFactory, CollectiveMatchingTest

### Community 12 - "Konsep Produk, SDG, dan Kompetisi"
Cohesion: 0.08
Nodes (23): Circular Economy, Demand Intelligence / Demand Intelligence Dashboard, Economic Empowerment, FOSTIFEST 2026, Target Dampak dan Indikator, Wawancara awal 27 Oktober 2026, JARtim, Universitas Muhammadiyah Surakarta, Production Material Planner (+15 more)

### Community 13 - "BundleGenerator dan Strategi Greedy"
Cohesion: 0.18
Nodes (4): BundleGenerator, BuildsOffers, BundleGeneratorTest, MatchingResultFormatterTest

### Community 14 - "ProcurementItemController.php"
Cohesion: 0.10
Nodes (3): ProcurementController, ProcurementItemController, ProcurementNotifier

### Community 15 - "Spesifikasi Collective Matching"
Cohesion: 0.14
Nodes (17): MaterialOffer::scopeAvailable (aktif + stok > 0 + penyedia aktif), BundleRanker (K, P, B, L, J; 40/35/10/10/5), Buyer\MatchingController, CandidateFilter (filter wajib), CollectiveMatchingService::run(MaterialNeed): MatchingRun, DTO Matching (ScoredOffer, FilterResult, BundleAllocation, BundleCandidate, RankedBundle), MatchingResultFormatter (ringkasan, alasan, peringatan), Tahap 4 — Collective Fabric Matching (plan) (+9 more)

### Community 16 - "BundleCandidate (Paket Calon)"
Cohesion: 0.16
Nodes (11): BundleCandidate, RankedBundle, {closure#1}(), {closure#3}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}() (+3 more)

### Community 17 - ".view"
Cohesion: 0.15
Nodes (4): MaterialNeedController, MaterialOfferController, Global Constraints, UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi

### Community 18 - "Illuminate\View\View"
Cohesion: 0.15
Nodes (7): DashboardController, ReportController, UserController, DashboardController, MatchingController, DashboardController, DashboardData

### Community 19 - "Unit"
Cohesion: 0.08
Nodes (13): {closure#1}(), HasValues, OfferStatus, Active, Inactive, Unit, Kg, Lembar (+5 more)

### Community 20 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.17
Nodes (12): {closure#1}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+4 more)

### Community 21 - "MaterialCategory"
Cohesion: 0.07
Nodes (8): CategoryController, CategoryRequest, MaterialCategory, MaterialCategoryService, MaterialCategoryFactory, CategorySeeder, DatabaseSeeder, MaterialNeedCrudTest

### Community 23 - "UserRole"
Cohesion: 0.14
Nodes (8): MakeAdminCommand, UserRole, Admin, Buyer, Provider, {closure#1}(), {closure#1}(), {closure#1}()

### Community 24 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.08
Nodes (7): LoginController, RegisterController, Controller, DashboardController, LandingController, NotificationController, ProfileController

### Community 25 - "Report"
Cohesion: 0.08
Nodes (13): ReportStatus, Dismissed, Open, Resolved, ReportController, StoreReportRequest, Report, ImpactException (+5 more)

### Community 26 - "Illuminate\Database\Eloquent\Factories\Factory"
Cohesion: 0.10
Nodes (8): MatchBundleItemFactory, MaterialNeedFactory, MaterialOfferFactory, MaterialOfferImageFactory, ProcurementRequestFactory, ProcurementRequestItemFactory, ProductionPlanFactory, ReportFactory

### Community 28 - "CompatibilityScorer dan NeedCriteria"
Cohesion: 0.24
Nodes (3): NeedCriteria, CompatibilityScorer, CompatibilityScorerTest

### Community 29 - "Rencana Tahap 5 Pengadaan"
Cohesion: 0.20
Nodes (12): Buyer\ProcurementController (/pengrajin/permintaan), Tahap 5 — Pengadaan (plan), ProcurementException, ProcurementRequestPolicy + ProcurementRequestItemPolicy, ProcurementService (createFromBundle, respond, cancel, rematch, appendBundle), Provider\ProcurementItemController (/penyedia/permintaan), Pencocokan ulang (rematch + appendBundle), Aturan status permintaan (accepted/rejected/partially_accepted/pending) (+4 more)

### Community 30 - "ProcurementStatus"
Cohesion: 0.12
Nodes (11): ProcurementStatus, Accepted, Cancelled, PartiallyAccepted, Pending, Rejected, ProviderItemStatus, Accepted (+3 more)

### Community 33 - "CatalogTest"
Cohesion: 0.07
Nodes (12): Global Constraints, Review Focus, Task 1: Layout, header, navigasi per peran, Task 2: Komponen form, Task 3: Komponen tampilan (page-header, alert, card, badge, empty-state, stat, tabel responsif, dialog konfirmasi), Task 4: Paginasi Bahasa Indonesia, Task 5: Verifikasi dan paket zip, UI Tahap 1 — Layout Aplikasi dan Komponen Dasar: Rencana Implementasi (+4 more)

### Community 34 - "Rencana Tahap 3 Kebutuhan"
Cohesion: 0.18
Nodes (11): MaterialNeedPolicy, Thickness enum with level(), Buyer\MaterialNeedController (/pengrajin/kebutuhan), MaterialNeedRequest validation, MaterialNeedService (create/update/delete), NeedCriteria value object, Tahap 3 — Kebutuhan Material (plan), Format JSON required_attributes / preferred_attributes (+3 more)

### Community 37 - "Rencana Tahap 1 Fondasi"
Cohesion: 0.19
Nodes (12): CategorySeeder + DemoDataSeeder (data contoh), EnsureUserHasRole middleware (role:), EnsureUserIsActive middleware (active), MaterialCondition enum with level(), MaterialOfferPolicy, Tahap 1 — Fondasi Backend SERAYA (plan), Status enums (OfferStatus, NeedStatus, ProcurementStatus, ProviderItemStatus, ReportStatus), User model (offers, needs, isRole, dashboardRoute) (+4 more)

### Community 38 - "ProcurementNotifier.php"
Cohesion: 0.12
Nodes (6): PermintaanBaru, PermintaanDibatalkan, ResponsPenyedia, {closure#2}(), {closure#3}(), {closure#5}()

### Community 41 - "0001_01_01_000000_create_users_table"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 47 - "2026-12-13-tahap-2-material"
Cohesion: 0.31
Nodes (8): CatalogFilters DTO, MarketplaceController (/katalog), MaterialCatalogService::search, MaterialOfferRequest validation, MaterialOfferService (create/update/delete), Tahap 2 — Material (plan), Provider\MaterialOfferController, Material Catalog Service

### Community 48 - "2026-12-13-tahap-6-admin"
Cohesion: 0.31
Nodes (10): Controller Admin (kategori, pengguna, laporan), MaterialCategoryService (hapus aman), OfferReportService (lapor, selesaikan, abaikan), Tahap 6 — Admin (plan), PlatformSummaryService (ringkasan dashboard admin), Aturan laporan (alasan tetap, satu laporan terbuka per pengguna per penawaran), seraya:admin {email} {--name=} command, UserManagementService (ubah status) (+2 more)

### Community 49 - "TestCase.php"
Cohesion: 0.08
Nodes (5): DemandDashboardTest, LandingPageTest, BukuPolaTest, DashboardDataTest, RuangKerjaTest

### Community 51 - "ImpactService"
Cohesion: 0.22
Nodes (3): ImpactController, ImpactController, ImpactService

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
Cohesion: 0.07
Nodes (11): RegisterRequest, Global Constraints, Review Focus, Task 1: Komponen `x-auth.kerangka` dan `x-form.password`, Task 2: Halaman masuk, daftar, profil, Task 3: Verifikasi dan zip, UI Tahap 2 — Masuk, Daftar, dan Profil: Rencana Implementasi, AuthUiTest (+3 more)

### Community 59 - "ProductionPlanTest.php"
Cohesion: 0.06
Nodes (5): ProductionPlanStatus, Active, Done, Draft, ProductionPlanTest

### Community 61 - "kain-gulung.js"
Cohesion: 0.21
Nodes (15): buatCanvas(), buatRenderer(), clamp(), gambarUbinKain(), halus(), mulaiGulunganKain(), bangun(), gambar() (+7 more)

### Community 62 - "MaterialCondition"
Cohesion: 0.18
Nodes (6): MaterialCondition, Baik, CacatRingan, SangatBaik, {closure#10}(), {closure#11}()

### Community 65 - "MarketplaceController.php"
Cohesion: 0.25
Nodes (6): Global Constraints, Review Focus, Task 1: Halaman katalog, Task 2: Detail penawaran + lapor, Task 3: Verifikasi dan zip, UI Tahap 4 — Katalog Material: Rencana Implementasi

### Community 66 - "app.js"
Cohesion: 0.25
Nodes (12): header, wadahKain, jalurKotak(), mulaiGuntingKain(), mulaiMesinJahit(), jalurSpiral(), mulaiMeteranNota(), kePx() (+4 more)

### Community 68 - "MaterialNeed"
Cohesion: 0.23
Nodes (3): MaterialNeed, MaterialNeedPolicy, Task 2: Production Material Planner

### Community 76 - "seraya-logo"
Cohesion: 0.60
Nodes (5): Batik Ribbon R Motif, SERAYA Color Palette (Muted Teal + Coral Red), SERAYA Logo, SeRaya Wordmark, Tagline: Serat dan Daya

### Community 77 - "ProcurementRequestItem"
Cohesion: 0.10
Nodes (4): ImpactRecord, ProcurementRequestItem, ProcurementRequestItemPolicy, ImpactRecordFactory

### Community 78 - "DemandIntelligenceService"
Cohesion: 0.27
Nodes (3): AnalyticsController, DemandController, DemandIntelligenceService

### Community 84 - "CollectiveMatchingTest.php"
Cohesion: 0.15
Nodes (4): NeedStatus, Closed, Fulfilled, Open

### Community 140 - "Review Focus"
Cohesion: 0.25
Nodes (7): Global Constraints, Review Focus, Task 1: Komponen `x-matching.bar-pemenuhan`, Task 2: Ringkasan atas + banner pencocokan ulang, Task 3: Kartu paket, perbandingan, rincian, Task 4: Build, screenshot, zip, UI Tahap 6 — Hasil Collective Fabric Matching: Rencana Implementasi

### Community 141 - "vercel.json"
Cohesion: 0.15
Nodes (12): maxDuration, memory, runtime, buildCommand, framework, functions, api/index.php, installCommand (+4 more)

### Community 142 - "aplikasi.js"
Cohesion: 0.14
Nodes (19): dialog, gerakKartu(), jenisAktif, kembalikan(), kurangiGerak, panelFilter, panelMenu, pindah() (+11 more)

### Community 144 - "Global Constraints"
Cohesion: 0.25
Nodes (7): Global Constraints, Task 4: Demand Intelligence Dashboard, Task 5: Notifikasi, Task 6: Data contoh untuk fitur baru, Task 7: Uji menyeluruh di browser dan aksesibilitas, Task 8: README dan graphify, Uji Penuh dan Pelengkapan Roadmap: Rencana Implementasi

### Community 147 - "BundleAllocation"
Cohesion: 0.18
Nodes (10): BundleAllocation, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}() (+2 more)

### Community 148 - "pasangBenang"
Cohesion: 0.36
Nodes (9): clamp(), kurva(), mulaiBenangLangkah(), pasangBenang(), bangun(), gambar(), hitungTarget(), perbarui() (+1 more)

### Community 149 - "pasang"
Cohesion: 0.40
Nodes (9): clamp(), mulaiJahitPaket(), pasang(), bangun(), bangunUlang(), gambar(), hitungTarget(), perbarui() (+1 more)

### Community 171 - "PengrajinUiTest"
Cohesion: 0.07
Nodes (10): Review Focus, Task 1: Komponen `x-form.sakelar`, Task 2: Dashboard pengrajin + daftar kebutuhan, Task 3: Form kebutuhan, Task 4: Detail kebutuhan, Task 5: Verifikasi dan zip, Task 1: Perbaiki 3 tes yang gagal di main, DashboardPeranTest (+2 more)

### Community 172 - "Thickness"
Cohesion: 0.18
Nodes (4): Thickness, Sedang, Tebal, Tipis

### Community 175 - "dashboard/provider.blade.php"
Cohesion: 0.33
Nodes (5): dashboard.gaya-penyedia, dashboard.gerak-penyedia, dashboard.gulungan, dashboard.judul, dashboard.material

### Community 177 - "MaterialNeedRequest.php"
Cohesion: 0.18
Nodes (4): {closure#1}(), MaterialNeedRequest, {closure#1}(), {closure#3}()

### Community 179 - "Review Focus"
Cohesion: 0.22
Nodes (8): Global Constraints, Rencana desain, Review Focus, Task 1: Komponen `x-pengadaan.bar-progres` + CSS, Task 2: Daftar dan detail permintaan pengrajin, Task 3: Permintaan masuk penyedia, Task 4: Build, screenshot, zip, UI Tahap 7 — Permintaan Pengadaan: Rencana Implementasi

### Community 181 - "dashboard/admin.blade.php"
Cohesion: 0.50
Nodes (3): dashboard.metrics, dashboard.judul, dashboard.material

### Community 182 - "dashboard/buyer.blade.php"
Cohesion: 0.50
Nodes (3): dashboard.week, dashboard.judul, dashboard.material

### Community 185 - "MaterialOfferService.php"
Cohesion: 0.31
Nodes (3): {closure#1}(), {closure#2}(), MaterialOfferService

### Community 186 - "benang-v26.js"
Cohesion: 0.83
Nodes (3): align(), schedule(), show()

### Community 187 - "Review Focus"
Cohesion: 0.20
Nodes (9): Global Constraints, Rencana desain, Review Focus, Task 1: Dashboard, Task 2: Kategori, Task 3: Pengguna, Task 4: Laporan, Task 5: Build, screenshot, zip (+1 more)

### Community 188 - "analytics/admin.blade.php"
Cohesion: 0.50
Nodes (3): analytics._dampak, analytics._pasar, layouts.app

### Community 233 - "UserController.php"
Cohesion: 0.25
Nodes (5): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), UserManagementService

### Community 238 - "Uji penuh di browser dan aksesibilitas (16 Desember 2026)"
Cohesion: 0.33
Nodes (5): Alur end-to-end (lewat browser, 1280 px), Bug dan perbaikan, Cakupan, Temuan yang tidak diperbaiki, Uji penuh di browser dan aksesibilitas (16 Desember 2026)

### Community 239 - "Deploy SERAYA ke Vercel"
Cohesion: 0.40
Nodes (4): Batasan yang perlu diingat, Deploy SERAYA ke Vercel, File yang terlibat, Langkah pertama kali

### Community 241 - "ketik-judul.js"
Cohesion: 0.83
Nodes (3): ketik(), mulaiKetikJudul(), pecahHuruf()

## Ambiguous Edges - Review These
- `Name Concept: Se(rat) + (Da)ya = Seraya` → `Red Four-Point Star Sparkle Accent`  [AMBIGUOUS]
  docs/assets/seraya-logo.webp · relation: conceptually_related_to

## Knowledge Gaps
- **136 isolated node(s):** `layouts.app`, `layouts.app`, `layouts.app`, `layouts.app`, `analytics._pasar` (+131 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 801 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **171 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Policy Kepemilikan dan User` to `Status Laporan dan Pengadaan`, `Illuminate\Foundation\Testing\RefreshDatabase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `MaterialOffer`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `ProcurementItemController.php`, `.view`, `ImpactServiceTest`, `Unit`, `Illuminate\Database\Eloquent\Builder`, `SeederTest`, `UserRole`, `Illuminate\Http\RedirectResponse`, `Report`, `Illuminate\Database\Eloquent\Factories\Factory`, `ProcurementStatus`, `Test Laporan`, `CatalogTest`, `ProcurementRequest.php`, `MaterialOffer.php`, `ProcurementNotifier.php`, `Illuminate\Database\Eloquent\Relations\HasMany`, `ProductionPlanService`, `AdminUiTest`, `LoginRequest`, `MaterialCategory.php`, `PengrajinUiTest`, `DemoDataSeeder`, `TestCase.php`, `UserStatus`, `ImpactService`, `MaterialOfferService.php`, `LoginRequest.php`, `ProductionPlanTest.php`, `ImpactTrackerTest`, `DashboardData.php`, `MaterialNeed`, `ProcurementRequestItem`, `DemandIntelligenceService`, `CategoryManagementTest`, `CollectiveMatchingTest.php`, `UserController.php`, `OwnershipPolicyTest`, `KatalogUiTest`, `ProductionPlanService.php`, `MaterialNeedService.php`?**
  _High betweenness centrality (0.146) - this node is a cross-community bridge._
- **What connects `layouts.app`, `layouts.app`, `layouts.app` to the rest of the system?**
  _136 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Dependensi Composer` be split into smaller, more focused modules?**
  _Cohesion score 0.04081632653061224 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `Illuminate\Foundation\Testing\RefreshDatabase` to `Test Pengadaan`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `BundleCandidate (Paket Calon)`, `.offer`, `Unit`, `BundleAllocation`, `MaterialCategory`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementStatus`, `Test Laporan`, `CatalogTest`, `OfferImageUploadTest`, `ProviderOfferCrudTest`, `Thickness`, `TestCase.php`, `UserStatus`, `RegistrationTest`, `AuthUiTest`, `CategoryManagementTest`, `CollectiveMatchingTest.php`, `OwnershipPolicyTest`, `KatalogUiTest`?**
  _High betweenness centrality (0.051) - this node is a cross-community bridge._
- **Should `Dependensi JS dan Gulungan Kain 3D` be split into smaller, more focused modules?**
  _Cohesion score 0.10256410256410256 - nodes in this community are weakly interconnected._
- **Why does `MaterialOffer` connect `MaterialOffer` to `Illuminate\Foundation\Testing\RefreshDatabase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Alokasi Paket (Generator)`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `ProcurementItemController.php`, `.view`, `BundleAllocation`, `Illuminate\Database\Eloquent\Builder`, `Unit`, `UserRole`, `Report`, `Illuminate\Database\Eloquent\Factories\Factory`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementStatus`, `Test Laporan`, `CatalogTest`, `ProcurementRequest.php`, `MaterialOffer.php`, `Illuminate\Database\Eloquent\Relations\HasMany`, `MaterialOfferRequest`, `DemoDataSeeder`, `MarketplaceController.php`, `MaterialOfferService.php`, `CategoryManagementTest`, `CollectiveMatchingTest.php`, `OwnershipPolicyTest`, `KatalogUiTest`?**
  _High betweenness centrality (0.036) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Name Concept: Se(rat) + (Da)ya = Seraya` and `Red Four-Point Star Sparkle Accent`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._