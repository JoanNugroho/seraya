<?php

/**
 * Dijalankan otomatis oleh runtime vercel-php saat build di Vercel
 * (lewat script "vercel" di composer.json), bukan di laptop.
 *
 * - Selalu: php artisan migrate --force, supaya tabel di Postgres ikut versi kode.
 * - Hanya kalau SEED_SAAT_DEPLOY=1: isi kategori + data contoh (aman diulang).
 *   Isi juga SEED_DEMO_PASSWORD supaya password akun data contoh tetap.
 *
 * Alamat database diambil dari DB_URL, atau dari variabel yang diisi otomatis
 * oleh integrasi Neon (DATABASE_URL_UNPOOLED lebih dulu, karena migrate
 * sebaiknya tidak lewat connection pooler). Kalau semuanya kosong, langkah
 * database dilewati agar build tidak gagal.
 */
$root = dirname(__DIR__);

$url = '';
foreach (['DB_URL', 'DATABASE_URL_UNPOOLED', 'DATABASE_URL'] as $key) {
    if ((string) getenv($key) !== '') {
        $url = (string) getenv($key);
        break;
    }
}

if ($url === '') {
    fwrite(STDERR, "[SERAYA] Alamat database kosong: migrate dilewati.\n");
    exit(0);
}

putenv("DB_URL=$url");
if (getenv('DB_CONNECTION') === false) {
    putenv('DB_CONNECTION=pgsql');
}

putenv('LOG_CHANNEL=stderr');

$artisan = function (string $args) use ($root): void {
    $cmd = escapeshellarg(PHP_BINARY).' '.escapeshellarg("$root/artisan").' '.$args;
    passthru($cmd, $code);
    if ($code !== 0) {
        fwrite(STDERR, "[SERAYA] Gagal: artisan $args\n");
        exit($code);
    }
};

$artisan('migrate --force --no-interaction');

if (getenv('SEED_SAAT_DEPLOY') === '1') {
    $artisan('db:seed --force --no-interaction');
}
