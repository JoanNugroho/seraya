# Graph Report - sirkula  (2026-12-13)

## Corpus Check
- Corpus is ~5,260 words - fits in a single context window. You may not need a graph.

## Summary
- 59 nodes · 77 edges · 9 communities (6 shown, 3 thin omitted)
- Extraction: 69% EXTRACTED · 31% INFERRED · 0% AMBIGUOUS · INFERRED: 24 edges (avg confidence: 0.87)
- Token cost: 97,138 input · 0 output

## Community Hubs (Navigation)
- Konteks Proyek dan Lomba
- Skema Basis Data
- Layanan Domain dan Fitur Lanjutan
- Pembentukan dan Ranking Paket
- Filter dan Konfirmasi Pengadaan
- Evolusi Konsep Matching
- Ekonomi Sirkular dan SDG 12
- Skor Kompatibilitas
- Output Rekomendasi

## God Nodes (most connected - your core abstractions)
1. `SIRKULA Platform` - 20 edges
2. `Collective Fabric Matching` - 10 edges
3. `Hybrid Laravel MVC + Domain Service Architecture` - 6 edges
4. `CollectiveMatchingService.php` - 6 edges
5. `users table` - 6 edges
6. `material_offers table` - 5 edges
7. `material_needs table` - 5 edges
8. `Collective Matching Engine` - 4 edges
9. `Circular Economy` - 4 edges
10. `Hard Constraint Filtering` - 3 edges

## Surprising Connections (you probably didn't know these)
- `Collective Matching Engine` --implements--> `Collective Fabric Matching`  [INFERRED]
  README.md → README.md  _Bridges community 5 → community 1_
- `Circular Impact Tracker` --conceptually_related_to--> `Circular Economy`  [INFERRED]
  README.md → README.md  _Bridges community 2 → community 6_
- `CollectiveMatchingService.php` --implements--> `Collective Matching Engine`  [INFERRED]
  README.md → README.md  _Bridges community 1 → community 3_
- `CollectiveMatchingService.php` --calls--> `CandidateFilter.php`  [INFERRED]
  README.md → README.md  _Bridges community 3 → community 4_
- `CollectiveMatchingService.php` --calls--> `CompatibilityScorer.php`  [INFERRED]
  README.md → README.md  _Bridges community 3 → community 7_

## Hyperedges (group relationships)
- **Collective Fabric Matching pipeline stages** — readme_data_validation_normalization, readme_hard_constraint_filtering, readme_compatibility_scoring, readme_bundle_generation, readme_bundle_evaluation_ranking, readme_recommendation_output, readme_procurement_confirmation [EXTRACTED 1.00]
- **Matching service component files** — readme_collectivematchingservice, readme_candidatefilter, readme_compatibilityscorer, readme_bundlegenerator, readme_bundleranker, readme_matchingresultformatter [EXTRACTED 1.00]
- **Need-to-impact data lineage** — readme_material_needs, readme_matching_runs, readme_match_bundles, readme_procurement_requests, readme_procurement_request_items, readme_impact_records [INFERRED 0.85]

## Communities (9 total, 3 thin omitted)

### Community 0 - "Konteks Proyek dan Lomba"
Cohesion: 0.12
Nodes (14): FOSTIFEST 2026, Impact Targets and Indicators, JARtim (Universitas Muhammadiyah Surakarta), Ballie & Woods (2015) Circular by design, Nugraha (2020) SILIDAH, UNEP (2025) Transforming the textile industry, Roadmap (Tahap 0-5), Administrator role (+6 more)

### Community 1 - "Skema Basis Data"
Cohesion: 0.23
Nodes (13): Collective Matching Engine, Database ERD, match_bundle_items table, match_bundles table, matching_runs table, material_categories table, material_needs table, material_offers table (+5 more)

### Community 2 - "Layanan Domain dan Fitur Lanjutan"
Cohesion: 0.22
Nodes (8): Circular Impact Tracker, Demand & Impact Analytics, Demand Intelligence Dashboard, impact_records table, Material Catalog Service, Material Marketplace (FR-02), Production Material Planner, Production Planning Service

### Community 3 - "Pembentukan dan Ranking Paket"
Cohesion: 0.40
Nodes (3): BundleGenerator.php, BundleRanker.php, CollectiveMatchingService.php

### Community 4 - "Filter dan Konfirmasi Pengadaan"
Cohesion: 0.40
Nodes (3): CandidateFilter.php, Procurement Confirmation, Procurement Service

### Community 6 - "Ekonomi Sirkular dan SDG 12"
Cohesion: 0.67
Nodes (3): Circular Economy, Bappenas (2024) Peta jalan ekonomi sirkular Indonesia 2025-2045, SDG 12 Responsible Consumption and Production

## Knowledge Gaps
- **17 isolated node(s):** `Demand Intelligence Dashboard`, `Material Marketplace (FR-02)`, `Database ERD`, `Penyedia Material (Provider role)`, `Pengrajin / UMKM Pembeli (Buyer role)` (+12 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 20 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **3 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `SIRKULA Platform` connect `Konteks Proyek dan Lomba` to `Layanan Domain dan Fitur Lanjutan`, `Evolusi Konsep Matching`, `Ekonomi Sirkular dan SDG 12`?**
  _High betweenness centrality (0.545) - this node is a cross-community bridge._
- **Are the 6 inferred relationships involving `CollectiveMatchingService.php` (e.g. with `BundleGenerator.php` and `BundleRanker.php`) actually correct?**
  _`CollectiveMatchingService.php` has 6 INFERRED edges - model-reasoned connections that need verification._
- **What connects `Demand Intelligence Dashboard`, `Material Marketplace (FR-02)`, `Database ERD` to the rest of the system?**
  _17 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Konteks Proyek dan Lomba` be split into smaller, more focused modules?**
  _Cohesion score 0.125 - nodes in this community are weakly interconnected._
- **Why does `Collective Fabric Matching` connect `Evolusi Konsep Matching` to `Konteks Proyek dan Lomba`, `Skema Basis Data`, `Pembentukan dan Ranking Paket`, `Filter dan Konfirmasi Pengadaan`, `Skor Kompatibilitas`, `Output Rekomendasi`?**
  _High betweenness centrality (0.403) - this node is a cross-community bridge._
- **Why does `Collective Matching Engine` connect `Skema Basis Data` to `Layanan Domain dan Fitur Lanjutan`, `Pembentukan dan Ranking Paket`, `Evolusi Konsep Matching`?**
  _High betweenness centrality (0.292) - this node is a cross-community bridge._