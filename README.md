# SIRKULA — Sirkular Kain

> Platform digital pencocokan kain sisa berbasis kebutuhan pengrajin untuk mendukung ekonomi sirkular tekstil.

![Status](https://img.shields.io/badge/status-pra--implementasi-orange)
![Platform](https://img.shields.io/badge/platform-web%20responsif-blue)
![SDG](https://img.shields.io/badge/SDG-12.5-bf8b2e)
![Lomba](https://img.shields.io/badge/Techcomfest%202026-Web%20Application-00C254)

SIRKULA mempertemukan **pemilik kain sisa tekstil layak pakai** (penjahit, konveksi, individu) dengan **pengrajin** yang membutuhkan bahan baku. Pengrajin tidak sekadar melihat daftar kain yang tersedia. Lewat fitur **Smart Fabric Matching**, mereka mendapat rekomendasi berperingkat lengkap dengan skor dan alasan kecocokannya.

Tahap MVP difokuskan di **Surakarta dan sekitarnya**.

---

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Masalah yang Diselesaikan](#masalah-yang-diselesaikan)
- [Pengguna dan Peran](#pengguna-dan-peran)
- [Fitur Utama (MVP)](#fitur-utama-mvp)
- [Smart Fabric Matching](#smart-fabric-matching)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Rancangan Basis Data](#rancangan-basis-data)
- [Tech Stack](#tech-stack)
- [Desain UI/UX](#desain-uiux)
- [Cara Penggunaan](#cara-penggunaan)
- [Instalasi dan Menjalankan Proyek](#instalasi-dan-menjalankan-proyek)
- [Roadmap](#roadmap)
- [Validasi Awal](#validasi-awal)
- [Batasan MVP](#batasan-mvp)
- [Tim](#tim)
- [Referensi](#referensi)

---

## Latar Belakang

UNEP (2025) memperkirakan sekitar **92 juta ton** limbah tekstil dihasilkan setiap tahun secara global. Di Indonesia, sampah kain tercatat sekitar **462 ribu ton** (2,6% dari total timbulan sampah, data dasar 2023), dan baru sekitar 12% yang didaur ulang (Bappenas, 2024).

Banyak kain perca sebenarnya masih bisa diolah menjadi tas, dompet, keset, dan aksesori. Persoalannya, informasi tentang kain yang tersedia dan kebutuhan pengrajin belum terhubung. Wawancara tim pada 27 Oktober 2026 dengan dua penjahit dan satu pengrajin keset rempel menemukan bahwa:

- Sebagian potongan kecil brokat dan satin dibuang karena belum ada pihak yang membutuhkan.
- Pengrajin membutuhkan kain dengan ketebalan dan lebar tertentu, dan produksi harus berhenti ketika pasokan dari pengepul habis.
- Penyaluran kain masih berjalan lewat kontak pribadi, tanpa sarana yang terstruktur.

## Masalah yang Diselesaikan

Keterhubungan informasi antara **penawaran kain sisa layak pakai** dan **kebutuhan spesifik pengrajin** (jenis, ukuran, ketebalan, jumlah, kondisi, ketersediaan) belum optimal. SIRKULA menjawabnya dengan alur berikut:

1. **Penyedia** mengunggah penawaran kain beserta foto, jenis, ukuran, ketebalan, jumlah, kondisi, harga, dan status ketersediaan.
2. **Pengrajin** mengisi spesifikasi material yang dibutuhkan.
3. **Smart Fabric Matching** membandingkan penawaran dengan kebutuhan, lalu menampilkan rekomendasi berperingkat.
4. **Pengrajin** mengajukan permintaan pembelian. Harga akhir serta pengambilan atau pengiriman disepakati langsung dengan penyedia.

## Pengguna dan Peran

| Peran | Label di UI | Kebutuhan Utama |
|---|---|---|
| **Penyedia Material** | "Penjahit" | Mengunggah dan memperbarui penawaran kain, menanggapi permintaan pembelian |
| **Pengrajin (Pembeli)** | "Pengrajin" | Mengisi spesifikasi kebutuhan, melihat rekomendasi, mengajukan pembelian |
| **Administrator** | "Administrator" | Mengelola kategori kain dan meninjau laporan penawaran bermasalah |

## Fitur Utama (MVP)

| ID | Kebutuhan Fungsional | Aktor |
|---|---|---|
| FR-01 | Registrasi, login, logout, dan pengelolaan profil | Semua pengguna |
| FR-02 | CRUD penawaran kain sisa | Penyedia |
| FR-03 | Simpan foto dan atribut kain: kategori, ukuran, ketebalan, jumlah dan satuan, kondisi, harga, lokasi, status | Penyedia |
| FR-04 | CRUD kebutuhan material berdasarkan spesifikasi dan jumlah | Pengrajin |
| FR-05 | Saring penawaran yang tidak memenuhi syarat wajib sebelum diberi skor | Sistem |
| FR-06 | Hitung dan urutkan rekomendasi dengan Hybrid Matching | Sistem |
| FR-07 | Tampilkan skor, atribut yang cocok dan kurang sesuai, serta info stok | Pengrajin |
| FR-08 | Ajukan permintaan pembelian; penyedia menerima atau menolak | Pengrajin, Penyedia |
| FR-09 | Laporkan penawaran yang diduga bermasalah | Semua pengguna |
| FR-10 | Kelola kategori kain dan tindak lanjuti laporan | Administrator |

### Kebutuhan Nonfungsional

| ID | Aspek | Spesifikasi |
|---|---|---|
| NFR-01 | Kemudahan penggunaan | Istilah sederhana, tombol besar, langkah minimal; terbaca baik oleh pengguna usia 40–65 tahun |
| NFR-02 | Responsivitas | Bisa dipakai lewat browser di desktop maupun ponsel |
| NFR-03 | Keamanan | Akses berbasis peran, password di-hash, validasi input dan unggahan berkas |
| NFR-04 | Integritas data | Perubahan jumlah dan status konsisten agar rekomendasi tidak menampilkan kain yang sudah habis |
| NFR-05 | Kinerja | Pencocokan hanya dijalankan pada data yang lolos filter |
| NFR-06 | Kemudahan pemeliharaan | Kode modular dengan pemisahan tanggung jawab |

## Smart Fabric Matching

Inovasi inti SIRKULA. Algoritmanya **Hybrid Matching**, gabungan *Filter-Based Matching* dan *Weighted Matching*, berbasis aturan sehingga mudah dijelaskan dan **tidak memakai Machine Learning**.

### Tahap 1: Filter-Based Matching

Yang diproses hanya penawaran yang **aktif, tersedia, layak pakai, dan berada di wilayah MVP**. Pengrajin menandai setiap kriteria sebagai:

- **"Harus sama"** (wajib): penawaran yang tidak memenuhi langsung gugur.
- **"Boleh mirip"** (preferensi): tidak menggugurkan, tetapi dinilai di tahap skor.

### Tahap 2: Weighted Matching

Penawaran yang lolos filter diberi skor 0–100:

| Atribut | Bobot Awal | Aturan Penilaian (S = 0–100) |
|---|---|---|
| Jenis kain | 30% | 100 jika kategori sama, 0 jika berbeda; tidak dihitung jika pengrajin memilih semua jenis |
| Ketebalan | 30% | 100 jika tingkat sama, 50 jika berdekatan (mis. sedang–tebal), 0 jika lebih jauh |
| Ukuran | 25% | Per dimensi `min(tersedia ÷ dibutuhkan, 1) × 100`; panjang dan lebar dirata-ratakan |
| Jumlah | 15% | Jika satuan sama: `min(tersedia ÷ dibutuhkan, 1) × 100`; jika berbeda tidak dihitung |

```
Skor = 0,30 × S_jenis + 0,30 × S_ketebalan + 0,25 × S_ukuran + 0,15 × S_jumlah
```

- Jika suatu atribut tidak diisi atau satuannya tidak bisa dibandingkan, bobot **dinormalisasi ulang** agar total bobot atribut yang dinilai tetap 100%.
- **Harga tidak masuk skor**, hanya ditampilkan sebagai informasi.
- Hasil diurutkan dari skor tertinggi dan disimpan sebagai *snapshot* di tabel `match_results`.

**Contoh:** kebutuhan "jeans, tebal, 5 kg"

| Penawaran | Skor | Keterangan |
|---|---|---|
| Jeans tebal 5 kg | 100 | Semua atribut sesuai |
| Jeans tebal 3 kg | 91 | Ukuran dan jumlah belum sepenuhnya terpenuhi |
| Jeans sedang 5 kg | 85 | Ketebalan berdekatan |
| Kanvas | — | Tidak ditampilkan karena jenis ditandai "Harus sama" |

> Bobot di atas masih rancangan awal dan akan diuji serta disesuaikan pada tahap validasi. Skor adalah alat bantu pemeringkatan, bukan jaminan kecocokan untuk produksi.

## Arsitektur Sistem

SIRKULA dirancang sebagai aplikasi web **tiga lapis** dengan pola **MVC**:

```
┌──────────────────────────────────────────────────────────┐
│ Presentation Layer   Browser · Template view · CSS       │
├──────────────────────────────────────────────────────────┤
│ Application Layer    Route · Controller · Model ·        │
│                      Middleware · Validation · Service   │
│   └─ Matching Service  filter → skor → ranking → alasan  │
├──────────────────────────────────────────────────────────┤
│ Data Layer           Database relasional · file gambar   │
└──────────────────────────────────────────────────────────┘
```

**Alur umum:** browser mengirim request → autentikasi, hak akses, dan validasi → controller memanggil model atau service → Hybrid Matching dijalankan saat pengrajin meminta rekomendasi (input → filter → skor berbobot → ranking → snapshot ke `match_results`) → data dibaca/disimpan di database → hasil dikirim ke antarmuka.

## Rancangan Basis Data

```mermaid
erDiagram
    users ||--o{ fabric_offers : "menawarkan (provider)"
    users ||--o{ material_needs : "membutuhkan (artisan)"
    users ||--o{ purchase_requests : "mengajukan (buyer)"
    users ||--o{ reports : "melaporkan / meninjau"
    fabric_categories ||--o{ fabric_offers : ""
    fabric_categories |o--o{ material_needs : "nullable = semua jenis"
    fabric_offers ||--o{ fabric_offer_images : ""
    fabric_offers ||--o{ match_results : ""
    material_needs ||--o{ match_results : ""
    fabric_offers ||--o{ purchase_requests : ""
    fabric_offers ||--o{ reports : ""

    users {
        bigint id PK
        string name
        string email
        string password
        enum role
        string phone
        string location
    }
    fabric_categories {
        bigint id PK
        string name
        text description
    }
    fabric_offers {
        bigint id PK
        bigint provider_id FK
        bigint category_id FK
        string title
        text description
        enum thickness
        decimal length
        decimal width
        decimal quantity
        string unit
        string condition
        decimal price
        enum status
    }
    fabric_offer_images {
        bigint id PK
        bigint offer_id FK
        string file_path
    }
    material_needs {
        bigint id PK
        bigint artisan_id FK
        bigint category_id FK "nullable"
        enum thickness
        decimal min_length
        decimal min_width
        decimal quantity
        string unit
        json criteria
    }
    match_results {
        bigint id PK
        bigint need_id FK
        bigint offer_id FK
        decimal score
        json score_details
        string matching_run_id
        timestamp created_at
    }
    purchase_requests {
        bigint id PK
        bigint offer_id FK
        bigint buyer_id FK
        decimal requested_quantity
        string unit
        text note
        enum status
    }
    reports {
        bigint id PK
        bigint reporter_id FK
        bigint offer_id FK
        string reason
        text description
        enum status
        bigint reviewed_by FK
    }
```

Snapshot di `match_results` memungkinkan pengrajin melihat kembali rekomendasi sebelumnya. Jika penawaran, stok, atau kebutuhan berubah, pencocokan dijalankan ulang; snapshot lama menjadi riwayat, bukan status stok terkini.

## Tech Stack

> **Framework final masih menyusul.** Bagian ini akan diperbarui setelah tim menetapkan stack implementasi.

| Lapisan | Pilihan | Status |
|---|---|---|
| Backend | _Menyusul_ (rencana di proposal: PHP + Laravel) | Belum ditetapkan |
| Frontend | _Menyusul_ (rencana di proposal: Blade + Tailwind CSS) | Belum ditetapkan |
| Database | Database relasional (rencana di proposal: MySQL) | Belum ditetapkan |
| Algoritma | Hybrid Matching (logika internal, tanpa ML/API eksternal) | Dirancang, belum dikodekan |
| Desain UI/UX | Figma | Digunakan |
| Version control | Git + GitHub | Digunakan |

## Desain UI/UX

Prototype interaktif sudah dibuat di Figma untuk **desktop (1440 px)** dan **mobile (390 px)**: halaman utama, masuk, dashboard tiga peran, tambah kain, permintaan, form kebutuhan, rekomendasi, detail, kategori, dan laporan.

🔗 **[Buka prototype Figma](https://www.figma.com/proto/RdzqK0vbvejN9cmPWPoOln/Untitled?page-id=1%3A2&node-id=1-4738&p=f&viewport=105%2C-167%2C0.03&t=cSMhtZga4TZKTMHT-1&scaling=min-zoom&content-scaling=fixed&starting-point-node-id=1%3A4738&show-proto-sidebar=1)**

Pedoman desain (aksesibel untuk pengguna usia 40–65 tahun):

| Elemen | Nilai |
|---|---|
| Font | Tahoma, judul 28–32 px, teks 18 px |
| Warna | `#002D00` · `#007300` · `#00C254` |
| Tombol | Tinggi minimal 48 px, kontras tinggi |
| Aksesibilitas | Pengaturan ukuran huruf (A−/A+) dan fitur "Bacakan" |

## Cara Penggunaan

Di halaman utama, pengguna memilih **"Masuk sebagai Penjahit"** atau **"Masuk sebagai Pengrajin"**. Administrator masuk lewat tautan khusus.

<details>
<summary><b>Penyedia Material (Penjahit)</b></summary>

1. Masuk dengan nomor HP dan PIN, lalu pilih **"Tambah kain sisa"**.
2. Ikuti 4 langkah: foto kain → jenis dan ketebalan → ukuran, jumlah, satuan → periksa ringkasan, harga, lokasi, lalu simpan.
3. Di **"Kain saya"**, perbarui informasi atau status stok (Tersedia/Habis).
4. Di **"Permintaan"**, periksa permintaan pengrajin, lalu pilih **Terima** atau **Tolak**.

</details>

<details>
<summary><b>Pengrajin</b></summary>

1. Masuk, pilih **"Cari kain"**, lalu isi jenis, ketebalan, ukuran, jumlah, dan satuan.
2. Tandai tiap kriteria sebagai **"Harus sama"** atau **"Boleh mirip"**, lalu tekan **"Cari Kain"**.
3. Tinjau rekomendasi beserta skor dan rincian kecocokan per atribut.
4. Pilih **"Lihat Detail"**, lalu **"Ajukan Pembelian"** dan pantau statusnya.

</details>

<details>
<summary><b>Administrator</b></summary>

1. Masuk ke dashboard Administrator.
2. Buka **"Kategori"** untuk menambah, mengubah, atau menonaktifkan kategori kain.
3. Buka **"Laporan"** untuk memeriksa laporan, mencatat tindak lanjut, dan memperbarui status.

</details>

## Instalasi dan Menjalankan Proyek

> Panduan instalasi akan ditambahkan setelah framework ditetapkan dan kode awal diunggah.

```bash
git clone https://github.com/JoanNugroho/sirkula.git
cd sirkula
# langkah instalasi menyusul
```

## Roadmap

- [x] **Tahap 0 · Persiapan**: wawancara awal, analisis kebutuhan, arsitektur, ERD, rancangan Hybrid Matching, prototype UI/UX
- [x] Usability test awal prototype (SUS rata-rata 77,5)
- [ ] Penetapan framework dan setup proyek
- [ ] **Tahap 1 · Pembangunan MVP**
  - [ ] Iterasi 1: autentikasi, role, dan penawaran kain
  - [ ] Iterasi 2: kebutuhan pengrajin dan Smart Fabric Matching
  - [ ] Iterasi 3: permintaan pembelian dan fitur administrator
  - [ ] Panduan singkat saat pertama membuka aplikasi dan penanda permintaan baru di dashboard
- [ ] **Tahap 2 · Pengujian teknis**: fungsional, algoritma, integrasi, usability lanjutan (target SUS ≥ 80)
- [ ] **Tahap 3 · Penerapan awal** terbatas di Surakarta
- [ ] **Tahap 4 · Pengembangan lanjutan**: kualitas data, kriteria matching, notifikasi

Metodologi: **Agile, Iterative-Incremental**.

## Validasi Awal

| Metode | Responden | Hasil |
|---|---|---|
| Wawancara (27 Okt 2026) | 2 penjahit, 1 pengrajin keset rempel | Masalah didukung secara awal; responden menanggapi ide platform dengan positif |
| Usability test SUS (7–8 Nov 2026) | 2 penjahit, 1 pengrajin | Skor 75, 80, 77,5, **rata-rata 77,5** (di atas acuan 68) |

### Target Uji Coba MVP (3 bulan pertama)

| Indikator | Target |
|---|---|
| Penawaran kain tercatat | ≥ 20 penawaran |
| Pengguna aktif | ≥ 10 penyedia dan ≥ 5 pengrajin |
| Relevansi rekomendasi | ≥ 70% dinilai sesuai |
| Realisasi permintaan | ≥ 30% permintaan disetujui berakhir serah terima |
| Kain tersalurkan | ≥ 10 serah terima terkonfirmasi |
| Kemudahan penggunaan | Rata-rata SUS ≥ 80 |

## Batasan MVP

- Aplikasi **web responsif**, bukan aplikasi native Android/iOS/desktop.
- **Tidak** ada pembayaran digital, layanan kurir, pelacakan pengiriman, atau logistik. Harga akhir dan serah terima disepakati langsung oleh penyedia dan pembeli.
- **Tidak** memeriksa mutu kain secara fisik. Kebenaran informasi kain menjadi tanggung jawab penyedia.
- SIRKULA tidak membeli, menyimpan, atau menjual kain atas nama sendiri; platform hanya menjadi penghubung.

## Tim

**JARtim**, Universitas Muhammadiyah Surakarta

| Anggota | Peran |
|---|---|
| Raisya Salma | Koordinasi dan analisis kebutuhan, dokumentasi, pengujian |
| Adnan Mutazim | UI/UX dan implementasi antarmuka |
| Joan Nugroho | Backend, basis data, dan implementasi Smart Fabric Matching |

**Kompetisi:** Techcomfest 2026, kategori Web Application<br>
**Subtema:** Lingkungan, Perubahan Iklim & Keberlanjutan<br>
**Fokus SDG:** SDG 12 (Responsible Consumption and Production), Target 12.5

## Referensi

- Adeputri, Q. Z., & Widjajani, S. (2025). *Jurnal Gerakan Mengabdi Untuk Negeri, 3*(1), 1–8. https://doi.org/10.37729/gemari.v3i1.5746
- Alimin, N. N., Murni, E. S., & Cahyani, D. (2023). *Adi Widya: Jurnal Pengabdian Masyarakat, 7*(2), 298–311. https://doi.org/10.33061/awpm.v7i2.8143
- Atabay, E., et al. (2026). *Sustainability, 18*(10), 5077. https://doi.org/10.3390/su18105077
- Ballie, J., & Woods, M. (2015). Circular by design. *Unmaking Waste 2015*, 489–497. https://radar.gsa.ac.uk/4379/
- Kementerian PPN/Bappenas. (2024). *Peta jalan dan rencana aksi nasional ekonomi sirkular Indonesia 2025–2045.* https://lcdi-indonesia.id/ranes-2025-2045/
- Nugraha, Y. I. A. (2020). Sistem Informasi Limbah Menjadi Berkah (SILIDAH). UNIMMA Press.
- Rahadjeng, E. R., Latifah, S. W., & Andharini, S. N. (2015). *Jurnal Dedikasi, 12*, 26–31. https://doi.org/10.22219/dedikasi.v12i0.2479
- Ramadhani, N. L., Nurcahyo, S. A., & Kristanti. (2024). *Jurnal Bakti Humaniora, 4*(2), 68–77. https://doi.org/10.35473/jbh.v4i2.3554
- United Nations. (n.d.). *Goal 12.* https://sdgs.un.org/goals/goal12
- UNEP. (2025). *Transforming the textile industry.* https://wedocs.unep.org/handle/20.500.11822/48707

---

<p align="center">Dibuat oleh <b>JARtim</b> untuk Techcomfest 2026 🌱</p>
