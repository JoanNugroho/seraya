{{--
    Layout halaman aplikasi (setelah login) dan halaman masuk/daftar.
    Menu per peran ada di <x-app.nav>; komponen dasar di resources/views/components.
--}}
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SERAYA') · SERAYA</title>
        {{-- Tanda JS aktif: panel yang bisa dilipat (mis. filter katalog di ponsel) baru dilipat kalau JS berjalan --}}
        <script>document.documentElement.classList.add('js');</script>

        @php($dasbor = request()->routeIs('admin.dashboard', 'provider.dashboard', 'buyer.dashboard'))
        @unless ($dasbor)
            @fonts
            {{-- Cabinet Grotesk (Fontshare, lisensi gratis ITF) untuk header, sama seperti landing --}}
            <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
            <link rel="preconnect" href="https://cdn.fontshare.com" crossorigin>
            <link rel="preload" as="style" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
            <noscript><link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@500,700,800&display=swap"></noscript>
        @endunless
        @vite(['resources/css/app.css', 'resources/js/aplikasi.js'])
        @auth
            <link rel="stylesheet" href="{{ asset('css/rak-v23.css') }}">
            <link rel="stylesheet" href="{{ asset('css/menu-v29.css') }}">
            @if ($dasbor)
                <link rel="stylesheet" href="{{ asset('css/kartu-v27.css') }}">
            @else
                <script defer src="{{ asset('js/rak-v23.js') }}"></script>
            @endif
        @endauth
    </head>
    <body data-seraya="v15" data-peran="{{ auth()->user()?->role->value }}" @class(['flex min-h-dvh flex-col', 'dasbor' => $dasbor, 'db-page' => request()->routeIs('buyer.*', 'provider.*', 'admin.*', 'marketplace.*'), 'koleksi' => request()->routeIs('admin.categories.*', 'admin.users.*', 'admin.reports.*', 'marketplace.*', 'buyer.needs.*', 'buyer.procurement.*', 'buyer.matching.*', 'provider.offers.*', 'provider.requests.*'), 'ruang' => request()->routeIs('buyer.*', 'provider.*')])>
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:font-semibold">Langsung ke konten</a>

        <header class="sticky top-0 z-30 border-b border-garis bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-18 w-[min(1180px,100%-32px)] items-center gap-3 font-nav sm:gap-4">
                <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" aria-label="SERAYA, ke {{ auth()->check() ? 'dashboard' : 'beranda' }}" class="flex-none">
                    <x-logo prioritas />
                </a>

                @auth
                    <nav aria-label="Menu aplikasi" class="hidden flex-1 lg:block">
                        <x-app.nav />
                    </nav>

                    <div class="ml-auto hidden items-center gap-2 lg:flex">
                        <a href="{{ route('profile.edit') }}" aria-label="Profil {{ auth()->user()->name }}, {{ auth()->user()->role->label() }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif
                           class="nav-app flex min-h-12 flex-col justify-center rounded-2xl px-2 xl:px-4 text-right leading-tight no-underline">
                            @if (request()->routeIs('buyer.*', 'provider.*', 'admin.*', 'marketplace.*'))
                                <span class="db-avatar" title="{{ auth()->user()->name }}">{{ mb_strtoupper(mb_substr(preg_replace('/^Data contoh – /u', '', auth()->user()->name),0,1)) }}</span>
                            @else
                            <span class="max-w-32 xl:max-w-64 truncate text-base font-bold text-tinta">{{ auth()->user()->name }}</span>
                            <span class="font-sans text-sm text-abu">{{ auth()->user()->role->label() }} · Profil</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button type="submit" variant="kedua" class="min-h-12! text-base!">Keluar</x-button>
                        </form>
                    </div>

                    <button type="button" data-menu-tombol aria-expanded="false" aria-controls="menu-ponsel"
                            class="ml-auto inline-flex min-h-12 items-center gap-2 rounded-full px-5 text-lg font-bold text-teal ring-[1.5px] ring-garis ring-inset lg:hidden">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
                        Menu
                    </button>
                @else
                    <nav aria-label="Menu tamu" class="ml-auto flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif
                           class="nav-app flex min-h-12 items-center rounded-full px-3 text-[17px] font-bold text-teal no-underline sm:px-4">Masuk</a>
                        <x-button :href="route('register')" :aria-current="request()->routeIs('register') ? 'page' : null" class="min-h-12! px-5! text-[17px]! sm:px-6.5!">Daftar</x-button>
                    </nav>
                @endauth
            </div>

            @auth
                <div id="menu-ponsel" hidden class="border-t border-garis bg-white lg:hidden">
                    <nav aria-label="Menu aplikasi" class="mx-auto w-[min(1180px,100%-32px)] py-3 font-nav">
                        <x-app.nav ponsel />
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-garis pt-3">
                            <a href="{{ route('profile.edit') }}" aria-label="Profil {{ auth()->user()->name }}, {{ auth()->user()->role->label() }}" class="flex min-h-12 flex-col justify-center no-underline">
                                <span class="font-bold text-tinta">{{ auth()->user()->name }}</span>
                                <span class="font-sans text-sm text-abu">{{ auth()->user()->role->label() }} · Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-button type="submit" variant="kedua">Keluar</x-button>
                            </form>
                        </div>
                    </nav>
                </div>
            @endauth
        </header>

        <main id="konten" tabindex="-1" class="mx-auto w-[min(1180px,100%-32px)] flex-1 py-8 outline-none sm:py-10">
            @if (session('status'))
                <x-alert jenis="sukses" class="mb-6">{{ session('status') }}</x-alert>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-garis py-6 text-sm text-abu">
            <div class="mx-auto flex w-[min(1180px,100%-32px)] flex-wrap justify-between gap-2">
                <span>SERAYA · Every Fiber Holds Potential</span>
                <span>Prototype Techcomfest 2027, JARtim UMS</span>
            </div>
        </footer>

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
