# Catatan UI Tahap 1 — Layout dan Komponen Dasar

Isi zip ini ditimpa ke root folder `seraya` (struktur folder sudah sama). File ini sendiri boleh dihapus setelah dibaca.

## File yang berubah
- `resources/views/layouts/app.blade.php` — header baru (logo, menu per peran, nama + Profil, Keluar), menu ponsel, skip link, flash pesan via `x-alert`, footer satu baris, dialog konfirmasi bersama. Sekarang memuat font (`@fonts`) seperti landing.
- `resources/views/components/form/field.blade.php`, `select.blade.php` — gaya baru, prop `hint`, penanda "(wajib)", `aria-describedby` untuk hint + error, id aman untuk nama array (`photos[]` → `photos`).
- `resources/css/app.css` — ditambah blok "Halaman aplikasi" di akhir file (`.nav-app`, `.dialog-konfirmasi`, `.tabel-responsif`). Gaya landing tidak diubah.
- `vite.config.js` — input baru `resources/js/aplikasi.js`.

## File baru
- `resources/js/aplikasi.js` — buka/tutup menu ponsel (Escape menutup), dialog konfirmasi untuk `<form data-konfirmasi="...">`.
- `resources/views/components/app/nav.blade.php` — daftar menu per peran, menu aktif `aria-current="page"`.
- Komponen: `alert`, `badge`, `card`, `empty-state`, `page-header`, `stat`, `form/textarea`, `form/checkbox`.
- `resources/views/vendor/pagination/{tailwind,simple-tailwind}.blade.php` — paginasi bahasa Indonesia, target sentuh 48px.
- Tes: `tests/Feature/Ui/{LayoutTest,KomponenFormTest,KomponenTampilanTest}.php` (16 tes baru).
- Plan: `docs/superpowers/plans/2026-12-14-ui-tahap-1-layout.md`.

## Cara pasang dan cek
1. Ekstrak zip ke folder `seraya`, izinkan menimpa.
2. `npm run build` lalu `php artisan test` (hasil di sini: 207 tes lulus, 191 lama + 16 baru).
3. `php artisan serve` + `npm run dev`, masuk sebagai penyedia, pengrajin, admin. Cek menu sesuai peran dan menu ponsel (lebar < 1024px).

## Contoh pemakaian komponen (untuk Tahap 2–8)
```blade
<x-page-header judul="Penawaran saya" deskripsi="Kelola stok material sisa." :kembali="route('dashboard')" kembali-label="Kembali ke dashboard">
    <x-slot:aksi><x-button :href="route('provider.offers.create')">Tambah material</x-button></x-slot:aksi>
</x-page-header>

<x-badge :status="$offer->status" />          {{-- label enum + nada otomatis --}}
<x-badge nada="merah">Stok habis</x-badge>
<x-alert jenis="error">{{ $message }}</x-alert>
<x-card nada="biru">...</x-card>
<x-empty-state :aksi-href="route('buyer.needs.create')" aksi-label="Buat kebutuhan">Belum ada kebutuhan.</x-empty-state>
<x-stat label="Permintaan menunggu jawaban" :nilai="$permintaanMenunggu" :href="route('provider.requests.index')" />
<x-form.textarea name="note" label="Catatan untuk penyedia" hint="Opsional" />
<x-form.checkbox name="uniform_color" label="Semua kain harus sama warnanya" :checked="$criteria->uniformColor" />
<form method="POST" action="..." data-konfirmasi="Hapus penawaran ini?">...</form>
<table class="tabel-responsif">... <td data-label="Stok">4 kg</td> ...</table>
```

## Catatan
- Halaman per fitur belum didesain ulang (itu Tahap 2–8), tapi semuanya sudah memakai layout baru. Di ponsel 360px, tabel lama di "Penawaran saya" dan "Pengguna" (admin) masih melebar; nanti diganti `.tabel-responsif` di Tahap 3 dan 8.
- Dialog konfirmasi baru aktif untuk form yang diberi `data-konfirmasi`. Form lama masih memakai `confirm()` sampai halamannya didesain ulang.
- Tidak ada perubahan controller, route, model, tes lama, README, atau landing page.
