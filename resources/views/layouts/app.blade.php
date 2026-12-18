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
        @include('partials.favicon')
        {{-- Tanda JS aktif: panel yang bisa dilipat (mis. filter katalog di ponsel) baru dilipat kalau JS berjalan --}}
        <script>document.documentElement.classList.add('js');</script>
        {{-- Foto unggahan yang gagal dimuat diganti label "Foto tidak tersedia", bukan ikon gambar rusak + teks alt.
             Dipasang di <head> (fase capture) supaya error gambar yang terjadi sebelum skrip lain jalan tetap tertangkap. --}}
        <script>
            document.addEventListener('error', function (e) {
                var img = e.target;
                if (!(img instanceof HTMLImageElement) || !/\/(foto-material|storage)\//.test(img.currentSrc || img.src)) return;
                var ganti = document.createElement('span');
                ganti.className = 'foto-gagal ' + img.className;
                ganti.setAttribute('role', 'img');
                ganti.setAttribute('aria-label', 'Foto tidak tersedia');
                ganti.innerHTML = '<span class="label-tanpa-foto"><span>Foto tidak tersedia</span></span>';
                img.replaceWith(ganti);
            }, true);
        </script>

        @php($dasbor = request()->routeIs('admin.dashboard', 'provider.dashboard', 'buyer.dashboard'))
        @php($profil = request()->routeIs('profile.edit'))
        @php($studio = $profil || request()->routeIs('buyer.*', 'provider.*', 'admin.*', 'marketplace.*', 'notifications.*'))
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
            @if ($profil)
                <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
            @endif
            @if ($dasbor)
                <link rel="stylesheet" href="{{ asset('css/kartu-v27.css') }}">
            @else
                <script defer src="{{ asset('js/rak-v23.js') }}"></script>
            @endif
            @if (request()->routeIs('provider.dashboard', 'provider.offers.index', 'provider.requests.index'))
                <link rel="stylesheet" href="{{ asset('css/penyedia-v57.css') }}">
            @endif
            @if (request()->routeIs('buyer.dashboard', 'buyer.needs.index', 'buyer.needs.show', 'buyer.matching.show', 'buyer.procurement.index', 'buyer.procurement.show', 'buyer.plans.*'))
                <link rel="stylesheet" href="{{ asset('css/pengrajin-v60.css') }}">
                <script defer src="{{ asset('js/pengrajin-v60.js') }}"></script>
            @endif
        @endauth
        @stack('styles')
    </head>
    <body data-seraya="v15" data-peran="{{ auth()->user()?->role->value }}" @class(['flex min-h-dvh flex-col', 'dasbor' => $dasbor, 'db-page' => $studio, 'koleksi' => request()->routeIs('admin.categories.*', 'admin.users.*', 'admin.reports.*', 'marketplace.*', 'buyer.needs.*', 'buyer.procurement.*', 'buyer.matching.*', 'provider.offers.*', 'provider.requests.*'), 'ruang' => request()->routeIs('buyer.*', 'provider.*')])>
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:font-semibold">Langsung ke konten</a>

        @auth
            @php($namaMenu = (request()->routeIs('provider.*') || (request()->routeIs('notifications.*') && auth()->user()->role === App\Enums\UserRole::Provider)) ? App\Support\TampilanPenyedia::nama(auth()->user()) : auth()->user()->name)
            @php($belumDibaca = auth()->user()->unreadNotifications()->count())
            @php($labelLonceng = "Notifikasi, {$belumDibaca} belum dibaca")
            @php($lonceng = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9a6 6 0 0 1 12 0c0 6 2.5 7.5 2.5 7.5h-17S6 15 6 9z"/><path d="M10 20a2 2 0 0 0 4 0"/></svg>')
        @endauth
        <header class="sticky top-0 z-30 border-b border-garis bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-18 w-[min(1180px,100%-32px)] items-center gap-3 font-nav sm:gap-4">
                <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" aria-label="SERAYA, ke {{ auth()->check() ? 'dashboard' : 'beranda' }}" class="flex min-h-12 flex-none items-center">
                    <x-logo prioritas />
                </a>

                @auth
                    <nav aria-label="Menu aplikasi" class="hidden flex-1 lg:block">
                        <x-app.nav :studio="$studio" />
                    </nav>

                    <div class="ml-auto hidden items-center gap-2 lg:flex">
                        <a href="{{ route('notifications.index') }}" aria-label="{{ $labelLonceng }}" @if (request()->routeIs('notifications.*')) aria-current="page" @endif
                           class="nav-app relative flex size-12 items-center justify-center rounded-full text-teal no-underline">
                            {!! $lonceng !!}
                            @if ($belumDibaca > 0)<span aria-hidden="true" class="absolute top-1 right-0.5 min-w-5 rounded-full bg-merah-tombol px-1 text-center text-xs leading-5 font-bold text-white">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>@endif
                        </a>
                        <a href="{{ route('profile.edit') }}" @if ($studio) aria-label="Profil {{ $namaMenu }}, {{ auth()->user()->role->label() }}" @endif @if ($profil) aria-current="page" @endif
                           class="nav-app flex min-h-12 flex-col justify-center rounded-2xl px-2 xl:px-4 text-right leading-tight no-underline">
                            @if ($studio)
                                <span class="db-avatar" title="{{ $namaMenu }}">{{ mb_strtoupper(mb_substr(preg_replace('/^Data contoh – /u', '', $namaMenu),0,1)) }}</span>
                            @else
                            <span class="max-w-32 xl:max-w-64 truncate text-base font-bold text-tinta">{{ $namaMenu }}</span>
                            <span class="font-sans text-sm text-abu">{{ auth()->user()->role->label() }} · Profil</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button type="submit" variant="kedua" class="min-h-12! text-base!">Keluar</x-button>
                        </form>
                    </div>

                    <a href="{{ route('notifications.index') }}" aria-label="{{ $labelLonceng }}" @if (request()->routeIs('notifications.*')) aria-current="page" @endif
                       class="nav-app relative ml-auto flex size-12 flex-none items-center justify-center rounded-full text-teal no-underline lg:hidden">
                        {!! $lonceng !!}
                        @if ($belumDibaca > 0)<span aria-hidden="true" class="absolute top-1 right-0.5 min-w-5 rounded-full bg-merah-tombol px-1 text-center text-xs leading-5 font-bold text-white">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>@endif
                    </a>
                    <button type="button" data-menu-tombol aria-expanded="false" aria-controls="menu-ponsel"
                            class="inline-flex min-h-12 items-center gap-2 rounded-full px-5 text-lg font-bold text-teal ring-[1.5px] ring-garis ring-inset lg:hidden">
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
                        <x-app.nav ponsel :studio="$studio" />
                        <a href="{{ route('notifications.index') }}" aria-label="{{ $labelLonceng }}" @if (request()->routeIs('notifications.*')) aria-current="page" @endif
                           class="nav-app mt-1 flex min-h-12 items-center gap-3 rounded-full px-4 text-lg font-bold no-underline">
                            {!! $lonceng !!}
                            Notifikasi
                            @if ($belumDibaca > 0)<span aria-hidden="true" class="min-w-6 rounded-full bg-merah-tombol px-1.5 text-center text-sm leading-6 font-bold text-white">{{ $belumDibaca > 99 ? '99+' : $belumDibaca }}</span>@endif
                        </a>
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-garis pt-3">
                            <a href="{{ route('profile.edit') }}" @if ($profil) aria-current="page" @endif class="flex min-h-12 flex-col justify-center no-underline">
                                <span class="font-bold text-tinta">{{ $namaMenu }}</span>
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
                <span>Techcomfest 2027, JARtim UMS</span>
            </div>
        </footer>

        @if (request()->routeIs('buyer.matching.show', 'provider.requests.index', 'provider.dashboard')
            && ! \App\Support\NomorWhatsApp::valid(auth()->user()->phone))
            @include('profile._lengkapi-whatsapp')
        @endif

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
