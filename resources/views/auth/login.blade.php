<x-auth.kerangka halaman="Masuk" judul="Selamat datang kembali!" deskripsi="Masuk ke akun SERAYA kamu.">
    @if ($errors->any())
        <p role="alert" class="sr-only">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <x-form.field name="email" label="Email" type="email" autocomplete="email" placeholder="nama@email.com" required>
            <x-slot:awalan>
                <svg width="21" height="21" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="4"/><path d="m3 6 8 6a2 2 0 0 0 2 0l8-6"/>
                </svg>
            </x-slot:awalan>
        </x-form.field>
        <x-form.password name="password" label="Password" required autocomplete="current-password" placeholder="Password kamu" />
        <x-form.checkbox name="remember" label="Ingat saya di perangkat ini" class="-mt-3" />

        <x-button type="submit" class="w-full">Masuk <x-ikon nama="panah" ukuran="size-4" /></x-button>
    </form>

    <x-slot:bawah>
        Belum punya akun? <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center">Daftar sekarang</a>
    </x-slot:bawah>
</x-auth.kerangka>
