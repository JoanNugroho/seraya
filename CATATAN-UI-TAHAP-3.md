# Catatan UI Tahap 3 — Penyedia: Dashboard, Penawaran, Foto

Pasang **setelah zip Tahap 1 dan 2**. Ekstrak ke root folder `seraya`, izinkan menimpa. File ini boleh dihapus setelah dibaca.

## Halaman yang didesain ulang
- `provider/dashboard.blade.php` — ajakan "Ada N permintaan yang menunggu jawabanmu" (kalau ada), dua angka sebagai tautan, tips singkat; kalau belum ada penawaran, ajakan menambah material.
- `provider/offers/index.blade.php` — tabel di desktop, kartu di ponsel (`.tabel-responsif`), badge status, "Stok habis" kalau stok 0, jumlah foto "N dari 3", hapus memakai dialog konfirmasi yang menjelaskan penawaran bisa dinonaktifkan.
- `provider/offers/_form.blade.php`, `create.blade.php`, `edit.blade.php` — form dibagi 5 bagian (Jenis material, Spesifikasi, Stok dan harga, Foto, Status); satuan tampil di samping jumlah dan harga dan ikut berubah saat satuan dipilih; foto lama tampil sebagai grid dengan tombol hapus; pratinjau foto baru + peringatan kalau lebih dari kuota atau lebih dari 2 MB; angka "100.00" tampil "100".

## Komponen yang berubah/baru
- `components/form/field.blade.php` — prop baru `awalan` dan `akhiran` (mis. "Rp", "kg").
- `components/form/bagian.blade.php` (baru) — fieldset bernomor untuk form panjang. Dipakai lagi di Tahap 5 (form kebutuhan).
- `components/stat.blade.php` — angka memakai Plus Jakarta Sans (angka Young Serif "1" dan "0" mirip huruf I dan O).
- `layouts/app.blade.php` — teks dialog konfirmasi memakai font isi supaya kalimat panjang tetap enak dibaca.
- `resources/css/app.css` — isi sel tabel di ponsel tidak melebar penuh.
- `resources/js/aplikasi.js` — label satuan dinamis dan pratinjau foto (berisi juga kode Tahap 1–2).

## Tes
`tests/Feature/Ui/PenyediaUiTest.php` (7 tes) + 1 tes baru di `KomponenFormTest.php`. Di sini: 220 tes lulus.

## Cek manual
1. Masuk sebagai `penyedia.a@contoh.seraya.test`, buka Dashboard dan Penawaran saya (desktop dan ponsel).
2. Ubah penawaran: ganti satuan → teks "kg" di jumlah dan harga ikut berubah. Pilih 2 foto → pratinjau muncul. Simpan.
3. Hapus satu foto → dialog konfirmasi → foto hilang.
4. Hapus penawaran yang sudah dipakai paket → pesan "dinonaktifkan" muncul di atas.

Catatan: daftar penawaran belum menampilkan thumbnail foto karena controller hanya mengirim jumlah foto. Kalau ingin thumbnail, `MaterialOfferController@index` perlu memuat relasi `images` (perubahan backend, minta ke Jo).
