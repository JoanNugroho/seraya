# UI Tahap 6 — Hasil Collective Fabric Matching

Ekstrak zip ini di root folder `seraya` (timpa file yang sama). Isinya hanya file yang berubah sejak Tahap 5.

## File
- `resources/views/matching/show.blade.php` (desain ulang)
- `resources/views/components/matching/bar-pemenuhan.blade.php` (baru)
- `resources/css/app.css` (tambahan `.bar-kurang` di akhir file)
- `tests/Feature/Ui/MatchingUiTest.php` (baru, 7 tes)
- `docs/superpowers/plans/2026-12-14-ui-tahap-6-matching.md` (plan)

## Yang berubah
- Ringkasan kebutuhan + jalur angka (penawaran diperiksa, lolos syarat wajib, paket disusun) dan kalimat "algoritma berbasis aturan, bukan AI".
- Banner biru saat pencocokan ulang.
- Tabel "Bandingkan paket" (hanya kalau paket lebih dari satu): pemenuhan, estimasi biaya, jumlah penyedia, skor akhir.
- Kartu paket: "Rekomendasi teratas" untuk Paket 1, bar pemenuhan dengan satu segmen per penyedia + legenda teks, bagian arsir "Belum terpenuhi" untuk pemenuhan sebagian, peringatan, "Kenapa paket ini", kotak aksi, rincian per penyedia (tabel di desktop, kartu di ponsel), rincian skor dengan bar kecil per komponen dan bobot.
- Catatan untuk penyedia disembunyikan di balik "Tambah catatan untuk penyedia", tetapi `textarea name="note"` tetap di dalam form yang sama. Tombol ajukan/tambahkan memakai dialog konfirmasi.
- Penawaran yang tidak ikut dilipat dalam `<details>` (dirender server, terbuka otomatis kalau tidak ada paket).
- Logika tiga kondisi tombol tidak berubah. Controller, route, model, dan service tidak disentuh.

## Cek
- `npm run build` lalu `php artisan test` (di cloud: 241 tes lulus).
- Angka di screenshot berasal dari data contoh (seeder + skenario uji lokal), bukan data nyata.
- Kolom "Stok" menampilkan stok penawaran saat ini. Setelah penyedia menerima permintaan, stoknya bisa sudah berkurang (misalnya 0 kg).
