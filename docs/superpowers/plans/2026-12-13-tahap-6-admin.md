# Tahap 6 — Admin: Rencana Implementasi

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans. Test ditulis lebih dulu.

**Goal:** Administrator bisa mengelola kategori, mengaktifkan/menonaktifkan pengguna, menindaklanjuti laporan penawaran, dan melihat ringkasan aktivitas. Semua pengguna bisa melaporkan penawaran bermasalah (FR-09).

**Architecture:** Route admin sudah dilindungi `role:admin` (Tahap 1). Logika di service: `Material\MaterialCategoryService` (hapus aman), `Material\OfferReportService` (lapor, selesaikan, abaikan), `Admin\UserManagementService` (ubah status), `Analytics\PlatformSummaryService` (angka ringkasan dari database). Controller di `Http/Controllers/Admin/`. Pembuatan admin lewat perintah `php artisan seraya:admin` (password diketik sendiri, tersembunyi), bukan lewat registrasi.

**Spec:** brief Jo (Tahap 6) + README FR-09, FR-10, "Cara Penggunaan → Administrator".

## Global Constraints

- Tidak commit, tidak push. Tanpa notifikasi.
- Admin tidak bisa dibuat lewat registrasi; akun nonaktif tidak bisa login (sudah ada) dan langsung dikeluarkan (sudah ada).
- Admin tidak bisa menonaktifkan akunnya sendiri (menjamin selalu ada minimal satu admin aktif).
- Kategori yang sudah dipakai penawaran atau kebutuhan tidak bisa dihapus.
- Angka di dashboard admin dihitung langsung dari database, bukan data contoh.

## Aturan

- **Lapor:** pengguna aktif yang login, bukan pemilik penawaran; alasan dari daftar tetap (`Informasi tidak sesuai`, `Foto tidak sesuai`, `Stok sudah tidak ada`, `Mencurigakan atau penipuan`, `Lainnya`) + deskripsi opsional ≤ 1000; satu laporan terbuka per pengguna per penawaran.
- **Tindak lanjut:** hanya laporan `open`. *Selesaikan* (`resolved`) dengan catatan admin opsional dan opsi "nonaktifkan penawaran". *Abaikan* (`dismissed`) dengan catatan. Keduanya mengisi `reviewed_by`, `reviewed_at`. Kolom baru `reports.admin_note` (migration baru).
- **Pengguna:** daftar dengan filter peran, status, dan kata kunci (nama/email); detail berisi jumlah penawaran, kebutuhan, permintaan; ubah status aktif/nonaktif.

## Review Focus

1. Admin menonaktifkan dirinya sendiri → ditolak.
2. Penyedia dinonaktifkan → penawarannya hilang dari katalog dan matching (sudah lewat scope `available` dan filter), akunnya dikeluarkan di request berikutnya.
3. Laporan dobel dari orang yang sama untuk penawaran yang sama → ditolak; pemilik melaporkan penawarannya sendiri → ditolak.
4. Menindaklanjuti laporan yang sudah ditutup → ditolak.
5. Non-admin membuka semua halaman `/admin/*` → 403.

## Tasks

1. **Test** `tests/Feature/Admin/`: `CategoryManagementTest`, `UserManagementTest`, `ReportTest`, `AdminDashboardTest`, `MakeAdminCommandTest`.
2. **Kategori:** resource `admin.categories` (`/admin/kategori`, tanpa show).
3. **Pengguna:** `admin.users.index`, `admin.users.show`, `admin.users.status` (PATCH).
4. **Laporan:** `reports.store` (`POST /katalog/{offer}/laporkan`, form di detail katalog); `admin.reports.index` (filter status), `admin.reports.show`, `admin.reports.resolve`, `admin.reports.dismiss`.
5. **Ringkasan:** dashboard admin menampilkan jumlah pengguna per peran/status, penawaran aktif, kebutuhan terbuka, permintaan per status, laporan terbuka.
6. **Perintah** `seraya:admin {email} {--name=}`: membuat admin baru atau menaikkan peran akun yang ada; password ditanyakan tersembunyi dan dikonfirmasi.
