<?php

/**
 * Pintu masuk SERAYA di Vercel (runtime vercel-php).
 *
 * Disk fungsi Vercel read-only, hanya /tmp yang bisa ditulis. Jadi folder
 * storage dan semua cache Laravel dialihkan ke /tmp sebelum aplikasi jalan.
 * Nilai di bawah hanya default: Environment Variables di dashboard Vercel
 * tetap menang kalau diisi.
 */
$storage = '/tmp/storage';

foreach ([
    "$storage/app/public",
    "$storage/framework/cache/data",
    "$storage/framework/sessions",
    "$storage/framework/views",
    "$storage/logs",
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

$defaults = [
    'LARAVEL_STORAGE_PATH' => $storage,
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => "$storage/framework/views",
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'database',
    'CACHE_STORE' => 'database',
    'QUEUE_CONNECTION' => 'sync',
];

// Integrasi Neon di Vercel otomatis mengisi DATABASE_URL. Laravel membaca DB_URL,
// jadi kalau DB_URL tidak diisi manual, pakai DATABASE_URL dan koneksi pgsql.
if (getenv('DATABASE_URL') !== false && getenv('DB_URL') === false) {
    $defaults['DB_URL'] = getenv('DATABASE_URL');
    $defaults['DB_CONNECTION'] = 'pgsql';
}

foreach ($defaults as $key => $value) {
    if (getenv($key) === false && ! isset($_ENV[$key])) {
        putenv("$key=$value");
        $_ENV[$key] = $_SERVER[$key] = $value;
    }
}

// public/index.php sengaja tidak di-deploy (.vercelignore) supaya tidak tersaji sebagai file statis di "/".
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
(require_once __DIR__.'/../bootstrap/app.php')->handleRequest(Illuminate\Http\Request::capture());
