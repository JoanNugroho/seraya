@props(['judul', 'halaman', 'deskripsi' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $halaman }} · SERAYA</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/aplikasi.js'])
</head>
<body class="halaman-akun">
    <header class="menu-akun">
        <a href="{{ route('landing') }}" class="inline-flex min-h-12 items-center gap-2 font-semibold text-teal hover:underline">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 12H4m7-7-7 7 7 7"/>
            </svg>
            Kembali ke beranda
        </a>
    </header>

    <div class="alas-kain" aria-hidden="true"></div>
    <main {{ $attributes->class('kartu-akun') }}>
        <div class="latar-perca" aria-hidden="true">
            <div class="perca kiri">
                <i class="kotak-merah"></i>
                <i class="kain-denim"></i>
                <i class="kain-lurik"></i>
                <i class="polkadot"></i>
            </div>
            <div class="perca kanan">
                <i class="kain-lurik"></i>
                <i class="polkadot"></i>
                <i class="kotak-merah"></i>
                <i class="kain-denim"></i>
            </div>
        </div>
        <a class="mx-auto block w-fit" href="{{ route('landing') }}" aria-label="SERAYA, ke beranda">
            <x-logo prioritas />
        </a>
        <h1 class="mt-5 text-center">{{ $judul }}</h1>
        @if ($deskripsi)
            <p class="mt-2 mb-6 text-center text-abu">{{ $deskripsi }}</p>
        @endif

        @if (session('status'))
            <x-alert jenis="sukses" class="mb-5">{{ session('status') }}</x-alert>
        @endif
        {{ $slot }}

        <p class="mt-5 text-center">{{ $bawah }}</p>
    </main>
</body>
</html>
