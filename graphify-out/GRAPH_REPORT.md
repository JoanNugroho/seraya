# Graph Report - seraya  (2026-12-14)

## Corpus Check
- 262 files · ~67,318 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 37 file(s) not represented in the graph (top: (none) 34, .example 1, .xml 1)

## Summary
- 1629 nodes · 3377 edges · 168 communities (56 shown, 112 thin omitted)
- Extraction: 93% EXTRACTED · 7% INFERRED · 0% AMBIGUOUS · INFERRED: 222 edges (avg confidence: 0.87)
- Token cost: 303,174 input · 0 output

## Graph Freshness
- Built from commit: `d0e0f7f3`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Status Laporan dan Pengadaan
- Dependensi Composer
- Dependensi JS dan Gulungan Kain 3D
- TestCase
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
- Illuminate\Http\RedirectResponse
- Spesifikasi Collective Matching
- BundleCandidate (Paket Calon)
- CRUD Kebutuhan
- CRUD Penawaran dan Foto
- CatalogFilters
- UserStatus
- Illuminate\View\View
- Config dan Factory User
- Enum Status Permintaan dan Peran
- MaterialOfferImage
- MatchingRun
- CandidateFilter (Filter Wajib)
- CompatibilityScorer dan NeedCriteria
- Rencana Tahap 5 Pengadaan
- ProcurementStatus
- Ranking dan Penjelasan Paket
- Test Laporan
- CatalogTest
- Rencana Tahap 3 Kebutuhan
- Test CRUD Kebutuhan
- Admin Tindak Lanjut Laporan
- Rencana Tahap 1 Fondasi
- Kondisi Material
- PengrajinUiTest
- 0001_01_01_000000_create_users_table
- NeedStatus
- OfferImageUploadTest
- ProviderOfferCrudTest
- ProfileUpdateRequest
- DemoDataSeeder
- 2026-12-13-tahap-2-material
- 2026-12-13-tahap-6-admin
- EnumTest
- HasValues
- ReportStatus
- seraya-logo
- README
- index.blade
- CategoryManagementTest
- RegistrationTest
- AuthUiTest
- LoginRequest
- OwnershipPolicyTest
- RoleAccessTest
- RegisterRequest
- Thickness
- Unit
- AppServiceProvider
- MarketplaceController.php
- .generate
- UserManagementTest
- Illuminate\Foundation\Http\FormRequest
- LandingLinksTest
- 0001_01_01_000001_create_cache_table
- 2026_12_13_000001_add_role_status_profil
- 2026_12_13_000003_create_material_offers
- 2026_12_13_000005_create_material_needs_
- 2026_12_13_000012_add_admin_note_to_repo
- seraya-logo
- ProcurementRequestItem
- MaterialNeedRequest
- 2026_12_13_000002_create_material_catego
- 2026_12_13_000004_create_material_offer_
- 2026_12_13_000006_create_matching_runs_t
- 2026_12_13_000007_create_match_bundles_t
- 2026_12_13_000008_create_match_bundle_it
- 2026_12_13_000009_create_procurement_req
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
- dashboard.blade
- index.blade
- show.blade
- index.blade
- show.blade
- login.blade
- register.blade
- dashboard.blade
- index.blade
- show.blade
- index.blade
- show.blade
- index.blade
- show.blade
- show.blade
- edit.blade
- dashboard.blade
- index.blade
- index.blade
- robots
- Review Focus
- Catatan UI Tahap 1 — Layout dan Komponen Dasar
- aplikasi.js
- StoreProcurementRequest
- Catatan UI Tahap 3 — Penyedia: Dashboard, Penawaran, Foto
- DatabaseSchemaTest.php
- Catatan UI Tahap 2 — Masuk, Daftar, Profil
- Catatan UI Tahap 4 — Katalog Material
- Catatan UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan
- UI Tahap 6 — Hasil Collective Fabric Matching
- SeederTest.php

## God Nodes (most connected - your core abstractions)
1. `User` - 108 edges
2. `MaterialOffer` - 81 edges
3. `TestCase` - 74 edges
4. `MaterialNeed` - 50 edges
5. `NeedCriteria` - 49 edges
6. `Unit` - 43 edges
7. `ProcurementRequest` - 39 edges
8. `MaterialCondition` - 36 edges
9. `MaterialCategory` - 36 edges
10. `UserRole` - 35 edges

## Surprising Connections (you probably didn't know these)
- `UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi` --references--> `DashboardController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-5-kebutuhan.md → app/Http/Controllers/Buyer/DashboardController.php
- `UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi` --references--> `MaterialNeedController`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-5-kebutuhan.md → app/Http/Controllers/Buyer/MaterialNeedController.php
- `Task 2: Dashboard penyedia dan daftar penawaran` --references--> `BuildsProcurement`  [INFERRED]
  docs/superpowers/plans/2026-12-14-ui-tahap-3-penyedia.md → tests/Feature/Procurement/BuildsProcurement.php
- `PlatformSummaryService (ringkasan dashboard admin)` --semantically_similar_to--> `Demand Intelligence / Demand Intelligence Dashboard`  [INFERRED] [semantically similar]
  docs/superpowers/plans/2026-12-13-tahap-6-admin.md → README.md
- `Circular Impact Tracker` --semantically_similar_to--> `Sample Data Disclaimer (Data contoh)`  [INFERRED] [semantically similar]
  README.md → docs/ui-ux/prototype/index.html

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Collective Fabric Matching pipeline components** — docs_superpowers_plans_2026_12_13_tahap_4_matching_collectivematchingservice, docs_superpowers_plans_2026_12_13_tahap_4_matching_candidatefilter, docs_superpowers_plans_2026_12_13_tahap_4_matching_compatibilityscorer, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundlegenerator, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundleranker, docs_superpowers_plans_2026_12_13_tahap_4_matching_matchingresultformatter, config_matching [EXTRACTED 1.00]
- **Needs-to-Request Procurement Flow** — docs_ui_ux_prototype_index_material_needs, docs_ui_ux_prototype_index_collective_fabric_matching, docs_ui_ux_prototype_index_package_recommendation, docs_ui_ux_prototype_index_procurement_request, docs_ui_ux_prototype_index_stock_recheck [EXTRACTED 1.00]
- **SERAYA Value Pillars** — docs_ui_ux_prototype_index_value_economic_empowerment, docs_ui_ux_prototype_index_value_smart_procurement, docs_ui_ux_prototype_index_value_circular_economy [EXTRACTED 1.00]
- **Trust and Explainability Mechanisms** — docs_ui_ux_prototype_index_explainable_recommendation, docs_ui_ux_prototype_index_mandatory_requirements_rule, docs_ui_ux_prototype_index_partial_fulfillment_warning, readme_circular_impact_tracker [INFERRED 0.75]
- **Role, status and ownership access control** — docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserhasrole, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserisactive, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialofferpolicy, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialneedpolicy, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementrequestpolicy [INFERRED 0.85]
- **Stock integrity safeguards across design and procurement** — readme_nfr_stock_integrity, readme_data_integrity_notes, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_stock_lock_guard, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementservice, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_scope_available [INFERRED 0.85]

## Communities (168 total, 112 thin omitted)

### Community 0 - "Status Laporan dan Pengadaan"
Cohesion: 0.12
Nodes (10): ProcurementController, MatchBundle, ProcurementRequest, ProcurementException, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 1 - "Dependensi Composer"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 2 - "Dependensi JS dan Gulungan Kain 3D"
Cohesion: 0.06
Nodes (42): dependencies, lenis@^1.3.30, three@^0.187.0, devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0 (+34 more)

### Community 3 - "TestCase"
Cohesion: 0.07
Nodes (7): AdminDashboardTest, MakeAdminCommandTest, LoginTest, ProfileTest, LandingPageTest, KatalogUiTest, TestCase

### Community 4 - "Test Pengadaan"
Cohesion: 0.06
Nodes (14): Global Constraints, Review Focus, Task 1: Komponen field dengan awalan/akhiran, Task 2: Dashboard penyedia dan daftar penawaran, Task 3: Form tambah/ubah bertahap + foto, Task 4: Verifikasi dan zip, UI Tahap 3 — Penyedia: Dashboard, Penawaran, dan Foto: Rencana Implementasi, BuildsProcurement (+6 more)

### Community 5 - "Illuminate\Database\Eloquent\Relations\BelongsTo"
Cohesion: 0.13
Nodes (3): MatchBundleItem, Report, MatchBundleItemFactory

### Community 6 - "Prototype UI dan Konsep Inti"
Cohesion: 0.08
Nodes (33): Dashboard Pengrajin (Craftsman Dashboard Mockup), CTA Section (Mulai dari satu kebutuhan), Design Tokens (60/30/10 color palette), Example Case: 10 kg from Suppliers A, B, C, Features Section (Fitur), Footer, Hero Section, Cara Kerja (4-step How It Works) (+25 more)

### Community 7 - "Policy Kepemilikan dan User"
Cohesion: 0.18
Nodes (4): User, MaterialNeedPolicy, ProcurementRequestItemPolicy, ProcurementRequestPolicy

### Community 8 - "MaterialOffer"
Cohesion: 0.13
Nodes (6): OfferStatus, Active, Inactive, MaterialCategory, MaterialOffer, MaterialOfferPolicy

### Community 9 - "Alokasi Paket (Generator)"
Cohesion: 0.10
Nodes (18): BundleAllocation, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ScoredOffer, {closure#1}(), {closure#10}() (+10 more)

### Community 10 - "Controller Dashboard dan Profil"
Cohesion: 0.20
Nodes (5): EnsureUserHasRole, EnsureUserIsActive, {closure#1}(), {closure#3}(), {closure#4}()

### Community 12 - "Konsep Produk, SDG, dan Kompetisi"
Cohesion: 0.08
Nodes (23): Circular Economy, Demand Intelligence / Demand Intelligence Dashboard, Economic Empowerment, FOSTIFEST 2026, Target Dampak dan Indikator, Wawancara awal 27 Oktober 2026, JARtim, Universitas Muhammadiyah Surakarta, Production Material Planner (+15 more)

### Community 13 - "BundleGenerator dan Strategi Greedy"
Cohesion: 0.22
Nodes (3): BuildsOffers, BundleGeneratorTest, BundleRankerTest

### Community 14 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.14
Nodes (4): DashboardController, ProcurementItemController, ReportController, RespondItemRequest

### Community 15 - "Spesifikasi Collective Matching"
Cohesion: 0.14
Nodes (17): MaterialOffer::scopeAvailable (aktif + stok > 0 + penyedia aktif), BundleRanker (K, P, B, L, J; 40/35/10/10/5), Buyer\MatchingController, CandidateFilter (filter wajib), CollectiveMatchingService::run(MaterialNeed): MatchingRun, DTO Matching (ScoredOffer, FilterResult, BundleAllocation, BundleCandidate, RankedBundle), MatchingResultFormatter (ringkasan, alasan, peringatan), Tahap 4 — Collective Fabric Matching (plan) (+9 more)

### Community 16 - "BundleCandidate (Paket Calon)"
Cohesion: 0.16
Nodes (10): BundleCandidate, RankedBundle, {closure#1}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 17 - "CRUD Kebutuhan"
Cohesion: 0.09
Nodes (5): MaterialNeedController, MaterialNeedRequest, MaterialNeed, MaterialNeedService, NeedCriteriaTest

### Community 20 - "UserStatus"
Cohesion: 0.07
Nodes (25): MakeAdminCommand, UserStatus, Active, Inactive, {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+17 more)

### Community 21 - "Illuminate\View\View"
Cohesion: 0.10
Nodes (10): CategoryController, DashboardController, UserController, DashboardController, MatchingController, Controller, LandingController, DashboardController (+2 more)

### Community 23 - "Enum Status Permintaan dan Peran"
Cohesion: 0.19
Nodes (6): UserRole, Admin, Buyer, Provider, {closure#1}(), DemoDataSeeder

### Community 25 - "MaterialOfferImage"
Cohesion: 0.14
Nodes (5): MaterialOfferImage, {closure#1}(), {closure#2}(), MaterialOfferService, MaterialOfferImageFactory

### Community 26 - "MatchingRun"
Cohesion: 0.10
Nodes (9): MatchingRun, MatchBundleFactory, MatchingRunFactory, MaterialCategoryFactory, MaterialNeedFactory, MaterialOfferFactory, ProcurementRequestFactory, ProcurementRequestItemFactory (+1 more)

### Community 27 - "CandidateFilter (Filter Wajib)"
Cohesion: 0.23
Nodes (3): FilterResult, CandidateFilter, CandidateFilterTest

### Community 28 - "CompatibilityScorer dan NeedCriteria"
Cohesion: 0.24
Nodes (3): NeedCriteria, CompatibilityScorer, CompatibilityScorerTest

### Community 29 - "Rencana Tahap 5 Pengadaan"
Cohesion: 0.20
Nodes (12): Buyer\ProcurementController (/pengrajin/permintaan), Tahap 5 — Pengadaan (plan), ProcurementException, ProcurementRequestPolicy + ProcurementRequestItemPolicy, ProcurementService (createFromBundle, respond, cancel, rematch, appendBundle), Provider\ProcurementItemController (/penyedia/permintaan), Pencocokan ulang (rematch + appendBundle), Aturan status permintaan (accepted/rejected/partially_accepted/pending) (+4 more)

### Community 30 - "ProcurementStatus"
Cohesion: 0.11
Nodes (11): ProcurementStatus, Accepted, Cancelled, PartiallyAccepted, Pending, Rejected, ProviderItemStatus, Accepted (+3 more)

### Community 31 - "Ranking dan Penjelasan Paket"
Cohesion: 0.13
Nodes (5): BundleRanker, {closure#4}(), CollectiveMatchingService, MatchingResultFormatter, MatchingResultFormatterTest

### Community 33 - "CatalogTest"
Cohesion: 0.07
Nodes (12): Global Constraints, Review Focus, Task 1: Layout, header, navigasi per peran, Task 2: Komponen form, Task 3: Komponen tampilan (page-header, alert, card, badge, empty-state, stat, tabel responsif, dialog konfirmasi), Task 4: Paginasi Bahasa Indonesia, Task 5: Verifikasi dan paket zip, UI Tahap 1 — Layout Aplikasi dan Komponen Dasar: Rencana Implementasi (+4 more)

### Community 34 - "Rencana Tahap 3 Kebutuhan"
Cohesion: 0.18
Nodes (11): MaterialNeedPolicy, Thickness enum with level(), Buyer\MaterialNeedController (/pengrajin/kebutuhan), MaterialNeedRequest validation, MaterialNeedService (create/update/delete), NeedCriteria value object, Tahap 3 — Kebutuhan Material (plan), Format JSON required_attributes / preferred_attributes (+3 more)

### Community 36 - "Admin Tindak Lanjut Laporan"
Cohesion: 0.23
Nodes (3): ReportController, ReviewReportRequest, OfferReportService

### Community 37 - "Rencana Tahap 1 Fondasi"
Cohesion: 0.19
Nodes (12): CategorySeeder + DemoDataSeeder (data contoh), EnsureUserHasRole middleware (role:), EnsureUserIsActive middleware (active), MaterialCondition enum with level(), MaterialOfferPolicy, Tahap 1 — Fondasi Backend SERAYA (plan), Status enums (OfferStatus, NeedStatus, ProcurementStatus, ProviderItemStatus, ReportStatus), User model (offers, needs, isRole, dashboardRoute) (+4 more)

### Community 38 - "Kondisi Material"
Cohesion: 0.25
Nodes (6): MaterialCondition, Baik, CacatRingan, SangatBaik, {closure#10}(), {closure#11}()

### Community 39 - "PengrajinUiTest"
Cohesion: 0.11
Nodes (9): Global Constraints, Review Focus, Task 1: Komponen `x-form.sakelar`, Task 2: Dashboard pengrajin + daftar kebutuhan, Task 3: Form kebutuhan, Task 4: Detail kebutuhan, Task 5: Verifikasi dan zip, UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan Material: Rencana Implementasi (+1 more)

### Community 41 - "0001_01_01_000000_create_users_table"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 42 - "NeedStatus"
Cohesion: 0.13
Nodes (4): NeedStatus, Closed, Fulfilled, Open

### Community 47 - "2026-12-13-tahap-2-material"
Cohesion: 0.31
Nodes (8): CatalogFilters DTO, MarketplaceController (/katalog), MaterialCatalogService::search, MaterialOfferRequest validation, MaterialOfferService (create/update/delete), Tahap 2 — Material (plan), Provider\MaterialOfferController, Material Catalog Service

### Community 48 - "2026-12-13-tahap-6-admin"
Cohesion: 0.31
Nodes (10): Controller Admin (kategori, pengguna, laporan), MaterialCategoryService (hapus aman), OfferReportService (lapor, selesaikan, abaikan), Tahap 6 — Admin (plan), PlatformSummaryService (ringkasan dashboard admin), Aturan laporan (alasan tetap, satu laporan terbuka per pengguna per penawaran), seraya:admin {email} {--name=} command, UserManagementService (ubah status) (+2 more)

### Community 49 - "EnumTest"
Cohesion: 0.24
Nodes (3): {closure#1}(), EnumTest, ExampleTest

### Community 51 - "ReportStatus"
Cohesion: 0.18
Nodes (7): ReportStatus, Dismissed, Open, Resolved, {closure#1}(), {closure#2}(), ReportException

### Community 52 - "seraya-logo"
Cohesion: 0.36
Nodes (9): Red Batik-Patterned Ribbon 'R' Letterform, Logo Palette: Dusty Teal-Blue, Coral Red, Cream Background, Seraya Logo, Name Concept: Se(rat) + (Da)ya = Seraya, Red Four-Point Star Sparkle Accent, Tagline: Serat dan Daya, Indonesian Textile / Batik Heritage Concept, Light Blue Wave Swoosh Underline (+1 more)

### Community 53 - "README"
Cohesion: 0.36
Nodes (9): Migrations seluruh tabel MVP, Rancangan Basis Data (ERD), impact_records table, matching_runs / match_bundles / match_bundle_items tables, material_needs table, material_offers table, Penyesuaian pada implementasi MVP (skema), procurement_requests / procurement_request_items tables (+1 more)

### Community 54 - "index.blade"
Cohesion: 0.22
Nodes (8): landing.sections.cara-kerja, landing.sections.contoh-kasus, landing.sections.cta, landing.sections.dashboard, landing.sections.fitur, landing.sections.hero, landing.sections.penyedia-dampak, layouts.public

### Community 57 - "AuthUiTest"
Cohesion: 0.23
Nodes (7): Global Constraints, Review Focus, Task 1: Komponen `x-auth.kerangka` dan `x-form.password`, Task 2: Halaman masuk, daftar, profil, Task 3: Verifikasi dan zip, UI Tahap 2 — Masuk, Daftar, dan Profil: Rencana Implementasi, AuthUiTest

### Community 62 - "Thickness"
Cohesion: 0.17
Nodes (4): Thickness, Sedang, Tebal, Tipis

### Community 63 - "Unit"
Cohesion: 0.18
Nodes (4): Unit, Kg, Lembar, Meter

### Community 65 - "MarketplaceController.php"
Cohesion: 0.18
Nodes (7): MarketplaceController, Global Constraints, Review Focus, Task 1: Halaman katalog, Task 2: Detail penawaran + lapor, Task 3: Verifikasi dan zip, UI Tahap 4 — Katalog Material: Rencana Implementasi

### Community 68 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.13
Nodes (3): {closure#1}(), CategoryRequest, StoreReportRequest

### Community 76 - "seraya-logo"
Cohesion: 0.60
Nodes (5): Batik Ribbon R Motif, SERAYA Color Palette (Muted Teal + Coral Red), SERAYA Logo, SeRaya Wordmark, Tagline: Serat dan Daya

### Community 140 - "Review Focus"
Cohesion: 0.25
Nodes (7): Global Constraints, Review Focus, Task 1: Komponen `x-matching.bar-pemenuhan`, Task 2: Ringkasan atas + banner pencocokan ulang, Task 3: Kartu paket, perbandingan, rincian, Task 4: Build, screenshot, zip, UI Tahap 6 — Hasil Collective Fabric Matching: Rencana Implementasi

### Community 141 - "Catatan UI Tahap 1 — Layout dan Komponen Dasar"
Cohesion: 0.29
Nodes (6): Cara pasang dan cek, Catatan, Catatan UI Tahap 1 — Layout dan Komponen Dasar, Contoh pemakaian komponen (untuk Tahap 2–8), File baru, File yang berubah

### Community 142 - "aplikasi.js"
Cohesion: 0.29
Nodes (6): dialog, panelFilter, panelMenu, sumberSatuan, tombolFilter, tombolMenu

### Community 144 - "Catatan UI Tahap 3 — Penyedia: Dashboard, Penawaran, Foto"
Cohesion: 0.33
Nodes (5): Catatan UI Tahap 3 — Penyedia: Dashboard, Penawaran, Foto, Cek manual, Halaman yang didesain ulang, Komponen yang berubah/baru, Tes

### Community 146 - "Catatan UI Tahap 2 — Masuk, Daftar, Profil"
Cohesion: 0.40
Nodes (4): Catatan UI Tahap 2 — Masuk, Daftar, Profil, Cek, File baru, File yang berubah

### Community 147 - "Catatan UI Tahap 4 — Katalog Material"
Cohesion: 0.40
Nodes (4): Catatan UI Tahap 4 — Katalog Material, Cek manual, File baru/berubah lain, Halaman yang didesain ulang

### Community 148 - "Catatan UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan"
Cohesion: 0.40
Nodes (4): Catatan UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan, Cek manual, Halaman yang didesain ulang, Komponen dan file lain

### Community 149 - "UI Tahap 6 — Hasil Collective Fabric Matching"
Cohesion: 0.40
Nodes (4): Cek, File, UI Tahap 6 — Hasil Collective Fabric Matching, Yang berubah

## Ambiguous Edges - Review These
- `Name Concept: Se(rat) + (Da)ya = Seraya` → `Red Four-Point Star Sparkle Accent`  [AMBIGUOUS]
  docs/assets/seraya-logo.webp · relation: conceptually_related_to

## Knowledge Gaps
- **98 isolated node(s):** `SangatBaik`, `Baik`, `CacatRingan`, `Open`, `Fulfilled` (+93 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 570 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **112 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Policy Kepemilikan dan User` to `Status Laporan dan Pengadaan`, `TestCase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `MaterialOffer`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `CRUD Kebutuhan`, `DatabaseSchemaTest.php`, `UserStatus`, `Illuminate\View\View`, `Config dan Factory User`, `Enum Status Permintaan dan Peran`, `SeederTest.php`, `MaterialOfferImage`, `MatchingRun`, `ProcurementStatus`, `Test Laporan`, `CatalogTest`, `PengrajinUiTest`, `User`, `NeedStatus`, `ReportStatus`, `CategoryManagementTest`, `LoginRequest`, `OwnershipPolicyTest`, `RegisterRequest`, `UserManagementTest`?**
  _High betweenness centrality (0.093) - this node is a cross-community bridge._
- **What connects `SangatBaik`, `Baik`, `CacatRingan` to the rest of the system?**
  _98 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Status Laporan dan Pengadaan` be split into smaller, more focused modules?**
  _Cohesion score 0.11538461538461539 - nodes in this community are weakly interconnected._
- **Why does `MaterialOffer` connect `MaterialOffer` to `Status Laporan dan Pengadaan`, `TestCase`, `Test Pengadaan`, `Illuminate\Database\Eloquent\Relations\BelongsTo`, `Alokasi Paket (Generator)`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `Illuminate\Http\RedirectResponse`, `DatabaseSchemaTest.php`, `CRUD Penawaran dan Foto`, `UserStatus`, `SeederTest.php`, `Enum Status Permintaan dan Peran`, `MaterialOfferImage`, `MatchingRun`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementStatus`, `Ranking dan Penjelasan Paket`, `Test Laporan`, `CatalogTest`, `User`, `NeedStatus`, `ReportStatus`, `CategoryManagementTest`, `OwnershipPolicyTest`, `MarketplaceController.php`, `UserManagementTest`, `ProcurementRequestItem`, `MaterialNeedRequest`?**
  _High betweenness centrality (0.074) - this node is a cross-community bridge._
- **Should `Dependensi Composer` be split into smaller, more focused modules?**
  _Cohesion score 0.041666666666666664 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `Test Pengadaan`, `MaterialOffer`, `Alokasi Paket (Generator)`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `BundleCandidate (Paket Calon)`, `DatabaseSchemaTest.php`, `SeederTest.php`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `ProcurementStatus`, `Ranking dan Penjelasan Paket`, `Test Laporan`, `CatalogTest`, `Test CRUD Kebutuhan`, `PengrajinUiTest`, `NeedStatus`, `OfferImageUploadTest`, `ProviderOfferCrudTest`, `CategoryManagementTest`, `RegistrationTest`, `AuthUiTest`, `OwnershipPolicyTest`, `RoleAccessTest`, `Unit`, `UserManagementTest`, `LandingLinksTest`?**
  _High betweenness centrality (0.071) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Name Concept: Se(rat) + (Da)ya = Seraya` and `Red Four-Point Star Sparkle Accent`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._