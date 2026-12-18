<p align="center">
  <img src="docs/assets/seraya-logo.webp" alt="Logo SERAYA — Serat dan Daya" width="560">
</p>

<h1 align="center">SERAYA.</h1>

<h3 align="center">Every Fiber Holds Potential.</h3>

<p align="center"><i>Every material has a story. Every resource has a purpose.</i></p>

<p align="center"><b>Intelligent Circular Supply Chain for Creative SMEs</b></p>

> Platform digital untuk membantu UMKM kreatif merencanakan dan mengoptimalkan pengadaan bahan baku tekstil melalui pencocokan kebutuhan dan penggabungan pasokan dari beberapa penyedia.

**Status:** Pengembangan MVP (backend inti selesai; antarmuka aplikasi sudah didesain ulang untuk layout dan komponen, autentikasi, penyedia, katalog, kebutuhan, dan hasil Collective Fabric Matching; halaman pengadaan dan admin masih dalam pengerjaan)  
**Platform:** Web responsif  
**Fokus:** UMKM kreatif  
**SDG:** 8 (utama) dan 12 (pendukung)  
**Target:** Techcomfest 2027

**SERAYA** adalah platform pengadaan material tekstil yang menghubungkan penjahit, konveksi, pemilik stok kain, pengrajin, dan UMKM kreatif. Platform ini membantu pengguna menemukan material yang sesuai dengan kebutuhan produksi, termasuk ketika jumlah yang dibutuhkan tidak tersedia dari satu penyedia.

Melalui **Collective Fabric Matching**, SERAYA menganalisis beberapa penawaran yang kompatibel dan menyusun alternatif paket pasokan. Pengguna dapat membandingkan kecocokan material, jumlah yang dapat dipenuhi, estimasi biaya, dan penyedia yang terlibat sebelum mengajukan permintaan.

SERAYA dirancang sebagai platform yang mendukung:
- **Pemberdayaan ekonomi UMKM:** membantu pengrajin memperoleh akses bahan baku.
- **Efisiensi pengadaan:** menyederhanakan pencarian dan penggabungan pasokan.
- **Ekonomi sirkular:** mendorong pemanfaatan kembali material tekstil yang masih layak digunakan.

Tahap uji coba awal direncanakan berfokus di **Surakarta dan sekitarnya**.

## Coba Demo

Versi live SERAYA bisa dicoba di **https://seraya-eight.vercel.app/**. Gunakan akun berikut untuk masuk sesuai peran.

| Peran | Email | Isi akun |
|---|---|---|
| Administrator | `admin@contoh.seraya.test` | Kelola pengguna, kategori, laporan, dan analitik |
| Pengrajin / UMKM | `pengrajin@contoh.seraya.test` | Kebutuhan 10 kg jeans tebal, rencana produksi, hasil Collective Fabric Matching |
| Penyedia A | `penyedia.a@contoh.seraya.test` | Penawaran 4 kg jeans tebal |
| Penyedia B | `penyedia.b@contoh.seraya.test` | Penawaran 3 kg jeans tebal |
| Penyedia C | `penyedia.c@contoh.seraya.test` | Penawaran 5 kg jeans tebal |
| Penyedia D | `penyedia.d@contoh.seraya.test` | Penawaran 10 kg katun tipis |

**Password:** tercantum di dokumen pendaftaran Techcomfest 2027 yang diterima juri. Password sengaja tidak ditulis di sini karena repository ini publik.

Semua akun, penawaran, dan kebutuhan di atas adalah **Data contoh** dari contoh kasus README, bukan data pengguna sungguhan.

## Filosofi SERAYA

**SERAT + DAYA**

- **Serat:** merepresentasikan material tekstil sebagai sumber daya.
- **Daya:** menggambarkan potensi, nilai ekonomi, dan kemampuan untuk menciptakan sesuatu yang baru.

SERAYA membawa filosofi bahwa setiap material memiliki potensi untuk menghasilkan nilai dan peluang baru.

---

## Daftar Isi

- [Coba Demo](#coba-demo)
- [Latar Belakang](#latar-belakang)
- [Masalah yang Diselesaikan](#masalah-yang-diselesaikan)
- [Solusi dan Nilai Utama](#solusi-dan-nilai-utama)
- [Pengguna dan Peran](#pengguna-dan-peran)
- [Alur Kerja Platform](#alur-kerja-platform)
- [Fitur Utama](#fitur-utama)
- [Collective Fabric Matching](#collective-fabric-matching)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Struktur Folder Proyek](#struktur-folder-proyek)
- [Rancangan Basis Data](#rancangan-basis-data)
- [Tech Stack](#tech-stack)
- [Desain UI/UX](#desain-uiux)
- [Cara Penggunaan](#cara-penggunaan)
- [Instalasi dan Menjalankan Proyek](#instalasi-dan-menjalankan-proyek)
- [Roadmap](#roadmap)
- [Validasi dan Pengujian](#validasi-dan-pengujian)
- [Batasan MVP](#batasan-mvp)
- [Target Dampak dan Indikator](#target-dampak-dan-indikator)
- [Catatan Kelayakan Kompetisi](#catatan-kelayakan-kompetisi)
- [Tim](#tim)
- [Referensi](#referensi)

---

## Latar Belakang

UMKM kreatif yang memproduksi tas, dompet, aksesori, keset, dan produk tekstil lainnya membutuhkan bahan baku dengan karakteristik tertentu. Di sisi lain, penjahit, konveksi, dan pemilik stok material dapat memiliki kain sisa atau stok berlebih yang masih layak dimanfaatkan.

Masalahnya bukan hanya ketersediaan material, tetapi juga ketersebaran informasi dan ketidaksesuaian jumlah pasokan. Pengrajin mungkin membutuhkan jumlah material yang lebih besar daripada stok yang dimiliki satu penyedia, sementara beberapa penyedia di lokasi berbeda hanya mempunyai stok dalam jumlah kecil.

Riset awal tim pada 27 Oktober 2026 melalui wawancara dengan dua penjahit dan satu pengrajin keset rempel menemukan beberapa persoalan:
- Sebagian potongan kain masih layak pakai belum tersalurkan karena belum ditemukan pihak yang membutuhkannya.
- Pengrajin membutuhkan material dengan spesifikasi seperti jenis, ketebalan, dan ukuran tertentu.
- Pasokan bahan baku dapat terhenti ketika stok dari sumber langganan habis.
- Informasi penawaran dan kebutuhan masih banyak disampaikan melalui kontak pribadi.

Temuan tersebut menjadi dasar awal pengembangan SERAYA. Konsep baru perlu divalidasi kembali dengan calon pengguna, khususnya untuk memastikan kebutuhan penggabungan pasokan dari beberapa penyedia memang terjadi dan bernilai bagi UMKM.

## Masalah yang Diselesaikan

SERAYA berangkat dari empat masalah utama:

1. **Informasi pasokan tersebar.** Pengrajin kesulitan mengetahui material yang tersedia dari berbagai penyedia.
2. **Jumlah stok tidak selalu mencukupi.** Satu penyedia mungkin tidak memiliki seluruh jumlah material yang dibutuhkan.
3. **Pencarian material membutuhkan waktu.** Pengrajin harus membandingkan spesifikasi dan ketersediaan secara manual.
4. **Penyedia tidak selalu mengetahui kebutuhan pasar.** Penjahit atau konveksi dapat memiliki stok yang belum tersalurkan tanpa mengetahui siapa yang membutuhkannya.

SERAYA membantu menghubungkan data penawaran dan kebutuhan, menganalisis kecocokan material, serta menyusun rekomendasi pengadaan dari satu atau beberapa penyedia.

## Solusi dan Nilai Utama

SERAYA bukan hanya katalog atau marketplace kain. SERAYA dirancang sebagai **intelligent material procurement platform** dengan tiga nilai utama:

| Nilai | Penjelasan |
|---|---|
| **Economic Empowerment** | Membantu pengrajin dan UMKM kreatif menemukan akses bahan baku yang sesuai. |
| **Smart Procurement** | Membantu membandingkan dan menggabungkan pasokan dari beberapa penyedia berdasarkan kebutuhan. |
| **Circular Economy** | Membuka peluang pemanfaatan kembali material tekstil yang masih layak digunakan. |

**Subtema yang dituju:** Economy & Digital Empowerment (UMKM/Ekonomi Kreatif).

**Fokus SDG:** SDG 8 — Decent Work and Economic Growth.  
**SDG pendukung:** SDG 12 — Responsible Consumption and Production.

## Pengguna dan Peran

| Peran | Label di UI | Kebutuhan Utama |
|---|---|---|
| **Penyedia Material** | "Penyedia" | Mengunggah dan memperbarui stok material, melihat kebutuhan pasar, serta menanggapi permintaan pengadaan. |
| **Pengrajin / UMKM Pembeli** | "Pengrajin" atau "UMKM" | Merencanakan kebutuhan produksi, mencari material, membandingkan paket pasokan, dan mengajukan permintaan. |
| **Administrator** | "Administrator" | Mengelola kategori, pengguna, laporan, dan pemantauan aktivitas platform. |

## Alur Kerja Platform

Alur utama SERAYA dirancang sebagai berikut:

```mermaid
flowchart TD
    A["Penyedia mengunggah material"] --> C["Katalog material"]
    B["Pengrajin memasukkan kebutuhan"] --> D["Validasi kebutuhan"]
    C --> E["Collective Fabric Matching"]
    D --> E
    E --> F["Penyaringan material wajib"]
    F --> G["Analisis kecocokan dan kombinasi stok"]
    G --> H["Paket rekomendasi pasokan"]
    H --> I["Pengrajin memilih paket"]
    I --> J["Permintaan dikirim ke penyedia terkait"]
    J --> K["Penyedia menerima / menolak"]
    K --> L["Konfirmasi jumlah dan ketersediaan"]
    L --> M["Serah terima diatur pengguna"]
    M --> N["Konfirmasi material diterima / dimanfaatkan"]
    N --> O["Circular Impact Tracker"]
```

1. Penyedia mengunggah penawaran material beserta atribut dan stok.
2. Pengrajin memasukkan kebutuhan material secara langsung atau melalui Production Material Planner.
3. Sistem memfilter material yang tidak memenuhi persyaratan wajib.
4. Collective Fabric Matching mencari penawaran tunggal maupun kombinasi beberapa penawaran yang kompatibel.
5. Sistem menampilkan paket rekomendasi beserta rincian penyedia, jumlah, skor, dan estimasi biaya.
6. Pengrajin memilih paket dan mengirim permintaan kepada penyedia yang terlibat.
7. Penyedia mengonfirmasi atau menolak permintaan. Ketersediaan stok diperiksa kembali sebelum permintaan disepakati.
8. Setelah serah terima dan pemanfaatan material dikonfirmasi, data dapat dicatat pada Circular Impact Tracker.

---

## Fitur Utama

Fitur dibagi menjadi **MVP (prioritas implementasi)** dan **pengembangan lanjutan** agar tim dapat memusatkan upaya pada alur inti terlebih dahulu.

### MVP — Fitur Prioritas

| ID | Fitur | Deskripsi | Aktor |
|---|---|---|---|
| FR-01 | Autentikasi dan profil | Registrasi, login, logout, profil, dan hak akses berbasis peran. | Semua pengguna |
| FR-02 | Material Marketplace | Melihat, mencari, dan memfilter penawaran material. | Semua pengguna |
| FR-03 | Manajemen penawaran | CRUD penawaran, foto, kategori, ukuran, ketebalan, kondisi, jumlah, satuan, harga, lokasi, dan status stok. | Penyedia |
| FR-04 | Kebutuhan material | Membuat kebutuhan berdasarkan jenis, spesifikasi, jumlah, satuan, dan kriteria wajib/preferensi. | Pengrajin |
| FR-05 | Collective Fabric Matching | Menemukan penawaran tunggal atau kombinasi penawaran yang kompatibel untuk memenuhi kebutuhan. | Sistem |
| FR-06 | Rekomendasi paket | Menampilkan rincian sumber pasokan, jumlah yang dialokasikan, kecocokan, estimasi biaya, dan alasan rekomendasi. | Pengrajin |
| FR-07 | Permintaan pengadaan | Mengirim permintaan ke satu atau beberapa penyedia dan memantau status respons. | Pengrajin, Penyedia |
| FR-08 | Validasi stok | Memeriksa kembali ketersediaan dan memperbarui stok secara konsisten ketika permintaan dikonfirmasi. | Sistem |
| FR-09 | Pelaporan | Melaporkan penawaran atau aktivitas yang bermasalah. | Semua pengguna |
| FR-10 | Administrasi | Mengelola kategori, pengguna, dan tindak lanjut laporan. | Administrator |

### Pengembangan Lanjutan

| Fitur | Deskripsi | Prioritas | Status |
|---|---|---|---|
| **Production Material Planner** | Membantu pengrajin menghitung kebutuhan material berdasarkan rencana produk, jumlah produksi, dan standar pemakaian yang dimasukkan pengguna. | P1 | Sudah dibangun dan diuji otomatis (`/pengrajin/rencana`). |
| **Demand Intelligence Dashboard** | Merangkum permintaan material, kebutuhan yang belum terpenuhi, dan kategori yang sering dicari berdasarkan data di platform. | P1 | Sudah dibangun dan diuji otomatis (`/penyedia/kebutuhan-pasar`, `/admin/analitik`). Berupa ringkasan data platform, bukan prediksi. |
| **Circular Impact Tracker** | Mencatat material yang telah diserahterimakan dan, jika dikonfirmasi, benar-benar dimanfaatkan kembali. | P1 | Sudah dibangun dan diuji otomatis (`/pengrajin/dampak`, `/penyedia/dampak`). Hanya menghitung konfirmasi pembeli. |
| Notifikasi | Memberi informasi tentang respons penyedia, perubahan status, dan permintaan baru. | P2 | Sudah dibangun dan diuji otomatis (`/notifikasi`). |

### Kebutuhan Nonfungsional

| ID | Aspek | Spesifikasi |
|---|---|---|
| NFR-01 | Kemudahan penggunaan | Bahasa sederhana, alur ringkas, tombol mudah dikenali, dan formulir tidak membebani pengguna. |
| NFR-02 | Responsivitas | Dapat digunakan melalui browser desktop, tablet, dan ponsel. |
| NFR-03 | Aksesibilitas | Tipografi terbaca, kontras memadai, target sentuh yang nyaman, serta navigasi konsisten. |
| NFR-04 | Keamanan | Password di-hash, validasi input, validasi unggahan, proteksi akses berbasis peran, dan pembatasan akses data. |
| NFR-05 | Integritas stok | Ketersediaan material diperiksa kembali saat permintaan dikonfirmasi untuk mencegah stok teralokasi melebihi jumlah tersedia. |
| NFR-06 | Konsistensi satuan | Perbandingan jumlah hanya dilakukan pada satuan yang sama atau melalui konversi yang memiliki dasar data yang valid. |
| NFR-07 | Kinerja | Proses matching membatasi kandidat melalui filter sebelum menyusun kombinasi pasokan. |
| NFR-08 | Kemudahan pemeliharaan | Kode modular dan pemisahan tanggung jawab antara katalog, matching, pengadaan, analitik, dan dampak. |

---

## Collective Fabric Matching

**Collective Fabric Matching** adalah inovasi inti SERAYA. Sistem ini mencari kombinasi penawaran dari beberapa penyedia agar kebutuhan pengrajin dapat dipenuhi tanpa mengabaikan kesesuaian material.

Berbeda dari pencocokan satu penawaran dengan satu kebutuhan, sistem mengevaluasi **paket pasokan** yang dapat terdiri dari satu atau beberapa penyedia.

### Contoh Kasus

Pengrajin membutuhkan 10 kg kain jeans tebal. Data penawaran yang tersedia:

| Penyedia | Material | Stok tersedia |
|---|---|---:|
| A | Jeans tebal | 4 kg |
| B | Jeans tebal | 3 kg |
| C | Jeans tebal | 5 kg |
| D | Katun tipis | 10 kg |

Sistem tidak memilih Penyedia D karena jenis materialnya tidak sesuai. Sistem dapat menyusun paket dari A, B, dan sebagian stok C untuk memenuhi kebutuhan 10 kg, dengan asumsi atribut lain seperti kondisi, ukuran, dan karakteristik material juga memenuhi kriteria pengrajin.

### Tahapan Algoritma

#### 1. Validasi dan normalisasi data

Sistem memeriksa kelengkapan atribut, format angka, status penawaran, stok tersedia, dan satuan kuantitas.

Satuan seperti kilogram dan meter tidak boleh dibandingkan atau dijumlahkan secara langsung tanpa data konversi yang sah. Jika konversi tidak tersedia, sistem hanya menggabungkan penawaran dengan satuan yang sebanding.

#### 2. Hard Constraint Filtering

Sistem mengeluarkan penawaran yang tidak memenuhi persyaratan wajib, misalnya:
- Kategori atau jenis material wajib.
- Kondisi minimum material.
- Ketebalan yang harus sama.
- Dimensi minimum.
- Warna atau pola yang harus seragam, jika dipersyaratkan.
- Status stok aktif dan tersedia.

Kriteria wajib tidak boleh dikompensasi oleh skor tinggi pada atribut lain.

#### 3. Compatibility Scoring

Penawaran yang lolos filter dinilai berdasarkan atribut preferensi, misalnya:
- Kemiripan jenis material.
- Kedekatan ketebalan.
- Kesesuaian dimensi.
- Kondisi material.
- Warna atau pola, jika relevan.

Skor menjelaskan tingkat kesesuaian setiap penawaran. Bobot dan aturan penilaian perlu diuji bersama pengguna; bobot dari rancangan Smart Fabric Matching versi sebelumnya tidak otomatis berlaku untuk versi kolektif.

#### 4. Bundle Generation

Sistem membentuk kandidat paket dari penawaran yang kompatibel. Setiap paket berisi:
- Daftar penyedia.
- Jumlah material yang dialokasikan dari setiap penyedia.
- Total kuantitas paket.
- Sisa stok setelah alokasi.
- Status pemenuhan kebutuhan.

Sistem harus menghindari kombinasi material yang tidak dapat digunakan bersama. Contohnya, jika produk membutuhkan warna yang seragam, material dengan warna berbeda tidak boleh digabung hanya karena jenis dan ketebalannya sama.

#### 5. Bundle Evaluation and Ranking

Paket dinilai berdasarkan beberapa dimensi:

| Dimensi | Tujuan |
|---|---|
| Kecocokan material | Memastikan karakteristik material sesuai kebutuhan. |
| Pemenuhan kuantitas | Mengukur seberapa banyak kebutuhan yang dapat dipenuhi. |
| Estimasi biaya | Membandingkan total biaya dari penyedia yang terlibat. |
| Efisiensi lokasi | Membantu mempertimbangkan jarak atau area penyedia. |
| Kompleksitas pasokan | Menghindari terlalu banyak penyedia jika ada paket yang lebih sederhana dengan kualitas setara. |

Bobot akhir tiap dimensi merupakan **parameter rancangan** yang perlu ditetapkan dan diuji. Sistem harus menampilkan alasan pemeringkatan agar hasilnya dapat dipahami pengguna.

#### 6. Recommendation Output

Hasil ditampilkan sebagai beberapa alternatif paket. Setiap paket menyertakan:
- Persentase atau status pemenuhan kebutuhan.
- Rincian jumlah dari setiap penyedia.
- Skor kecocokan dan penjelasannya.
- Estimasi biaya total jika harga tersedia.
- Informasi lokasi dan jumlah penyedia.
- Peringatan jika kebutuhan hanya terpenuhi sebagian.

Jika tidak ada paket yang memenuhi seluruh kebutuhan, sistem dapat menampilkan opsi pemenuhan sebagian secara jelas atau menyatakan bahwa belum ada kombinasi yang layak.

#### 7. Procurement Confirmation

Setelah pengguna memilih paket:
- Permintaan dibuat untuk penyedia yang terlibat.
- Setiap penyedia dapat menerima atau menolak bagiannya.
- Sistem memeriksa kembali stok sebelum konfirmasi.
- Jika sebagian penyedia menolak, sistem dapat menjalankan pencocokan ulang untuk mencari pengganti.
- Perubahan stok dan status permintaan harus dilakukan secara konsisten agar tidak terjadi alokasi berlebih.

### Parameter Implementasi Awal

Versi MVP sudah mengimplementasikan tahapan di atas di `app/Services/Matching/`. Semua angka disimpan di `config/matching.php` agar mudah diuji ulang bersama pengguna. Rumus lengkapnya ada di [`docs/superpowers/plans/2026-12-13-tahap-4-matching.md`](docs/superpowers/plans/2026-12-13-tahap-4-matching.md).

| Komponen | Aturan awal |
|---|---|
| Filter wajib | Penawaran aktif, stok > 0, satuan sama, akun penyedia aktif, dan semua atribut yang ditandai wajib terpenuhi. |
| Skor penawaran (0–100) | Jenis 30, ketebalan 25, dimensi 20, kondisi 15, warna/pola 10. Atribut yang tidak diisi dikeluarkan, lalu bobot dinormalisasi ulang. |
| Nilai atribut | Jenis sama 100; ketebalan sama 100, berdekatan 50; dimensi `min(tersedia / dibutuhkan, 1) × 100`; kondisi memenuhi 100, satu tingkat di bawah 50; warna/pola cocok 100. |
| Pembentukan paket | Heuristik greedy dengan beberapa urutan (kecocokan, jumlah penyedia, biaya, lokasi) dan variasi, bukan mencoba semua kombinasi. Maksimal 4 penyedia dan 3 alternatif berbeda per hasil. Alokasi tidak pernah melebihi stok. |
| Ranking paket | Kecocokan 40, pemenuhan jumlah 35, biaya 10, lokasi 10, jumlah penyedia 5. |
| Penjelasan | Setiap paket menyimpan parameter, rincian skor, alasan, dan peringatan pemenuhan sebagian. |

Bobot di atas adalah angka awal tim dan belum divalidasi dengan pengguna.

> Collective Fabric Matching adalah rancangan algoritma optimasi berbasis aturan. Fitur ini tidak diklaim menggunakan Machine Learning atau AI generatif. Keberhasilan dan kualitas rekomendasi harus dibuktikan melalui pengujian dengan skenario data yang terukur.

---

## Arsitektur Sistem

SERAYA dirancang sebagai aplikasi web dengan pola **Model–View–Controller (MVC)** dan service layer untuk memisahkan logika bisnis.

```mermaid
flowchart TB
    U["Pengguna: Penyedia / Pengrajin / Admin"]
    V["Presentation Layer<br/>Responsive Web UI"]
    C["Application Layer<br/>Routes · Controllers · Middleware · Validation"]
    S["Domain Services"]
    M["Material Catalog Service"]
    P["Production Planning Service"]
    E["Collective Matching Engine"]
    R["Procurement Service"]
    D["Demand & Impact Analytics"]
    DB[("Relational Database")]
    FS[("Image / File Storage")]

    U --> V --> C --> S
    S --> M
    S --> P
    S --> E
    S --> R
    S --> D
    M --> DB
    P --> DB
    E --> DB
    R --> DB
    D --> DB
    M --> FS
```

### Tanggung Jawab Modul

| Modul | Tanggung Jawab |
|---|---|
| Material Catalog Service | Mengelola penawaran, kategori, atribut, gambar, dan ketersediaan material. |
| Production Planning Service | Mengelola rencana produksi dan kebutuhan material yang dihitung dari input pengguna. |
| Collective Matching Engine | Memfilter penawaran, menghitung kompatibilitas, membentuk paket, dan mengurutkan rekomendasi. |
| Procurement Service | Mengelola permintaan ke beberapa penyedia, respons, konfirmasi, dan perubahan stok. |
| Demand Intelligence | Mengolah ringkasan permintaan berdasarkan data yang tercatat di platform. |
| Circular Impact Analytics | Mencatat serah terima dan pemanfaatan kembali material yang telah dikonfirmasi. |


## Struktur Folder Proyek

SERAYA menggunakan pendekatan **Hybrid Laravel MVC + Domain Service**. Struktur ini mempertahankan konvensi dasar Laravel, sekaligus memisahkan logika bisnis berdasarkan domain agar pengembangan fitur, pengujian, dan kolaborasi tim lebih terarah.

Struktur berikut merupakan **rancangan target repository**. Direktori dan file akan dibuat sesuai kebutuhan selama implementasi; pencantuman di README tidak berarti seluruhnya sudah tersedia atau selesai dibuat.

```text
seraya/
├── app/
│   ├── Enums/                         # Nilai tetap: role, status, dan tipe
│   ├── DTOs/                          # Objek transfer data antarproses
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                 # Controller khusus administrator
│   │   │   ├── Provider/               # Controller penyedia material
│   │   │   └── Buyer/                  # Controller pengrajin / UMKM pembeli
│   │   ├── Middleware/                 # Pemeriksaan autentikasi dan akses
│   │   └── Requests/
│   │       ├── Material/               # Validasi input penawaran material
│   │       ├── Matching/               # Validasi kebutuhan dan parameter matching
│   │       └── Procurement/            # Validasi permintaan pengadaan
│   ├── Models/                         # Model Eloquent dan relasi data
│   ├── Policies/                       # Otorisasi berdasarkan kepemilikan/peran
│   └── Services/
│       ├── Material/                   # Katalog, penawaran, dan stok material
│       ├── Production/                 # Perencanaan kebutuhan bahan baku
│       ├── Matching/                   # Mesin pencocokan dan optimasi pasokan
│       │   ├── CollectiveMatchingService.php
│       │   ├── CandidateFilter.php
│       │   ├── CompatibilityScorer.php
│       │   ├── BundleGenerator.php
│       │   ├── BundleRanker.php
│       │   └── MatchingResultFormatter.php
│       ├── Procurement/                # Permintaan, respons, dan konfirmasi
│       ├── Analytics/                  # Ringkasan dan analisis permintaan
│       └── Impact/                     # Pencatatan dampak material
│
├── database/
│   ├── factories/                      # Factory untuk data pengujian
│   ├── migrations/                     # Perubahan skema database
│   └── seeders/                        # Data awal dan data demo
│
├── resources/
│   ├── css/                            # Stylesheet dan token desain (app.css)
│   ├── js/                             # JavaScript frontend
│   │   └── aplikasi.js                 # Menu ponsel dan dialog konfirmasi (data-konfirmasi)
│   └── views/
│       ├── layouts/                    # Layout utama dan layout peran
│       ├── components/                 # Komponen Blade yang dapat digunakan ulang
│       │   ├── app/                    # Navigasi aplikasi setelah login
│       │   ├── auth/                   # Kerangka halaman masuk dan daftar
│       │   ├── form/                   # Field, select, textarea, password, checkbox, sakelar
│       │   ├── katalog/                # Kartu material di katalog
│       │   ├── landing/                # Komponen landing page
│       │   └── matching/               # Bar pemenuhan kebutuhan pada hasil matching
│       ├── admin/                      # Halaman administrator
│       ├── provider/                   # Halaman penyedia material
│       ├── buyer/                      # Halaman pengrajin / UMKM
│       ├── marketplace/                # Katalog dan detail material
│       ├── matching/                   # Form kebutuhan dan hasil rekomendasi
│       ├── production/                 # Production Material Planner
│       ├── procurement/                # Permintaan dan status pengadaan
│       ├── analytics/                  # Demand Intelligence Dashboard
│       └── impact/                     # Circular Impact Tracker
│
├── routes/
│   ├── web.php                         # Route aplikasi web
│   └── console.php                     # Perintah console terjadwal/kustom
│
├── tests/
│   ├── Feature/
│   │   ├── Auth/                       # Pengujian autentikasi dan role
│   │   ├── Material/                   # Pengujian katalog dan stok
│   │   ├── Matching/                   # Pengujian alur matching dari sisi aplikasi
│   │   ├── Procurement/                # Pengujian alur permintaan pengadaan
│   │   └── Ui/                         # Pengujian tampilan: layout, komponen, dan halaman per peran
│   └── Unit/
│       └── Services/
│           └── Matching/                # Pengujian unit komponen algoritma
│
├── public/                             # Entry point dan aset publik
├── storage/                            # File unggahan, cache, dan log
├── config/                             # Konfigurasi aplikasi
├── bootstrap/                          # Bootstrap aplikasi Laravel
├── docs/
│   ├── architecture/                   # Dokumentasi arsitektur
│   ├── matching/                       # Spesifikasi dan skenario algoritma
│   ├── superpowers/plans/              # Rencana kerja per tahap (backend dan UI)
│   └── ui-ux/                          # Panduan desain dan alur antarmuka
│
├── .env.example                        # Contoh konfigurasi tanpa secret
├── artisan                             # CLI Laravel
├── composer.json                       # Dependensi PHP
├── package.json                        # Dependensi aset frontend
└── README.md                           # Dokumentasi utama proyek
```

### Tanggung Jawab Direktori

| Direktori | Tanggung jawab |
|---|---|
| `app/Http/Controllers/` | Menerima request, memanggil service yang sesuai, lalu mengembalikan response. Controller dijaga tetap tipis dan tidak menampung algoritma matching. |
| `app/Http/Requests/` | Memvalidasi input dan memastikan format data sebelum diproses oleh controller atau service. |
| `app/Models/` | Merepresentasikan entitas database, relasi Eloquent, serta aturan data yang sesuai tanggung jawab model. |
| `app/Policies/` | Memastikan pengguna hanya dapat mengakses atau mengubah data sesuai peran dan kepemilikannya. |
| `app/Services/` | Menampung logika bisnis per domain seperti material, produksi, matching, pengadaan, analitik, dan dampak. |
| `app/DTOs/` | Menyediakan struktur data eksplisit untuk membawa input atau hasil antarservice bila diperlukan. |
| `app/Enums/` | Menstandarkan nilai seperti role pengguna dan status penawaran atau permintaan. |
| `database/` | Mengelola skema, data awal, serta factory untuk kebutuhan pengembangan dan pengujian. |
| `resources/views/` | Menyimpan halaman Blade yang dikelompokkan berdasarkan area fitur dan peran pengguna. |
| `tests/Feature/` | Menguji perilaku aplikasi melalui request, autentikasi, database, dan alur antarmodul. |
| `tests/Unit/` | Menguji komponen logika secara terisolasi, terutama aturan filter, skor, pembentukan paket, dan ranking. |
| `docs/` | Menyimpan dokumentasi teknis yang lebih rinci daripada README utama. |

### Pembagian Komponen Collective Matching

Agar inovasi utama SERAYA mudah dikembangkan dan diuji, proses matching dipisahkan menjadi komponen berikut:

| File | Tanggung jawab |
|---|---|
| `CollectiveMatchingService.php` | Mengorkestrasi keseluruhan proses matching dari kandidat hingga hasil rekomendasi. |
| `CandidateFilter.php` | Menyaring penawaran berdasarkan persyaratan wajib, status, stok, dan kompatibilitas dasar. |
| `CompatibilityScorer.php` | Menghitung skor kesesuaian atribut material berdasarkan parameter yang ditetapkan. |
| `BundleGenerator.php` | Membentuk kandidat kombinasi pasokan dari beberapa penawaran yang kompatibel. |
| `BundleRanker.php` | Mengurutkan paket berdasarkan pemenuhan kuantitas, kecocokan, biaya, lokasi, dan kompleksitas pasokan sesuai aturan yang diuji. |
| `MatchingResultFormatter.php` | Menyiapkan hasil dan alasan rekomendasi dalam format yang mudah ditampilkan kepada pengguna. |

### Aturan Pemisahan Tanggung Jawab

1. Controller tidak menghitung skor atau membentuk kombinasi pasokan secara langsung; proses tersebut dijalankan oleh service matching.
2. Validasi request dilakukan melalui Form Request, sedangkan aturan bisnis tetap diperiksa kembali pada service bila dibutuhkan untuk menjaga integritas proses.
3. Perubahan stok dan status pengadaan dilakukan melalui proses yang konsisten dan transaksi database ketika beberapa record harus diperbarui bersama.
4. Setiap komponen algoritma memiliki unit test untuk kasus normal, batas, dan kegagalan.
5. Penamaan direktori dan class mengikuti konvensi Laravel dan PSR yang digunakan proyek.


## Rancangan Basis Data

Rancangan entitas utama untuk mendukung alur baru:

```mermaid
erDiagram
    users ||--o{ material_offers : "menawarkan"
    users ||--o{ production_plans : "membuat"
    users ||--o{ material_needs : "membutuhkan"
    users ||--o{ procurement_requests : "mengajukan"
    users ||--o{ reports : "melaporkan"

    material_categories ||--o{ material_offers : "mengelompokkan"
    material_categories |o--o{ material_needs : "kategori kebutuhan"

    production_plans |o--o{ material_needs : "menghasilkan kebutuhan"
    material_offers ||--o{ material_offer_images : "memiliki foto"

    material_needs ||--o{ matching_runs : "dicocokkan"
    matching_runs ||--o{ match_bundles : "menghasilkan"
    match_bundles ||--|{ match_bundle_items : "berisi"
    material_offers ||--o{ match_bundle_items : "dialokasikan"

    procurement_requests ||--|{ procurement_request_items : "meminta"
    material_offers ||--o{ procurement_request_items : "sumber material"
    procurement_request_items ||--o{ impact_records : "dilacak"

    material_offers ||--o{ reports : "dilaporkan"

    users {
        bigint id PK
        string name
        string email
        string password
        enum role
        string phone
        string location
    }

    material_categories {
        bigint id PK
        string name
        text description
    }

    material_offers {
        bigint id PK
        bigint provider_id FK
        bigint category_id FK
        string title
        text description
        string thickness
        decimal length
        decimal width
        decimal quantity_available
        string unit
        string condition
        decimal price
        string location
        enum status
    }

    material_offer_images {
        bigint id PK
        bigint offer_id FK
        string file_path
    }

    production_plans {
        bigint id PK
        bigint user_id FK
        string product_name
        integer target_quantity
        json material_recipe
        enum status
        text note
    }

    material_needs {
        bigint id PK
        bigint user_id FK
        bigint production_plan_id FK
        bigint category_id FK
        decimal required_quantity
        string unit
        json required_attributes
        json preferred_attributes
        enum status
    }

    matching_runs {
        bigint id PK
        bigint need_id FK
        string run_id
        json matching_parameters
        timestamp created_at
    }

    match_bundles {
        bigint id PK
        bigint matching_run_id FK
        decimal fulfillment_ratio
        decimal estimated_total_cost
        decimal compatibility_score
        json explanation
    }

    match_bundle_items {
        bigint id PK
        bigint bundle_id FK
        bigint offer_id FK
        decimal allocated_quantity
        string unit
        decimal item_score
    }

    procurement_requests {
        bigint id PK
        bigint buyer_id FK
        bigint bundle_id FK
        enum status
        text note
    }

    procurement_request_items {
        bigint id PK
        bigint request_id FK
        bigint offer_id FK
        bigint provider_id FK
        decimal requested_quantity
        string unit
        decimal agreed_price
        enum provider_status
    }

    impact_records {
        bigint id PK
        bigint request_item_id FK
        decimal quantity_received
        decimal quantity_reused
        string unit
        text note
        timestamp confirmed_at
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

> ERD ini merupakan rancangan konseptual. Detail constraint, indeks, enum, relasi opsional, dan normalisasi JSON perlu disesuaikan saat implementasi database.

**Penyesuaian pada implementasi MVP:**
- `users` ditambah `status` (aktif/nonaktif). Peran: `provider`, `buyer`, `admin`.
- `material_offers` ditambah `color` dan `pattern`. Ketebalan: `tipis`, `sedang`, `tebal`. Kondisi: `sangat_baik`, `baik`, `cacat_ringan`. Satuan: `kg`, `meter`, `lembar` (tanpa konversi).
- `material_needs` ditambah `title`. Format atribut wajib/preferensi diatur oleh `app/DTOs/NeedCriteria.php`.
- `match_bundles` ditambah `rank`, `total_quantity`, `final_score`, `provider_count`, dan `score_breakdown`.
- `procurement_requests` ditambah `need_id`; `procurement_request_items` ditambah `provider_note` dan `responded_at`.
- `reports` ditambah `reviewed_at` dan `admin_note`.
- `production_plans` dan `impact_records` kini dibuat. `material_needs.production_plan_id` bersifat opsional, `impact_records.request_item_id` unik (satu catatan per item permintaan), dan keduanya memiliki kolom `note`. Tabel `notifications` memakai tabel notifikasi bawaan Laravel.
- Nilai enum disimpan sebagai string dan dipetakan ke PHP enum di `app/Enums/`.

### Catatan Integritas Data

- Stok harus diperiksa kembali ketika penyedia mengonfirmasi permintaan.
- Pembaruan stok dan status permintaan perlu menggunakan transaksi database.
- Satuan kuantitas harus disimpan secara eksplisit.
- Data rekomendasi harus menyimpan snapshot parameter dan hasil matching agar dapat ditinjau kembali.
- Data dampak tidak boleh menganggap seluruh material yang ditawarkan atau dipesan otomatis telah digunakan kembali.

---

## Tech Stack

| Lapisan | Teknologi | Keterangan |
|---|---|---|
| Backend | PHP 8.4 + Laravel 13 | Routing, autentikasi, validasi, business logic, dan service layer. |
| Frontend | Laravel Blade + Tailwind CSS 4 (Vite) | Antarmuka web responsif dengan komponen Blade bersama dan sedikit JavaScript tanpa library (`resources/js/aplikasi.js`). Halaman pengadaan dan admin masih memakai tampilan sederhana. |
| Database | MySQL 8 | Penyimpanan data relasional. SQLite dipakai untuk pengembangan cepat dan test otomatis. |
| Matching Engine | PHP service / domain service | Hard filtering, compatibility scoring, bundle generation, dan ranking. |
| UI/UX | Figma | Perancangan dan pengujian prototipe. |
| Version Control | Git + GitHub | Kolaborasi dan pengelolaan source code. |

Collective Fabric Matching berjalan sebagai algoritma deterministik di backend Laravel. Fitur inti tidak memakai layanan AI eksternal.

## Desain UI/UX

SERAYA ditujukan untuk pengguna dengan tingkat literasi digital yang beragam, termasuk penjahit dan pengrajin yang lebih nyaman dengan alur sederhana.

Prinsip desain:
- Navigasi konsisten berdasarkan peran.
- Formulir penawaran dan kebutuhan dibuat bertahap.
- Informasi stok, satuan, dan status ditampilkan secara jelas.
- Hasil matching memperlihatkan alasan rekomendasi, bukan hanya angka skor.
- Paket pasokan menampilkan rincian setiap penyedia.
- Antarmuka responsif untuk desktop dan ponsel.
- Tipografi mudah dibaca, kontras memadai, dan tombol nyaman disentuh.

### Pedoman Desain Antarmuka

| Elemen | Pedoman |
|---|---|
| Font | Young Serif untuk judul; Plus Jakarta Sans untuk teks isi (cadangan: Tahoma/sans-serif). |
| Ukuran teks | Teks isi sekitar 18 px sebagai titik awal desain. |
| Warna teks | `#2F5E6B` (teal) untuk judul dan teks penting; `#22312F` untuk teks isi. |
| Warna dominan | `#FAF7F2` (60%) — Latar belakang utama halaman. |
| Warna sekunder | `#BFDDE2` (30%) — Card, panel, dan elemen pendukung. |
| Warna aksen | `#E53935` (10%) — Tombol utama, CTA, dan penanda aktif. |
| Tombol | Tinggi target minimal 48 px. Tombol bertulisan putih memakai `#C62828` agar kontras teks memenuhi 4,5:1. |
| Konfirmasi | Aksi yang tidak bisa dibatalkan (misalnya menghapus) memakai satu dialog konfirmasi bersama: cukup tambahkan atribut `data-konfirmasi="…"` pada form. Tanpa JavaScript, form tetap terkirim seperti biasa. |
| Tabel | Tabel responsif: tampil sebagai tabel di layar lebar dan berubah menjadi kartu di ponsel. |
| Aksesibilitas | Kontras warna yang memadai, ukuran huruf yang dapat disesuaikan, dan kemudahan navigasi. |

### Palet Warna

SERAYA menggunakan prinsip **60–30–10** untuk menciptakan keseimbangan visual, konsistensi antarmuka, dan kenyamanan pengguna.

| Warna | Kode HEX | Proporsi | Fungsi |
|---|---|---|---|
| Cream | `#FAF7F2` | 60% | Background utama dan area konten. |
| Light Blue | `#BFDDE2` | 30% | Card, sidebar, panel, dan filter. |
| Red | `#E53935` | 10% | Call to Action (CTA), tombol utama, dan highlight. |
| Teal | `#2F5E6B` | — | Judul dan teks penting (diambil dari logo). |
| Merah tombol | `#C62828` | — | Latar tombol bertulisan putih. |

Semua warna tersedia sebagai token Tailwind di `resources/css/app.css` (misalnya `bg-krem`, `bg-biru`, `text-teal`, `bg-merah-tombol`) sehingga tampilan tidak memakai kode hex langsung.

**Prototype Figma:**  
Masih akan diperbarui pada versi desain terbaru.

> Prototype baru akan disusun ulang agar sesuai dengan konsep SERAYA terbaru, terutama pada alur Collective Matching, Production Material Planner, Demand Intelligence, dan tampilan antarmuka yang baru.

## Cara Penggunaan

### Penyedia Material

1. Registrasi dan masuk sebagai penyedia.
2. Membuka menu **Tambah Material**.
3. Mengunggah foto dan mengisi kategori, jenis, ketebalan, dimensi, kondisi, jumlah, satuan, harga, dan lokasi.
4. Memperbarui stok ketika ada perubahan.
5. Melihat ringkasan kebutuhan material yang tercatat di platform melalui menu **Pasar** (`/penyedia/kebutuhan-pasar`).
6. Menerima atau menolak bagian permintaan pengadaan yang ditujukan kepadanya.
7. Melihat jumlah material yang dikonfirmasi pembeli telah diterima dan dimanfaatkan kembali di `/penyedia/dampak`.

### Pengrajin / UMKM

1. Registrasi dan masuk sebagai pengrajin.
2. Membuat kebutuhan material secara langsung atau melalui Production Material Planner (`/pengrajin/rencana`). Setiap baris resep menghasilkan satu kebutuhan dengan rumus target produksi × pemakaian × (1 + cadangan%), dibulatkan ke atas dua desimal.
3. Menentukan atribut wajib dan atribut preferensi.
4. Menjalankan **Collective Fabric Matching**.
5. Membandingkan paket rekomendasi berdasarkan kecocokan, jumlah, estimasi biaya, lokasi, dan jumlah penyedia.
6. Memilih paket dan mengirim permintaan.
7. Memantau respons dari setiap penyedia.
8. Mengonfirmasi penerimaan dan pemanfaatan material sesuai kondisi sebenarnya di `/pengrajin/dampak`, per item permintaan yang diterima.

### Administrator

1. Masuk ke dashboard administrator.
2. Mengelola kategori material dan akun pengguna.
3. Meninjau penawaran atau laporan yang bermasalah.
4. Memantau aktivitas pengadaan dan kualitas data.
5. Melihat ringkasan permintaan di `/admin/analitik` dan ringkasan dampak berdasarkan data yang telah dikonfirmasi.

> Semua pengguna dapat membuka pemberitahuan (permintaan baru, respons penyedia, pembatalan) lewat ikon lonceng di header atau `/notifikasi`. Ringkasan permintaan hanya merangkum data di platform, bukan prediksi pasar, dan angka dampak hanya berasal dari konfirmasi pembeli.

---

## Instalasi dan Menjalankan Proyek

Kebutuhan: PHP 8.4, Composer 2, Node.js, dan MySQL 8 (atau SQLite untuk percobaan cepat).

```bash
git clone https://github.com/JoanNugroho/seraya.git
cd seraya

composer install
cp .env.example .env
php artisan key:generate

# Atur DB_* di .env. Bawaan .env.example adalah MySQL dengan database "seraya".
# Akun data contoh memakai password dari SEED_DEMO_PASSWORD (bawaan: 123, hanya untuk lokal).
php artisan migrate --seed
php artisan storage:link

npm install
npm run build

php artisan serve
```

Seeder membuat kategori dan **data contoh** dari contoh kasus README (penyedia A–D dan kebutuhan 10 kg jeans tebal). Akun contohnya memakai email `admin@`, `pengrajin@`, dan `penyedia.a@` sampai `penyedia.d@contoh.seraya.test` dengan password `123` agar mudah dipakai semua kontributor saat pengembangan lokal. Saat `APP_ENV=production`, password bawaan ini tidak dipakai dan seeder membuat password acak. Data ini bukan data pengguna sungguhan.

Akun administrator tidak bisa dibuat lewat halaman registrasi. Buat lewat perintah berikut; password diketik sendiri dan tidak ditampilkan:

```bash
php artisan seraya:admin email@domain.test --name="Nama Admin"
```

Untuk pengembangan antarmuka, jalankan `npm run dev`. Untuk menjalankan seluruh test otomatis:

```bash
php artisan test
```

Jangan mengisi kredensial database atau secret key ke repository. Gunakan file `.env` lokal dan sediakan `.env.example` tanpa nilai rahasia.

## Roadmap

- [x] **Tahap 0 — Fondasi konsep sebelumnya**
  - [x] Wawancara awal dengan dua penjahit dan satu pengrajin.
  - [x] Rancangan awal kebutuhan, arsitektur, ERD, dan Smart Fabric Matching versi sebelumnya.
  - [x] Prototype UI/UX awal.
  - [x] Usability test awal terhadap prototype sebelumnya.
- [x] **Tahap 1 — Validasi konsep pengembangan**
  - [x] Menentukan aturan kompatibilitas, satuan, kondisi, dan atribut wajib (aturan awal tim, belum divalidasi pengguna).
  - [x] Menetapkan metrik keberhasilan Collective Fabric Matching (target awal tim, belum divalidasi pengguna).
- [x] **Tahap 2 — Pembangunan MVP**
  - [x] Setup Laravel, database, autentikasi, dan role.
  - [x] Material Marketplace dan manajemen stok.
  - [x] Form kebutuhan material.
  - [x] Production Planner dasar.
  - [x] Hard filtering dan compatibility scoring.
  - [x] Bundle generation dan ranking.
  - [x] Procurement Requests multi-penyedia dan validasi stok.
  - [x] Dashboard administrator.
  - [x] Antarmuka final sesuai desain Figma.
    - [x] Layout aplikasi dan komponen bersama.
    - [x] Halaman masuk dan daftar.
    - [x] Halaman penyedia material.
    - [x] Katalog material.
    - [x] Kebutuhan material pengrajin.
    - [x] Hasil Collective Fabric Matching.
    - [x] Halaman pengadaan.
    - [x] Halaman administrator.
- [x] **Tahap 3 — Pengujian**
  - [x] Unit test untuk aturan filter dan scoring.
  - [x] Pengujian kombinasi pasokan dan pemenuhan kuantitas.
  - [x] Pengujian satuan, stok bersamaan, penolakan penyedia, dan pencocokan ulang.
  - [x] Pengujian fungsional dan integrasi otomatis.
- [x] **Tahap 4 — Pengembangan lanjutan**
  - [x] Demand Intelligence Dashboard.
  - [x] Circular Impact Tracker.
  - [x] Notifikasi dan penyempurnaan aksesibilitas.

Metodologi pengembangan yang direncanakan: **Agile, Iterative-Incremental**.

## Validasi dan Pengujian

### Validasi Awal dari Konsep Sebelumnya

Data berikut berasal dari riset dan prototype versi sebelumnya. Data ini **belum memvalidasi fitur baru** seperti Collective Fabric Matching, Demand Intelligence, atau Production Material Planner.

| Metode | Responden | Hasil |
|---|---|---|
| Wawancara (27 Oktober 2026) | 2 penjahit, 1 pengrajin keset rempel | Mendukung indikasi awal adanya masalah penyaluran kain dan pencarian material. |
| Usability test SUS (7–8 November 2026) | 2 penjahit, 1 pengrajin | Skor 75, 80, dan 77,5; rata-rata 77,5. |

### Pengujian Otomatis

Repository berisi 376 test otomatis (PHPUnit, 1.570 assertion) yang seluruhnya lulus di SQLite (PHP 8.3 di container cloud; tim memakai PHP 8.4), termasuk pengujian tampilan di `tests/Feature/Ui/`. Pengujian stok bersamaan juga dijalankan di MySQL 8.4. Jalankan dengan `php artisan test`. Skenario yang diuji antara lain:

- Kebutuhan 10 kg jeans tebal dengan penawaran A 4 kg, B 3 kg, C 5 kg jeans tebal, dan D 10 kg katun tipis: D tidak ikut dan total alokasi tepat 10 kg.
- Total stok kurang dari kebutuhan: hasil ditandai sebagai pemenuhan sebagian.
- Satuan berbeda tidak digabung.
- Warna wajib seragam dengan stok berbeda warna: satu paket tidak mencampur warna.
- Dua permintaan diterima untuk stok yang sama: stok tidak pernah minus. Penguncian baris (`lockForUpdate`) juga dicoba dengan dua proses bersamaan di MySQL.
- Pengguna tidak bisa melihat atau mengubah data milik orang lain.
- Production Material Planner, Circular Impact Tracker, ringkasan permintaan, dan notifikasi, termasuk pembatasan aksesnya.

Selain itu, 61 kombinasi halaman × peran diperiksa di browser pada lebar 1280px dan 360px dengan axe-core, ditambah satu alur uji 7 langkah dari awal sampai akhir. Rinciannya ada di [docs/testing/2026-12-16-uji-penuh.md](docs/testing/2026-12-16-uji-penuh.md).

Test otomatis membuktikan aturan berjalan sesuai rancangan. Kualitas rekomendasi tetap perlu divalidasi bersama calon pengguna.

### Rencana Validasi Konsep Baru

Pengujian konsep baru perlu melibatkan skenario yang secara khusus menguji:
- Kebutuhan material yang tidak dapat dipenuhi satu penyedia.
- Kombinasi penawaran dengan atribut yang kompatibel.
- Material yang tidak boleh digabung karena warna, pola, kondisi, atau spesifikasi berbeda.
- Perbedaan satuan kuantitas.
- Perubahan stok ketika beberapa permintaan berlangsung.
- Penolakan salah satu penyedia dan proses pencarian alternatif.

### Target Uji Coba Awal

Target berikut adalah sasaran pengujian, bukan hasil yang sudah dicapai.

| Indikator | Target Awal |
|---|---|
| Penawaran material tercatat | ≥ 20 penawaran |
| Pengguna aktif | ≥ 10 penyedia dan ≥ 5 pengrajin |
| Relevansi paket rekomendasi | ≥ 70% dinilai sesuai oleh pengguna uji |
| Permintaan yang mencapai serah terima | ≥ 30% dari permintaan yang disetujui |
| Akurasi alokasi stok | Tidak ada alokasi melebihi stok tersedia pada skenario uji |
| Kemudahan penggunaan | Rata-rata SUS ≥ 80 |

## Batasan MVP

- SERAYA merupakan **aplikasi web responsif**, bukan aplikasi native Android atau iOS.
- Fokus awal dibatasi pada material tekstil yang atribut dan satuannya dapat didata secara konsisten.
- Sistem tidak boleh menggabungkan material hanya berdasarkan jenis dan jumlah; kompatibilitas kondisi, dimensi, warna, pola, dan kebutuhan produk perlu diperhatikan.
- Kilogram, meter, dan satuan lain tidak dikonversi tanpa dasar konversi yang valid.
- Harga dan estimasi biaya bergantung pada kelengkapan data yang dimasukkan penyedia.
- MVP tidak menyediakan pembayaran digital, jasa kurir, pelacakan logistik, atau layanan penyimpanan material.
- Harga akhir, pengiriman, dan serah terima disepakati langsung oleh pengguna.
- SERAYA tidak memeriksa mutu fisik material secara otomatis. Informasi material perlu diverifikasi oleh pengguna sebelum transaksi disepakati.
- Demand Intelligence hanya merangkum data permintaan yang tersedia di platform; bukan prediksi pasar eksternal.
- Circular Impact Tracker membedakan material yang ditawarkan, dipesan, diterima, dan benar-benar dimanfaatkan kembali. Angka dampak tidak boleh dihitung hanya dari jumlah penawaran.
- SERAYA tidak membeli, menyimpan, atau menjual material atas nama sendiri; platform berfungsi sebagai penghubung dan alat bantu pengadaan.

## Target Dampak dan Indikator

Dampak SERAYA perlu diukur menggunakan data yang dapat diverifikasi.

| Area | Indikator |
|---|---|
| Akses bahan baku | Jumlah pengrajin yang memperoleh sumber material melalui platform. |
| Efisiensi pengadaan | Waktu pencarian material dan jumlah penyedia yang perlu dihubungi sebelum dan sesudah menggunakan platform. |
| Pemenuhan kebutuhan | Persentase kebutuhan yang terpenuhi seluruhnya atau sebagian melalui paket rekomendasi. |
| Kolaborasi | Jumlah penyedia yang terlibat dalam permintaan multi-penyedia. |
| Ekonomi sirkular | Berat material yang telah diterima dan berat material yang dikonfirmasi digunakan kembali. |
| Kepuasan pengguna | Penilaian relevansi rekomendasi dan hasil usability testing. |

## Catatan Kelayakan Kompetisi

Konsep SERAYA pernah diikutsertakan dalam **FOSTIFEST 2026**. Pengembangan fitur, algoritma, dan cakupan produk pada versi ini tidak dengan sendirinya menjamin bahwa karya memenuhi ketentuan orisinalitas kompetisi lain.

Sebelum mendaftarkan versi pengembangan ini ke kompetisi, tim perlu memperoleh **konfirmasi tertulis dari panitia terkait** mengenai kelayakan karya yang dikembangkan dari proyek yang pernah diikutsertakan sebelumnya.

## Tim

**JARtim**, Universitas Muhammadiyah Surakarta

| Anggota | Peran |
|---|---|
| Raisya Salma | Koordinasi, analisis kebutuhan, dokumentasi, dan pengujian |
| Adnan Mutazim | UI/UX dan implementasi antarmuka |
| Joan Nugroho | Backend, basis data, dan implementasi matching engine |

**Target kompetisi:** Techcomfest 2027, kategori Web Application.  
**Subtema yang dituju:** Economy & Digital Empowerment (UMKM/Ekonomi Kreatif).  
**SDG utama:** SDG 8 — Decent Work and Economic Growth.  
**SDG pendukung:** SDG 12 — Responsible Consumption and Production.

## Referensi

- Adeputri, Q. Z., & Widjajani, S. (2025). *Jurnal Gerakan Mengabdi Untuk Negeri, 3*(1), 1–8. https://doi.org/10.37729/gemari.v3i1.5746
- Alimin, N. N., Murni, E. S., & Cahyani, D. (2023). *Adi Widya: Jurnal Pengabdian Masyarakat, 7*(2), 298–311. https://doi.org/10.33061/awpm.v7i2.8143
- Atabay, E., et al. (2026). *Sustainability, 18*(10), 5077. https://doi.org/10.3390/su18105077
- Ballie, J., & Woods, M. (2015). Circular by design. *Unmaking Waste 2015*, 489–497. https://radar.gsa.ac.uk/4379/
- Kementerian PPN/Bappenas. (2024). *Peta jalan dan rencana aksi nasional ekonomi sirkular Indonesia 2025–2045.* https://lcdi-indonesia.id/ranes-2025-2045/
- Nugraha, Y. I. A. (2020). *Sistem Informasi Limbah Menjadi Berkah (SILIDAH).* UNIMMA Press.
- Rahadjeng, E. R., Latifah, S. W., & Andharini, S. N. (2015). *Jurnal Dedikasi, 12*, 26–31. https://doi.org/10.22219/dedikasi.v12i0.2479
- Ramadhani, N. L., Nurcahyo, S. A., & Kristanti. (2024). *Jurnal Bakti Humaniora, 4*(2), 68–77. https://doi.org/10.35473/jbh.v4i2.3554
- United Nations. (n.d.). *Goal 8.* https://sdgs.un.org/goals/goal8
- United Nations. (n.d.). *Goal 12.* https://sdgs.un.org/goals/goal12
- UNEP. (2025). *Transforming the textile industry.* https://wedocs.unep.org/handle/20.500.11822/48707

---

<p align="center">Dikembangkan oleh <b>JARtim</b> — SERAYA 🌱</p>
