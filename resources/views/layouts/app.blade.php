{{--
    Layout sederhana untuk halaman aplikasi (setelah login dan halaman auth).
    Sengaja polos: tampilan final dikerjakan tim UI.
--}}
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'SERAYA') · SERAYA</title>
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <header class="border-b border-garis bg-white">
            <div class="mx-auto flex w-[min(1100px,100%-32px)] flex-wrap items-center justify-between gap-4 py-3">
                <a href="{{ route('landing') }}" class="font-serif text-2xl text-teal no-underline">SERAYA.</a>

                @auth
                    <nav aria-label="Navigasi akun" class="flex flex-wrap items-center gap-4 text-base">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('marketplace.index') }}">Katalog</a>
                        @if (auth()->user()->isRole(\App\Enums\UserRole::Provider))
                            <a href="{{ route('provider.offers.index') }}">Penawaran saya</a>
                            <a href="{{ route('provider.requests.index') }}">Permintaan masuk</a>
                        @elseif (auth()->user()->isRole(\App\Enums\UserRole::Buyer))
                            <a href="{{ route('buyer.needs.index') }}">Kebutuhan saya</a>
                            <a href="{{ route('buyer.procurement.index') }}">Permintaan saya</a>
                        @elseif (auth()->user()->isAdmin())
                            <a href="{{ route('admin.categories.index') }}">Kategori</a>
                            <a href="{{ route('admin.users.index') }}">Pengguna</a>
                            <a href="{{ route('admin.reports.index') }}">Laporan</a>
                        @endif
                        <a href="{{ route('profile.edit') }}">Profil</a>
                        <span class="text-abu">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="min-h-12 underline">Keluar</button>
                        </form>
                    </nav>
                @else
                    <nav aria-label="Navigasi tamu" class="flex gap-4 text-base">
                        <a href="{{ route('login') }}">Masuk</a>
                        <a href="{{ route('register') }}">Daftar</a>
                    </nav>
                @endauth
            </div>
        </header>

        <main class="mx-auto w-[min(1100px,100%-32px)] py-8">
            @if (session('status'))
                <p role="status" class="mb-6 rounded-lg bg-biru-tipis px-4 py-3">{{ session('status') }}</p>
            @endif

            @yield('content')
        </main>
    </body>
</html>
