# Graph Report - seraya  (2026-12-13)

## Corpus Check
- 198 files · ~51,910 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1442 nodes · 3104 edges · 140 communities (45 shown, 95 thin omitted)
- Extraction: 94% EXTRACTED · 6% INFERRED · 0% AMBIGUOUS · INFERRED: 186 edges (avg confidence: 0.86)
- Token cost: 206,036 input · 0 output

## Community Hubs (Navigation)
- Status Laporan dan Pengadaan
- Dependensi Composer
- Dependensi JS dan Gulungan Kain 3D
- Test Admin dan Auth
- Test Pengadaan
- Model Paket dan Pengadaan
- Prototype UI dan Konsep Inti
- Policy Kepemilikan dan User
- Enum Status Penawaran dan Satuan
- Alokasi Paket (Generator)
- Controller Dashboard dan Profil
- Matching Run dan Test Matching
- Konsep Produk, SDG, dan Kompetisi
- BundleGenerator dan Strategi Greedy
- Login, Registrasi, Respons Penyedia
- Spesifikasi Collective Matching
- BundleCandidate (Paket Calon)
- CRUD Kebutuhan
- CRUD Penawaran dan Foto
- Filter Katalog
- Status Akun dan Admin Pengguna
- Admin Kategori
- Config dan Factory User
- Enum Status Permintaan dan Peran
- Routing dan Controller Utama
- Pencarian Katalog
- Factory Data Uji
- CandidateFilter (Filter Wajib)
- CompatibilityScorer dan NeedCriteria
- Rencana Tahap 5 Pengadaan
- Enum Respons Penyedia
- Ranking dan Penjelasan Paket
- Test Laporan
- Test Katalog
- Rencana Tahap 3 Kebutuhan
- Test CRUD Kebutuhan
- Admin Tindak Lanjut Laporan
- Rencana Tahap 1 Fondasi
- Kondisi Material
- Parsing NeedCriteria
- User
- 0001_01_01_000000_create_users_table
- NeedStatus
- OfferImageUploadTest
- ProviderOfferCrudTest
- RespondItemRequest
- DemoDataSeeder
- 2026-12-13-tahap-2-material
- 2026-12-13-tahap-6-admin
- EnumTest
- HasValues
- BundleRankerTest
- seraya-logo
- README
- index.blade
- CategoryManagementTest
- RegistrationTest
- MakeAdminCommand
- LoginRequest
- OwnershipPolicyTest
- RoleAccessTest
- RegisterRequest
- UpdateUserStatusRequest
- ProcurementRequestPolicy
- AppServiceProvider
- LoginTest
- LandingPageTest
- DashboardController
- CategoryRequest
- StoreReportRequest
- 0001_01_01_000001_create_cache_table
- 2026_12_13_000001_add_role_status_profil
- 2026_12_13_000003_create_material_offers
- 2026_12_13_000005_create_material_needs_
- 2026_12_13_000012_add_admin_note_to_repo
- seraya-logo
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

## God Nodes (most connected - your core abstractions)
1. `User` - 100 edges
2. `MaterialOffer` - 79 edges
3. `NeedCriteria` - 49 edges
4. `MaterialNeed` - 49 edges
5. `Unit` - 43 edges
6. `ProcurementRequest` - 39 edges
7. `MaterialCondition` - 36 edges
8. `UserRole` - 35 edges
9. `MaterialCategory` - 35 edges
10. `Thickness` - 33 edges

## Surprising Connections (you probably didn't know these)
- `Circular Impact Tracker` --semantically_similar_to--> `Sample Data Disclaimer (Data contoh)`  [INFERRED] [semantically similar]
  README.md → docs/ui-ux/prototype/index.html
- `PlatformSummaryService (ringkasan dashboard admin)` --semantically_similar_to--> `Demand Intelligence / Demand Intelligence Dashboard`  [INFERRED] [semantically similar]
  docs/superpowers/plans/2026-12-13-tahap-6-admin.md → README.md
- `Ekonomi Sirkular (Circular Economy)` --semantically_similar_to--> `SDG 12 Responsible Consumption and Production`  [INFERRED] [semantically similar]
  docs/ui-ux/prototype/index.html → README.md
- `Pemberdayaan Ekonomi (Economic Empowerment)` --semantically_similar_to--> `SDG 8 Decent Work and Economic Growth`  [INFERRED] [semantically similar]
  docs/ui-ux/prototype/index.html → README.md
- `OfferReportService (lapor, selesaikan, abaikan)` --shares_data_with--> `reports table`  [INFERRED]
  docs/superpowers/plans/2026-12-13-tahap-6-admin.md → README.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Needs-to-Request Procurement Flow** — docs_ui_ux_prototype_index_material_needs, docs_ui_ux_prototype_index_collective_fabric_matching, docs_ui_ux_prototype_index_package_recommendation, docs_ui_ux_prototype_index_procurement_request, docs_ui_ux_prototype_index_stock_recheck [EXTRACTED 1.00]
- **SERAYA Value Pillars** — docs_ui_ux_prototype_index_value_economic_empowerment, docs_ui_ux_prototype_index_value_smart_procurement, docs_ui_ux_prototype_index_value_circular_economy [EXTRACTED 1.00]
- **Trust and Explainability Mechanisms** — docs_ui_ux_prototype_index_explainable_recommendation, docs_ui_ux_prototype_index_mandatory_requirements_rule, docs_ui_ux_prototype_index_partial_fulfillment_warning, readme_circular_impact_tracker [INFERRED 0.75]
- **Collective Fabric Matching pipeline components** — docs_superpowers_plans_2026_12_13_tahap_4_matching_collectivematchingservice, docs_superpowers_plans_2026_12_13_tahap_4_matching_candidatefilter, docs_superpowers_plans_2026_12_13_tahap_4_matching_compatibilityscorer, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundlegenerator, docs_superpowers_plans_2026_12_13_tahap_4_matching_bundleranker, docs_superpowers_plans_2026_12_13_tahap_4_matching_matchingresultformatter, config_matching [EXTRACTED 1.00]
- **Stock integrity safeguards across design and procurement** — readme_nfr_stock_integrity, readme_data_integrity_notes, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_stock_lock_guard, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementservice, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_scope_available [INFERRED 0.85]
- **Role, status and ownership access control** — docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserhasrole, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_ensureuserisactive, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialofferpolicy, docs_superpowers_plans_2026_12_13_tahap_1_fondasi_materialneedpolicy, docs_superpowers_plans_2026_12_13_tahap_5_pengadaan_procurementrequestpolicy [INFERRED 0.85]

## Communities (140 total, 95 thin omitted)

### Community 0 - "Status Laporan dan Pengadaan"
Cohesion: 0.05
Nodes (17): ReportStatus, Dismissed, Open, Resolved, ProcurementController, StoreProcurementRequest, MatchBundle, {closure#1}() (+9 more)

### Community 1 - "Dependensi Composer"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 2 - "Dependensi JS dan Gulungan Kain 3D"
Cohesion: 0.07
Nodes (40): dependencies, three@^0.187.0, devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^8.0.0 (+32 more)

### Community 3 - "Test Admin dan Auth"
Cohesion: 0.07
Nodes (5): AdminDashboardTest, MakeAdminCommandTest, UserManagementTest, ProfileTest, SeederTest

### Community 4 - "Test Pengadaan"
Cohesion: 0.11
Nodes (5): BuildsProcurement, ProcurementRequestTest, ProviderResponseTest, RematchTest, StockIntegrityTest

### Community 5 - "Model Paket dan Pengadaan"
Cohesion: 0.10
Nodes (5): MatchBundleItem, MaterialOfferImage, ProcurementRequestItem, Report, ReportFactory

### Community 6 - "Prototype UI dan Konsep Inti"
Cohesion: 0.08
Nodes (33): Dashboard Pengrajin (Craftsman Dashboard Mockup), CTA Section (Mulai dari satu kebutuhan), Design Tokens (60/30/10 color palette), Example Case: 10 kg from Suppliers A, B, C, Features Section (Fitur), Footer, Hero Section, Cara Kerja (4-step How It Works) (+25 more)

### Community 7 - "Policy Kepemilikan dan User"
Cohesion: 0.13
Nodes (5): MaterialNeed, User, MaterialNeedPolicy, MaterialOfferPolicy, ProcurementRequestItemPolicy

### Community 8 - "Enum Status Penawaran dan Satuan"
Cohesion: 0.11
Nodes (9): OfferStatus, Active, Inactive, Unit, Kg, Lembar, Meter, MaterialOffer (+1 more)

### Community 9 - "Alokasi Paket (Generator)"
Cohesion: 0.10
Nodes (18): BundleAllocation, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), ScoredOffer, {closure#1}(), {closure#10}() (+10 more)

### Community 10 - "Controller Dashboard dan Profil"
Cohesion: 0.11
Nodes (8): DashboardController, ProfileController, DashboardController, EnsureUserHasRole, EnsureUserIsActive, {closure#1}(), {closure#3}(), {closure#4}()

### Community 11 - "Matching Run dan Test Matching"
Cohesion: 0.16
Nodes (4): MatchingRun, {closure#4}(), MatchBundleFactory, CollectiveMatchingTest

### Community 12 - "Konsep Produk, SDG, dan Kompetisi"
Cohesion: 0.08
Nodes (23): Circular Economy, Demand Intelligence / Demand Intelligence Dashboard, Economic Empowerment, FOSTIFEST 2026, Target Dampak dan Indikator, Wawancara awal 27 Oktober 2026, JARtim, Universitas Muhammadiyah Surakarta, Production Material Planner (+15 more)

### Community 13 - "BundleGenerator dan Strategi Greedy"
Cohesion: 0.18
Nodes (4): BundleGenerator, BuildsOffers, BundleGeneratorTest, MatchingResultFormatterTest

### Community 14 - "Login, Registrasi, Respons Penyedia"
Cohesion: 0.16
Nodes (3): LoginController, RegisterController, ProcurementItemController

### Community 15 - "Spesifikasi Collective Matching"
Cohesion: 0.14
Nodes (17): MaterialOffer::scopeAvailable (aktif + stok > 0 + penyedia aktif), BundleRanker (K, P, B, L, J; 40/35/10/10/5), Buyer\MatchingController, CandidateFilter (filter wajib), CollectiveMatchingService::run(MaterialNeed): MatchingRun, DTO Matching (ScoredOffer, FilterResult, BundleAllocation, BundleCandidate, RankedBundle), MatchingResultFormatter (ringkasan, alasan, peringatan), Tahap 4 — Collective Fabric Matching (plan) (+9 more)

### Community 16 - "BundleCandidate (Paket Calon)"
Cohesion: 0.17
Nodes (10): BundleCandidate, RankedBundle, {closure#1}(), {closure#4}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+2 more)

### Community 17 - "CRUD Kebutuhan"
Cohesion: 0.13
Nodes (3): MaterialNeedController, MaterialNeedRequest, MaterialNeedService

### Community 18 - "CRUD Penawaran dan Foto"
Cohesion: 0.13
Nodes (5): MaterialOfferController, MaterialOfferRequest, {closure#1}(), {closure#2}(), MaterialOfferService

### Community 19 - "Filter Katalog"
Cohesion: 0.12
Nodes (6): CatalogFilters, Thickness, Sedang, Tebal, Tipis, CatalogFilterRequest

### Community 20 - "Status Akun dan Admin Pengguna"
Cohesion: 0.12
Nodes (12): UserStatus, Active, Inactive, {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), UserManagementService (+4 more)

### Community 21 - "Admin Kategori"
Cohesion: 0.15
Nodes (5): CategoryController, UserController, Controller, LandingController, MaterialCategoryService

### Community 23 - "Enum Status Permintaan dan Peran"
Cohesion: 0.13
Nodes (12): ProcurementStatus, Accepted, Cancelled, PartiallyAccepted, Pending, Rejected, UserRole, Admin (+4 more)

### Community 24 - "Routing dan Controller Utama"
Cohesion: 0.12
Nodes (3): DashboardController, MarketplaceController, ReportController

### Community 25 - "Pencarian Katalog"
Cohesion: 0.20
Nodes (11): {closure#1}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 26 - "Factory Data Uji"
Cohesion: 0.14
Nodes (6): MatchBundleItemFactory, MatchingRunFactory, MaterialCategoryFactory, MaterialNeedFactory, MaterialOfferImageFactory, ProcurementRequestFactory

### Community 27 - "CandidateFilter (Filter Wajib)"
Cohesion: 0.19
Nodes (3): FilterResult, CandidateFilter, CandidateFilterTest

### Community 28 - "CompatibilityScorer dan NeedCriteria"
Cohesion: 0.24
Nodes (3): NeedCriteria, CompatibilityScorer, CompatibilityScorerTest

### Community 29 - "Rencana Tahap 5 Pengadaan"
Cohesion: 0.20
Nodes (12): Buyer\ProcurementController (/pengrajin/permintaan), Tahap 5 — Pengadaan (plan), ProcurementException, ProcurementRequestPolicy + ProcurementRequestItemPolicy, ProcurementService (createFromBundle, respond, cancel, rematch, appendBundle), Provider\ProcurementItemController (/penyedia/permintaan), Pencocokan ulang (rematch + appendBundle), Aturan status permintaan (accepted/rejected/partially_accepted/pending) (+4 more)

### Community 30 - "Enum Respons Penyedia"
Cohesion: 0.12
Nodes (6): ProviderItemStatus, Accepted, Pending, Rejected, ProcurementRequestItemFactory, DatabaseSchemaTest

### Community 31 - "Ranking dan Penjelasan Paket"
Cohesion: 0.17
Nodes (4): MatchingController, BundleRanker, CollectiveMatchingService, MatchingResultFormatter

### Community 34 - "Rencana Tahap 3 Kebutuhan"
Cohesion: 0.18
Nodes (11): MaterialNeedPolicy, Thickness enum with level(), Buyer\MaterialNeedController (/pengrajin/kebutuhan), MaterialNeedRequest validation, MaterialNeedService (create/update/delete), NeedCriteria value object, Tahap 3 — Kebutuhan Material (plan), Format JSON required_attributes / preferred_attributes (+3 more)

### Community 36 - "Admin Tindak Lanjut Laporan"
Cohesion: 0.19
Nodes (3): ReportController, ReviewReportRequest, OfferReportService

### Community 37 - "Rencana Tahap 1 Fondasi"
Cohesion: 0.19
Nodes (12): CategorySeeder + DemoDataSeeder (data contoh), EnsureUserHasRole middleware (role:), EnsureUserIsActive middleware (active), MaterialCondition enum with level(), MaterialOfferPolicy, Tahap 1 — Fondasi Backend SERAYA (plan), Status enums (OfferStatus, NeedStatus, ProcurementStatus, ProviderItemStatus, ReportStatus), User model (offers, needs, isRole, dashboardRoute) (+4 more)

### Community 38 - "Kondisi Material"
Cohesion: 0.17
Nodes (6): MaterialCondition, Baik, CacatRingan, SangatBaik, {closure#10}(), {closure#11}()

### Community 41 - "0001_01_01_000000_create_users_table"
Cohesion: 0.23
Nodes (6): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 42 - "NeedStatus"
Cohesion: 0.17
Nodes (4): NeedStatus, Closed, Fulfilled, Open

### Community 46 - "DemoDataSeeder"
Cohesion: 0.25
Nodes (3): CategorySeeder, DatabaseSeeder, DemoDataSeeder

### Community 47 - "2026-12-13-tahap-2-material"
Cohesion: 0.31
Nodes (8): CatalogFilters DTO, MarketplaceController (/katalog), MaterialCatalogService::search, MaterialOfferRequest validation, MaterialOfferService (create/update/delete), Tahap 2 — Material (plan), Provider\MaterialOfferController, Material Catalog Service

### Community 48 - "2026-12-13-tahap-6-admin"
Cohesion: 0.31
Nodes (10): Controller Admin (kategori, pengguna, laporan), MaterialCategoryService (hapus aman), OfferReportService (lapor, selesaikan, abaikan), Tahap 6 — Admin (plan), PlatformSummaryService (ringkasan dashboard admin), Aturan laporan (alasan tetap, satu laporan terbuka per pengguna per penawaran), seraya:admin {email} {--name=} command, UserManagementService (ubah status) (+2 more)

### Community 49 - "EnumTest"
Cohesion: 0.24
Nodes (3): {closure#1}(), EnumTest, ExampleTest

### Community 52 - "seraya-logo"
Cohesion: 0.36
Nodes (9): Red Batik-Patterned Ribbon 'R' Letterform, Logo Palette: Dusty Teal-Blue, Coral Red, Cream Background, Seraya Logo, Name Concept: Se(rat) + (Da)ya = Seraya, Red Four-Point Star Sparkle Accent, Tagline: Serat dan Daya, Indonesian Textile / Batik Heritage Concept, Light Blue Wave Swoosh Underline (+1 more)

### Community 53 - "README"
Cohesion: 0.36
Nodes (9): Migrations seluruh tabel MVP, Rancangan Basis Data (ERD), impact_records table, matching_runs / match_bundles / match_bundle_items tables, material_needs table, material_offers table, Penyesuaian pada implementasi MVP (skema), procurement_requests / procurement_request_items tables (+1 more)

### Community 54 - "index.blade"
Cohesion: 0.22
Nodes (8): landing.sections.cara-kerja, landing.sections.contoh-kasus, landing.sections.cta, landing.sections.dashboard, landing.sections.fitur, landing.sections.hero, landing.sections.penyedia-dampak, layouts.public

### Community 76 - "seraya-logo"
Cohesion: 0.60
Nodes (5): Batik Ribbon R Motif, SERAYA Color Palette (Muted Teal + Coral Red), SERAYA Logo, SeRaya Wordmark, Tagline: Serat dan Daya

## Ambiguous Edges - Review These
- `Name Concept: Se(rat) + (Da)ya = Seraya` → `Red Four-Point Star Sparkle Accent`  [AMBIGUOUS]
  docs/assets/seraya-logo.webp · relation: conceptually_related_to

## Knowledge Gaps
- **98 isolated node(s):** `Partial Fulfillment Status (Terpenuhi / Sebagian)`, `Initial Pilot in Surakarta`, `Responsive Breakpoints (1000px, 640px)`, `Tagline: Every Fiber Holds Potential / Setiap serat punya daya`, `JARtim (Team)` (+93 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 460 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **95 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Policy Kepemilikan dan User` to `Status Laporan dan Pengadaan`, `Test Admin dan Auth`, `Test Pengadaan`, `Model Paket dan Pengadaan`, `Enum Status Penawaran dan Satuan`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `Login, Registrasi, Respons Penyedia`, `CRUD Kebutuhan`, `Status Akun dan Admin Pengguna`, `Admin Kategori`, `Config dan Factory User`, `Enum Status Permintaan dan Peran`, `Factory Data Uji`, `Enum Respons Penyedia`, `Test Laporan`, `Test Katalog`, `Admin Tindak Lanjut Laporan`, `User`, `NeedStatus`, `DemoDataSeeder`, `CategoryManagementTest`, `MakeAdminCommand`, `LoginRequest`, `ProcurementRequestPolicy`, `LoginRequest`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **What connects `Partial Fulfillment Status (Terpenuhi / Sebagian)`, `Initial Pilot in Surakarta`, `Responsive Breakpoints (1000px, 640px)` to the rest of the system?**
  _98 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Status Laporan dan Pengadaan` be split into smaller, more focused modules?**
  _Cohesion score 0.05325140809011777 - nodes in this community are weakly interconnected._
- **Why does `MaterialOffer` connect `Enum Status Penawaran dan Satuan` to `Status Laporan dan Pengadaan`, `Test Admin dan Auth`, `Test Pengadaan`, `Model Paket dan Pengadaan`, `Policy Kepemilikan dan User`, `Alokasi Paket (Generator)`, `Matching Run dan Test Matching`, `BundleGenerator dan Strategi Greedy`, `Login, Registrasi, Respons Penyedia`, `CRUD Penawaran dan Foto`, `Status Akun dan Admin Pengguna`, `Enum Status Permintaan dan Peran`, `Routing dan Controller Utama`, `Pencarian Katalog`, `Factory Data Uji`, `CandidateFilter (Filter Wajib)`, `CompatibilityScorer dan NeedCriteria`, `Enum Respons Penyedia`, `Test Laporan`, `Test Katalog`, `User`, `NeedStatus`?**
  _High betweenness centrality (0.077) - this node is a cross-community bridge._
- **Should `Dependensi Composer` be split into smaller, more focused modules?**
  _Cohesion score 0.041666666666666664 - nodes in this community are weakly interconnected._
- **Why does `NeedCriteria` connect `CompatibilityScorer dan NeedCriteria` to `Model Paket dan Pengadaan`, `Kondisi Material`, `Parsing NeedCriteria`, `Enum Status Penawaran dan Satuan`, `Alokasi Paket (Generator)`, `NeedStatus`, `BundleGenerator dan Strategi Greedy`, `Login, Registrasi, Respons Penyedia`, `BundleCandidate (Paket Calon)`, `CRUD Kebutuhan`, `EnumTest`, `Filter Katalog`, `CandidateFilter (Filter Wajib)`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Name Concept: Se(rat) + (Da)ya = Seraya` and `Red Four-Point Star Sparkle Accent`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._