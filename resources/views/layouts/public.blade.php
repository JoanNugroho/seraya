<!DOCTYPE html>
<html lang="id" class="skala-landing">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SERAYA — Every Fiber Holds Potential')</title>
        @include('partials.favicon')
        <meta name="description" content="@yield('description', 'SERAYA: platform pengadaan material tekstil untuk UMKM kreatif dengan Collective Fabric Matching.')">

        {{-- Tandai lebih awal bahwa kain 3D akan dipakai, supaya jalur kain CSS tidak tampil lalu bergeser (CLS) --}}
        <script>if (!matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('kain-js');</script>

        @fonts
        {{-- Cabinet Grotesk (Fontshare, lisensi gratis ITF) khusus untuk header; dimuat tanpa memblokir render --}}
        <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
        <link rel="preconnect" href="https://cdn.fontshare.com" crossorigin>
        <link rel="preload" as="style" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap"></noscript>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        {{-- Bar putih mengambang; sedikit mengecil saat di-scroll (lihat app.css dan app.js) --}}
        <header data-header class="header-utama sticky top-0 z-20 -mb-19">
            <div class="header-isi mx-auto grid font-nav h-19 w-[min(72.5rem,100%-3rem)] grid-cols-[1fr_auto_1fr] items-center gap-x-6">
                <a href="{{ route('landing') }}" aria-label="SERAYA, ke beranda" class="justify-self-start">
                    <x-logo prioritas />
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:block">
                    <ul class="nav-glide flex gap-1.5">
                        @foreach (['#fitur' => 'Fitur', '#cara-kerja' => 'Cara kerja', '#penyedia' => 'Untuk penyedia', '#dampak' => 'Dampak'] as $href => $label)
                            <li>
                                <a href="{{ $href }}" class="block rounded-full px-4 py-2.5 text-[1.1875rem] xl:text-[1.375rem] leading-normal font-bold tracking-[-0.01em] text-tinta no-underline hover:bg-merah-tombol hover:text-white focus-visible:bg-merah-tombol focus-visible:text-white">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="col-start-3 flex items-center gap-2.5 justify-self-end">
                    @auth
                        <x-button :href="route('dashboard')" size="sm" class="text-[1.1875rem] xl:text-[1.375rem]! px-6! tracking-[0.01em]"><span class="block [text-box:trim-both_cap_alphabetic]">Dashboard</span></x-button>
                    @else
                        {{-- Mobile: tombol garis krem; sm ke atas: tautan teks --}}
                        <x-button :href="route('login')" variant="kedua" size="sm" class="bg-krem! ring-teal! text-[1.1875rem] px-4! tracking-[0.01em] sm:hidden!"><span class="block [text-box:trim-both_cap_alphabetic]">Masuk</span></x-button>
                        <a href="{{ route('login') }}" class="hidden px-3 py-2.5 text-[1.1875rem] xl:text-[1.375rem] font-bold tracking-[0.01em] text-teal no-underline sm:block">Masuk</a>
                        <x-button :href="route('register')" size="sm" class="text-[1.1875rem] xl:text-[1.375rem]! px-4! sm:px-6! tracking-[0.01em]"><span class="block [text-box:trim-both_cap_alphabetic]">Daftar</span></x-button>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer data-kain-akhir class="relative z-[2] pt-18 pb-10">
            <div class="mx-auto w-[min(72.5rem,100%-3rem)]">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.4fr_repeat(3,1fr)]">
                    <div>
                        <x-logo />
                        <p class="mt-3.5 max-w-[34ch] text-[0.9375rem] text-abu">Serat dan daya. Platform pengadaan material tekstil untuk UMKM kreatif.</p>
                    </div>
                    @foreach ([
                        'Produk' => ['#fitur' => 'Fitur', '#cara-kerja' => 'Cara kerja', route('marketplace.index') => 'Marketplace'],
                        'Pengguna' => [route('register', ['peran' => 'buyer']) => 'Pengrajin dan UMKM', '#penyedia' => 'Penyedia material', '#dampak' => 'Dampak'],
                        'Tim' => ['#tim' => 'JARtim', '#ums' => 'Universitas Muhammadiyah Surakarta'],
                    ] as $judul => $tautan)
                        <div>
                            <h4 class="mb-3.5 text-[0.9375rem] font-semibold text-teal">{{ $judul }}</h4>
                            <ul class="grid gap-2 text-[0.9375rem]">
                                @foreach ($tautan as $href => $label)
                                    <li><a href="{{ $href }}" class="text-abu no-underline hover:text-teal">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </footer>
    </body>
</html>
