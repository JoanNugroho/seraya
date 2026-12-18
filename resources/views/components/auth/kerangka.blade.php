@props(['judul', 'halaman', 'deskripsi' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $halaman }} · SERAYA</title>
    @include('partials.favicon')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/aplikasi.js'])
</head>
<body class="halaman-akun">
    <header class="menu-akun">
        <a href="{{ route('landing') }}" class="label-beranda lilit-benang">
            <svg class="perca-beranda" viewBox="19.35 13.75 161.3 62.5" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <pattern id="kotak-beranda" width="12" height="12" patternUnits="userSpaceOnUse">
                        <path d="M3 0V12M0 3H12" stroke="white" stroke-opacity=".27" stroke-width="6"/>
                        <path d="M9 0V12M0 9H12" stroke="var(--color-teal)" stroke-opacity=".08" stroke-width=".8"/>
                    </pattern>
                    <path id="potongan-beranda" d="M8 16L43 13 76 15 113 12 163 10 191 27 189 49 192 72 158 74 118 73 72 77 35 78 9 61 11 42Z"/>
                </defs>
                <use href="#potongan-beranda" fill="currentColor" pointer-events="fill"/>
                <use href="#potongan-beranda" fill="url(#kotak-beranda)"/>
                {{-- Tusuk pendek tanpa garis keliling mengikuti tepi kain. --}}
                <path fill="none" stroke="#91BCCA" stroke-width="1.2" stroke-linecap="round"
                      vector-effect="non-scaling-stroke" shape-rendering="geometricPrecision" d="
                    M14.17 19.69 Q12.77 14.99 14.93 14.40 M24.75 18.78 Q23.34 14.08 25.50 13.50
                    M35.32 17.87 Q33.92 13.18 36.08 12.59 M45.34 17.35 Q44.56 12.49 46.80 12.23
                    M55.88 17.99 Q55.18 13.14 57.40 12.87 M66.48 18.63 Q65.77 13.78 67.99 13.51
                    M77.50 19.09 Q76.32 14.37 78.45 13.80 M88.24 18.22 Q86.86 13.52 89.02 12.94
                    M98.82 17.36 Q97.44 12.66 99.60 12.08 M109.40 16.51 Q108.02 11.80 110.18 11.23
                    M119.82 15.93 Q118.63 11.17 120.82 10.69 M130.43 15.51 Q129.24 10.75 131.42 10.26
                    M141.03 15.08 Q139.84 10.33 142.03 9.84 M151.64 14.66 Q150.45 9.90 152.63 9.41
                    M161.41 14.18 Q161.11 9.48 163.51 9.18 M169.10 18.62 Q170.74 14.00 172.83 14.80
                    M178.17 24.13 Q179.81 19.50 181.90 20.30 M186.60 29.15 Q188.90 25.02 191.28 26.10
                    M186.02 35.36 Q190.89 34.80 191.09 37.02 M185.06 45.97 Q189.93 45.37 190.14 47.54
                    M185.86 57.39 Q190.49 55.77 191.17 57.90 M187.23 67.91 Q191.86 66.30 192.54 68.43
                    M185.82 68.16 Q187.10 72.89 184.93 73.42 M175.23 68.78 Q176.51 73.51 174.33 74.04
                    M164.63 69.40 Q165.91 74.14 163.74 74.66 M154.38 69.71 Q155.27 74.53 153.05 74.88
                    M143.77 69.44 Q144.65 74.27 142.44 74.61 M133.16 69.18 Q134.04 74.00 131.83 74.35
                    M122.55 68.91 Q123.43 73.74 121.22 74.08 M111.49 69.35 Q112.91 74.05 110.75 74.63
                    M100.92 70.27 Q102.33 74.96 100.18 75.55 M90.35 71.19 Q91.76 75.88 89.60 76.47
                    M79.77 72.11 Q81.19 76.80 79.03 77.39 M69.42 72.87 Q70.58 77.64 68.38 78.10
                    M58.83 73.15 Q59.96 77.93 57.77 78.38 M48.22 73.44 Q49.35 78.21 47.16 78.67
                    M37.72 73.73 Q38.74 78.50 36.41 78.95 M30.70 70.17 Q28.91 74.73 26.85 73.87
                    M21.82 64.36 Q20.03 68.93 17.97 68.06 M13.49 58.99 Q11.14 63.12 8.80 61.97
                    M14.08 52.83 Q9.21 53.32 9.04 51.09 M15.18 41.78 Q10.31 42.81 9.84 40.69
                    M13.94 30.81 Q9.28 32.35 8.63 30.21 M12.72 20.26 Q8.07 21.81 7.42 19.67"/>
            </svg>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 12H4m7-7-7 7 7 7"/>
            </svg>
            Beranda
            {{-- Benang merah yang melilit saat disorot, sama seperti tombol hero (components/benang-lilit.blade.php) --}}
            <x-benang-lilit />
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
        <a class="mx-auto flex min-h-12 w-fit items-center" href="{{ route('landing') }}" aria-label="SERAYA, ke beranda">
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
