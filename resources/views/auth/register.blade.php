@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="max-w-md">
        <h1 class="mb-6 text-3xl">Daftar</h1>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <fieldset class="mb-4">
                <legend class="mb-1 font-semibold">Saya mendaftar sebagai</legend>
                @foreach ($roles as $role)
                    <label class="mr-6 inline-flex min-h-12 items-center gap-2">
                        <input type="radio" name="role" value="{{ $role->value }}" class="size-5" @checked(old('role') === $role->value)>
                        {{ $role->label() }}
                    </label>
                @endforeach
                @error('role')
                    <p class="mt-1 text-base text-merah-tombol">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-form.field name="name" label="Nama" required autocomplete="name" />
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" />
            <x-form.field name="phone" label="Nomor telepon (opsional)" type="tel" autocomplete="tel" />
            <x-form.field name="location" label="Lokasi (kota/kecamatan)" required />
            <x-form.field name="password" label="Password (minimal 8 karakter)" type="password" required autocomplete="new-password" />
            <x-form.field name="password_confirmation" label="Ulangi password" type="password" required autocomplete="new-password" />

            <x-button type="submit">Daftar</x-button>
        </form>

        <p class="mt-6">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection
