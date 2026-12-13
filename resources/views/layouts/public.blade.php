<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SERAYA — Every Fiber Holds Potential')</title>
        <meta name="description" content="@yield('description', 'SERAYA: platform pengadaan material tekstil untuk UMKM kreatif dengan Collective Fabric Matching.')">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="sticky top-0 z-20 border-b border-teal/10 bg-krem/90 backdrop-blur">
            <div class="mx-auto grid h-19 w-[min(1160px,100%-48px)] grid-cols-[1fr_auto_1fr] items-center gap-x-6">
                <a href="{{ route('landing') }}" aria-label="SERAYA, ke beranda" class="justify-self-start">
                    <x-logo />
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:block">
                    <ul class="nav-glide flex gap-1.5">
                        @foreach (['#fitur' => 'Fitur', '#cara-kerja' => 'Cara kerja', '#penyedia' => 'Untuk penyedia', '#dampak' => 'Dampak'] as $href => $label)
                            <li>
                                <a href="{{ $href }}" class="block rounded-full px-3.5 py-2.5 text-[15px] leading-normal font-semibold tracking-[0.005em] no-underline hover:bg-biru-tipis">{{ $label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                <div class="col-start-3 flex items-center gap-2.5 justify-self-end">
                    <a href="#" class="hidden px-3 py-2.5 text-[15px] font-semibold tracking-[0.01em] text-teal no-underline sm:block">Masuk</a>
                    <x-button href="#" size="sm" class="text-[15px]! tracking-[0.01em]"><span class="block [text-box:trim-both_cap_alphabetic]">Daftar</span></x-button>
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="pt-18 pb-10">
            <div class="mx-auto w-[min(1160px,100%-48px)]">
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.4fr_repeat(3,1fr)]">
                    <div>
                        <x-logo />
                        <p class="mt-3.5 max-w-[34ch] text-[15px] text-abu">Serat dan daya. Platform pengadaan material tekstil untuk UMKM kreatif.</p>
                    </div>
                    @foreach ([
                        'Produk' => ['#fitur' => 'Fitur', '#cara-kerja' => 'Cara kerja', '#' => 'Marketplace'],
                        'Pengguna' => ['#' => 'Pengrajin dan UMKM', '#penyedia' => 'Penyedia material', '#dampak' => 'Dampak'],
                        'Tim' => ['#tim' => 'JARtim', '#ums' => 'Universitas Muhammadiyah Surakarta'],
                    ] as $judul => $tautan)
                        <div>
                            <h4 class="mb-3.5 text-[15px] font-semibold text-teal">{{ $judul }}</h4>
                            <ul class="grid gap-2 text-[15px]">
                                @foreach ($tautan as $href => $label)
                                    <li><a href="{{ $href }}" class="text-abu no-underline hover:text-teal">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                <div class="mt-14 flex flex-wrap justify-between gap-3 border-t border-garis pt-6 text-sm text-abu">
                    <span>SERAYA, prototype untuk Techcomfest 2027</span>
                    <span>Data pada halaman ini adalah contoh ilustrasi.</span>
                </div>
            </div>
        </footer>
    </body>
</html>
