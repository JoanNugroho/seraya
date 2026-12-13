# Graph Report - seraya  (2026-12-13)

## Corpus Check
- 52 files · ~17,783 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 301 nodes · 362 edges · 37 communities (12 shown, 25 thin omitted)
- Extraction: 85% EXTRACTED · 14% INFERRED · 0% AMBIGUOUS · INFERRED: 52 edges (avg confidence: 0.84)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Prototype Landing dan Fitur
- Konfigurasi Composer
- Model User dan Config
- Layanan Domain dan ERD
- Dependensi Frontend Vite
- Pipeline Collective Matching
- Migrasi Database
- Identitas Logo SERAYA
- Bootstrap Aplikasi Laravel
- Script Composer
- Susunan Section Landing
- Controller dan Rute
- Plugin Composer
- Tes Landing Page
- Service Provider
- Tes Unit Contoh
- Kebijakan robots.txt

## God Nodes (most connected - your core abstractions)
1. `SERAYA Platform` - 11 edges
2. `Collective Fabric Matching` - 11 edges
3. `SERAYA Landing Page Prototype` - 11 edges
4. `scripts` - 9 edges
5. `Circular Impact Tracker` - 9 edges
6. `User` - 8 edges
7. `require-dev` - 8 edges
8. `material_offers table` - 8 edges
9. `Collective Fabric Matching` - 8 edges
10. `Features Section (Fitur)` - 7 edges

## Surprising Connections (you probably didn't know these)
- `Circular Impact Tracker` --semantically_similar_to--> `Sample Data Disclaimer (Data contoh)`  [INFERRED] [semantically similar]
  README.md → docs/ui-ux/prototype/index.html
- `Pemberdayaan Ekonomi (Economic Empowerment)` --semantically_similar_to--> `SDG 8 - Decent Work and Economic Growth`  [INFERRED] [semantically similar]
  docs/ui-ux/prototype/index.html → README.md
- `Ekonomi Sirkular (Circular Economy)` --semantically_similar_to--> `SDG 12 - Responsible Consumption and Production`  [INFERRED] [semantically similar]
  docs/ui-ux/prototype/index.html → README.md
- `Circular Impact Tracker` --conceptually_related_to--> `Ekonomi Sirkular (Circular Economy)`  [INFERRED]
  README.md → docs/ui-ux/prototype/index.html
- `Indonesian Textile / Batik Heritage Concept` --rationale_for--> `Red Ribbon 'R' Mark with Floral Batik Texture`  [INFERRED]
  docs/assets/seraya-logo.webp → public/images/seraya-logo.webp

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Collective Fabric Matching pipeline (filter, score, bundle, rank, output)** — readme_data_validation_normalization, readme_hard_constraint_filtering, readme_compatibility_scoring, readme_bundle_generation, readme_bundle_evaluation_ranking, readme_recommendation_output, readme_procurement_confirmation [EXTRACTED 1.00]
- **Matching service PHP components** — readme_collectivematchingservice, readme_candidatefilter, readme_compatibilityscorer, readme_bundlegenerator, readme_bundleranker, readme_matchingresultformatter [EXTRACTED 1.00]
- **Need-to-impact data flow tables** — readme_material_needs_table, readme_matching_runs_table, readme_match_bundles_table, readme_match_bundle_items_table, readme_procurement_requests_table, readme_impact_records_table [INFERRED 0.85]
- **Needs-to-Request Procurement Flow** — docs_ui_ux_prototype_index_material_needs, docs_ui_ux_prototype_index_collective_fabric_matching, docs_ui_ux_prototype_index_package_recommendation, docs_ui_ux_prototype_index_procurement_request, docs_ui_ux_prototype_index_stock_recheck [EXTRACTED 1.00]
- **SERAYA Value Pillars** — docs_ui_ux_prototype_index_value_economic_empowerment, docs_ui_ux_prototype_index_value_smart_procurement, docs_ui_ux_prototype_index_value_circular_economy [EXTRACTED 1.00]
- **Trust and Explainability Mechanisms** — docs_ui_ux_prototype_index_explainable_recommendation, docs_ui_ux_prototype_index_mandatory_requirements_rule, docs_ui_ux_prototype_index_partial_fulfillment_warning, readme_circular_impact_tracker [INFERRED 0.75]

## Communities (37 total, 25 thin omitted)

### Community 0 - "Prototype Landing dan Fitur"
Cohesion: 0.06
Nodes (42): Dashboard Pengrajin (Craftsman Dashboard Mockup), CTA Section (Mulai dari satu kebutuhan), Design Tokens (60/30/10 color palette), Example Case: 10 kg from Suppliers A, B, C, Features Section (Fitur), Footer, Hero Section, Cara Kerja (4-step How It Works) (+34 more)

### Community 1 - "Konfigurasi Composer"
Cohesion: 0.06
Nodes (31): autoload, autoload-dev, psr-4, psr-4, description, extra, laravel, keywords (+23 more)

### Community 2 - "Model User dan Config"
Cohesion: 0.10
Nodes (3): User, UserFactory, DatabaseSeeder

### Community 3 - "Layanan Domain dan ERD"
Cohesion: 0.12
Nodes (22): Collective Matching Engine, Database ERD (conceptual), Demand & Impact Analytics, Demand Intelligence Dashboard, impact_records table, match_bundle_items table, match_bundles table, matching_runs table (+14 more)

### Community 4 - "Dependensi Frontend Vite"
Cohesion: 0.13
Nodes (20): devDependencies, concurrently@^10.0.3, laravel-vite-plugin@^3.1, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^8.0.0, optionalDependencies, @laravel/multiplex@^0.4.1 (+12 more)

### Community 5 - "Pipeline Collective Matching"
Cohesion: 0.12
Nodes (11): BundleGenerator.php, BundleRanker.php, CandidateFilter.php, CollectiveMatchingService.php, CompatibilityScorer.php, MatchingResultFormatter.php, Procurement Service, Production Material Planner (+3 more)

### Community 6 - "Migrasi Database"
Cohesion: 0.16
Nodes (8): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}()

### Community 7 - "Identitas Logo SERAYA"
Cohesion: 0.18
Nodes (17): Red Batik-Patterned Ribbon 'R' Letterform, Logo Palette: Dusty Teal-Blue, Coral Red, Cream Background, Seraya Logo, Name Concept: Se(rat) + (Da)ya = Seraya, Red Four-Point Star Sparkle Accent, Tagline: Serat dan Daya, Indonesian Textile / Batik Heritage Concept, Light Blue Wave Swoosh Underline (+9 more)

### Community 8 - "Bootstrap Aplikasi Laravel"
Cohesion: 0.33
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 9 - "Script Composer"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 10 - "Susunan Section Landing"
Cohesion: 0.22
Nodes (8): landing.sections.cara-kerja, landing.sections.contoh-kasus, landing.sections.cta, landing.sections.dashboard, landing.sections.fitur, landing.sections.hero, landing.sections.penyedia-dampak, layouts.public

### Community 12 - "Plugin Composer"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

## Ambiguous Edges - Review These
- `Name Concept: Se(rat) + (Da)ya = Seraya` → `Red Four-Point Star Sparkle Accent`  [AMBIGUOUS]
  docs/assets/seraya-logo.webp · relation: conceptually_related_to

## Knowledge Gaps
- **31 isolated node(s):** `layouts.public`, `landing.sections.hero`, `landing.sections.fitur`, `landing.sections.contoh-kasus`, `landing.sections.dashboard` (+26 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 126 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **25 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Circular Impact Tracker` connect `Prototype Landing dan Fitur` to `Layanan Domain dan ERD`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **What connects `layouts.public`, `landing.sections.hero`, `landing.sections.fitur` to the rest of the system?**
  _31 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Prototype Landing dan Fitur` be split into smaller, more focused modules?**
  _Cohesion score 0.062040816326530614 - nodes in this community are weakly interconnected._
- **Why does `SERAYA Platform` connect `Prototype Landing dan Fitur` to `Layanan Domain dan ERD`, `Pipeline Collective Matching`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Konfigurasi Composer` be split into smaller, more focused modules?**
  _Cohesion score 0.0625 - nodes in this community are weakly interconnected._
- **Why does `Collective Fabric Matching` connect `Pipeline Collective Matching` to `Prototype Landing dan Fitur`, `Layanan Domain dan ERD`?**
  _High betweenness centrality (0.027) - this node is a cross-community bridge._

### Low-confidence Hints
_AMBIGUOUS edges — the extractor was unsure. Verify before acting on these._

- **What is the exact relationship between `Name Concept: Se(rat) + (Da)ya = Seraya` and `Red Four-Point Star Sparkle Accent`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._