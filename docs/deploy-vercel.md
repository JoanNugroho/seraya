# Deploy SERAYA ke Vercel

SERAYA berjalan di Vercel memakai runtime komunitas `vercel-php@0.8.0` (PHP 8.4) dan database Postgres dari Neon (gratis, lewat tab Storage di Vercel).

## File yang terlibat

| File | Fungsi |
| --- | --- |
| `vercel.json` | Build aset Vite (`npm run build`), folder `public` jadi file statis, semua request lain diarahkan ke `api/index.php`. Region `sin1` (Singapura). |
| `api/index.php` | Pintu masuk fungsi PHP. Mengalihkan storage dan cache Laravel ke `/tmp` (disk Vercel read-only) dan memakai `DATABASE_URL` dari Neon. |
| `deploy/vercel-build.php` | Dijalankan saat build lewat script `vercel` di `composer.json`: `migrate --force`, dan `db:seed` kalau `SEED_SAAT_DEPLOY=1`. |
| `.vercelignore` | File yang tidak perlu diunggah (vendor, node_modules, tests, docs). |

## Langkah pertama kali

1. Commit dan push perubahan ini ke `main`.
2. Di Vercel (tim **jar-tim**): **Add New → Project → Import** repo `JoanNugroho/seraya`. Framework Preset: **Other**. Biarkan Build/Output default (sudah diatur `vercel.json`).
3. Sebelum Deploy, buka **Environment Variables** dan isi:
   - `APP_KEY` = hasil `php artisan key:generate --show` di laptop.
   - `APP_URL` = alamat Vercel nanti, mis. `https://seraya.vercel.app` (boleh diisi setelah deploy pertama).
   - `SEED_SAAT_DEPLOY` = `1` (hanya untuk deploy pertama).
   - `SEED_DEMO_PASSWORD` = password untuk akun data contoh (bebas, jangan `123`).
4. Klik **Deploy**. Deploy pertama boleh gagal di bagian database karena Neon belum ada; lanjut ke langkah 5.
5. Tab **Storage → Create Database → Neon (Postgres)**, hubungkan ke project ini (semua environment). Vercel otomatis menambah `DATABASE_URL` dan `DATABASE_URL_UNPOOLED`.
6. **Deployments → ⋯ → Redeploy**. Build kali ini menjalankan migrate dan seed.
7. Setelah berhasil, hapus `SEED_SAAT_DEPLOY` supaya data contoh tidak ditimpa tiap deploy.

Setelah itu setiap `git push` ke `main` otomatis deploy ulang.

## Batasan yang perlu diingat

- Foto material yang diunggah belum tersimpan permanen: disk Vercel hanya `/tmp` dan hilang saat fungsi tidur. Perlu penyimpanan objek (mis. Cloudflare R2 atau Supabase Storage) kalau fitur unggah foto mau dipakai di versi online.
- `vercel-php` adalah runtime komunitas, bukan buatan resmi Vercel.
- Akun data contoh: `admin@`, `pengrajin@`, `penyedia.a@` s.d. `penyedia.d@contoh.seraya.test` dengan password dari `SEED_DEMO_PASSWORD`. Semua isinya berlabel "Data contoh".
