@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <x-auth.kerangka judul="Masuk" deskripsi="Masuk untuk mengelola material, kebutuhan, atau permintaan pengadaanmu.">
        @if ($errors->any())
            <x-alert jenis="error" class="mb-6">{{ $errors->first() }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" autofocus />
            <x-form.password name="password" label="Password" required autocomplete="current-password" />

            <x-form.checkbox name="remember" label="Ingat saya di perangkat ini" class="mb-6" />

            <x-button type="submit" class="w-full sm:w-auto">Masuk</x-button>
        </form>

        <x-slot:bawah>
            Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-teal">Daftar sebagai penyedia atau pengrajin</a>
        </x-slot:bawah>
    </x-auth.kerangka>
@endsection
