{{--
    Layout halaman aplikasi (setelah login) dan halaman masuk/daftar.
    Dirancang untuk pengguna lanjut usia: huruf besar (kelas skala-besar di <body>), target sentuh >= 56 px,
    menu berikon + tulisan. Desktop: header + pita menu teal. Ponsel: bar menu di bawah layar (mudah dijangkau ibu jari).
    Isi menu per peran ada di <x-app.nav>; komponen dasar di resources/views/components.
--}}
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SERAYA') · SERAYA</title>
        {{-- Tanda JS aktif: panel yang bisa dilipat (mis. filter katalog di ponsel) baru dilipat kalau JS berjalan --}}
        <script>document.documentElement.classList.add('js');</script>

        @fonts
        {{-- Cabinet Grotesk (Fontshare, lisensi gratis ITF) untuk header, sama seperti landing --}}
        <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
        <link rel="preconnect" href="https://cdn.fontshare.com" crossorigin>
        <link rel="preload" as="style" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap"></noscript>
        @vite(['resources/css/app.css', 'resources/js/aplikasi.js'])
    </head>
    <body class="skala-besar flex min-h-dvh flex-col">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:font-semibold">Langsung ke konten</a>

        <header class="border-b border-garis bg-white">
            <div class="mx-auto flex min-h-20 w-[min(1180px,100%-32px)] items-center justify-between gap-3 py-2 font-nav">
                <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" aria-label="SERAYA, ke {{ auth()->check() ? 'dashboard' : 'beranda' }}" class="flex-none">
                    <x-logo prioritas />
                </a>

                @auth
                    @php
                        $nama = auth()->user()->name;
                        $inisial = mb_strtoupper(mb_substr(trim($nama), 0, 1));
                    @endphp
                    <div class="flex items-center gap-2 sm:gap-3">
                        <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif
                           aria-label="Profil {{ $nama }}, {{ auth()->user()->role->label() }}"
                           class="nav-app flex min-h-14 items-center gap-3 rounded-2xl px-2 no-underline sm:px-3">
                            <span aria-hidden="true" class="grid size-11 flex-none place-items-center rounded-full bg-biru font-sans text-xl font-bold text-teal">{{ $inisial }}</span>
                            <span class="hidden min-w-0 text-left leading-tight md:block">
                                <span class="block max-w-[22rem] truncate text-base font-bold text-tinta">{{ $nama }}</span>
                                <span class="block font-sans text-sm text-abu">{{ auth()->user()->role->label() }} · Profil</span>
                            </span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button type="submit" variant="kedua" class="min-h-14! px-5! text-base!">Keluar</x-button>
                        </form>
                    </div>
                @else
                    <nav aria-label="Menu tamu" class="flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif
                           class="nav-app flex min-h-14 items-center rounded-full px-4 text-base font-bold text-teal no-underline">Masuk</a>
                        <x-button :href="route('register')" :aria-current="request()->routeIs('register') ? 'page' : null" class="min-h-14! px-6! text-base!">Daftar</x-button>
                    </nav>
                @endauth
            </div>
        </header>

        @auth
            {{-- Pita menu desktop: tetap terlihat saat halaman digulir --}}
            <nav aria-label="Menu aplikasi" class="sticky top-0 z-30 hidden bg-teal font-nav shadow-[0_6px_16px_-10px_rgb(34_49_47/.6)] lg:block">
                <div class="mx-auto w-[min(1180px,100%-32px)] py-2">
                    <x-app.nav />
                </div>
            </nav>
        @endauth

        <main id="konten" tabindex="-1" @class([
            'mx-auto w-[min(1180px,100%-32px)] flex-1 py-8 outline-none sm:py-10',
            'pb-32 lg:pb-14' => auth()->check(),
        ])>
            @if (session('status'))
                <x-alert jenis="sukses" class="mb-6">{{ session('status') }}</x-alert>
            @endif

            @yield('content')
        </main>

        <footer @class(['border-t border-garis py-6 text-sm text-abu', 'pb-32 lg:pb-6' => auth()->check()])>
            <div class="mx-auto flex w-[min(1180px,100%-32px)] flex-wrap justify-between gap-2">
                <span>SERAYA · Every Fiber Holds Potential</span>
                <span>Prototype Techcomfest 2027, JARtim UMS</span>
            </div>
        </footer>

        @auth
            {{-- Bar menu bawah (ponsel): tombol besar di jangkauan ibu jari --}}
            <nav aria-label="Menu bawah" class="fixed inset-x-0 bottom-0 z-30 border-t-2 border-garis bg-white pb-[env(safe-area-inset-bottom)] font-nav shadow-[0_-8px_20px_-14px_rgb(34_49_47/.5)] lg:hidden">
                <x-app.nav bawah class="mx-auto max-w-2xl" />
            </nav>
        @endauth

        {{-- Dialog konfirmasi bersama untuk <form data-konfirmasi="..."> (lihat resources/js/aplikasi.js) --}}
        <dialog data-dialog-konfirmasi aria-labelledby="konfirmasi-judul" class="dialog-konfirmasi">
            <form method="dialog" class="grid gap-6">
                <p id="konfirmasi-judul" data-pesan class="text-lg font-semibold text-tinta">Lanjutkan?</p>
                <div class="flex flex-wrap justify-end gap-3">
                    <x-button type="submit" variant="kedua" value="batal">Batal</x-button>
                    <x-button type="submit" value="ya" data-tombol-ya>Ya, lanjutkan</x-button>
                </div>
            </form>
        </dialog>
    </body>
</html>
