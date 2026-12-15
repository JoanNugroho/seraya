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
        <a href="{{ route('landing') }}" class="label-beranda">
            <svg class="perca-beranda" viewBox="0 0 184 60" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <pattern id="kotak-beranda" width="12" height="12" patternUnits="userSpaceOnUse">
                        <path d="M3 0V12M0 3H12" stroke="white" stroke-opacity=".27" stroke-width="6"/>
                        <path d="M9 0V12M0 9H12" stroke="var(--color-teal)" stroke-opacity=".08" stroke-width=".8"/>
                    </pattern>
                    <path id="potongan-beranda" d="M1 4L18 6 28 3 41 5 55 3 67 5 84 2 96 4 112 2 124 4 140 1 155 3 168 1 183 3
                        180 14 183 24 180 33 182 42 163 56 149 54 137 57 123 55 109 58 96 56 82 59 66 56 53 59 40 57 26 59 18 57 6 58
                        7 47 3 37 5 26 2 17 4 11Z"/>
                </defs>
                <use href="#potongan-beranda" fill="currentColor"/>
                <use href="#potongan-beranda" fill="url(#kotak-beranda)"/>
                <path d="M163 56L166 41 182 42Z" fill="var(--color-teal-logo)"/>
                <path d="M163 56L168 43 182 42Z" fill="var(--color-biru-tipis)"/>
                <path d="M158 9Q92 10 12 12L15 50Q66 51 112 49" stroke="var(--color-teal)" stroke-opacity=".68"
                      stroke-dasharray="4 4" stroke-linecap="round" stroke-width="1.2" fill="none"/>
            </svg>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 12H4m7-7-7 7 7 7"/>
            </svg>
            Beranda
            <svg class="jarum-beranda" viewBox="0 0 60 48" fill="none" stroke-linecap="round" aria-hidden="true">
                <defs>
                    <clipPath id="lipatan-kain">
                        <path d="M0 0H60V30H0Z M0 36H60V48H0Z"/>
                    </clipPath>
                </defs>
                <path d="M1 42h5m4 0h4m10 0h6" stroke="var(--color-merah-tombol)" stroke-width="2"/>
                <path d="M18 31Q23 34 29 31M13 36Q18 33 22 36" stroke="white" stroke-opacity=".8" stroke-width="1.5"/>
                <ellipse cx="24" cy="30" rx="4" ry="1.8" fill="currentColor" opacity=".65"/>
                <ellipse cx="18.5" cy="36" rx="2.7" ry="1.2" fill="currentColor" opacity=".55"/>
                <path d="M30 42C50 44 56 23 43 23C30 23 37 38 47 31Q55 25 43 10"
                      stroke="var(--color-merah)" stroke-width="2.1" vector-effect="non-scaling-stroke"/>
                {{-- Lipatan menutupi bagian jarum di antara kedua lubang. --}}
                <g clip-path="url(#lipatan-kain)">
                    <path d="M9 46L40 7Q43 3 46 6Q49 9 45 12Z" fill="var(--color-teal)"/>
                    <path d="M25 28L39 11" stroke="var(--color-biru-tipis)" stroke-width=".95"/>
                    <path d="M41 12L44.5 8" stroke="var(--color-krem)" stroke-width="2"/>
                    <path d="M43 10Q38 4 33 8" stroke="var(--color-merah)" stroke-width="2"/>
                </g>
            </svg>
        </a>
    </header>

    <div class="alas-kain" aria-hidden="true">
        <div class="ombak-kotak"></div>
        <div class="ombak-tenun"></div>
        <div class="ombak-denim"></div>
    </div>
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
