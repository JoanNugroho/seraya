# Catatan UI Tahap 5 — Pengrajin: Dashboard dan Kebutuhan

Pasang **setelah zip Tahap 1–4**. Ekstrak ke root folder `seraya`, izinkan menimpa. File ini boleh dihapus setelah dibaca.

## Halaman yang didesain ulang
- `buyer/dashboard.blade.php` — dua angka sebagai tautan, ajakan membuat kebutuhan pertama (kalau belum ada), "Cara kerjanya" 3 langkah (termasuk "algoritma berbasis aturan, bukan AI").
- `buyer/needs/index.blade.php` — tabel/kartu dengan badge status.
- `buyer/needs/_form.blade.php`, `create.blade.php`, `edit.blade.php` — form 3 bagian (+ Status di halaman ubah). Kotak penjelasan Wajib aktif / Wajib mati / Dikosongkan. Tiap atribut satu kartu dengan sakelar "Wajib"; kalau nilainya kosong, sakelar diredupkan dan muncul "Isi nilainya dulu kalau ingin dijadikan wajib." (tetap bisa diklik, data terkirim apa adanya). Jumlah dibutuhkan menampilkan satuan yang dipilih.
- `buyer/needs/show.blade.php` — jumlah + badge status, tabel spesifikasi (Atribut | Nilai | Wajib/Preferensi), panel biru Collective Fabric Matching dengan tombol dan riwayat, hapus dengan dialog konfirmasi.

## Komponen dan file lain
- `components/form/sakelar.blade.php` (baru) — checkbox asli dengan `role="switch"`; prop `konteks` untuk pembaca layar ("Wajib: Warna").
- `resources/css/app.css` — gaya `.sakelar-input`, baris atribut kosong, dan `<th scope="row">` di `.tabel-responsif`.
- `resources/js/aplikasi.js` — penanda baris atribut kosong.
- Tes: `tests/Feature/Ui/PengrajinUiTest.php` (7 tes) + 1 tes sakelar di `KomponenFormTest.php`. Di sini: 234 tes lulus.

Semua `name` field (`*_required`, `uniform_color`, `uniform_pattern`, dll.) dan urutan teks yang dicek tes lama tetap sama.

## Cek manual
1. Masuk sebagai `pengrajin@contoh.seraya.test`, buka Dashboard, lalu kebutuhan "10 kg jeans tebal".
2. Buat kebutuhan baru: aktifkan "Wajib" di Warna tanpa mengisi warna, simpan → error "Isi nilainya..." dan sakelar tetap aktif.
3. Dari detail kebutuhan, klik "Jalankan Collective Fabric Matching" → masuk ke hasil matching (halaman ini didesain di Tahap 6).
