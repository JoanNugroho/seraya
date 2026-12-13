@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="max-w-md">
        <h1 class="mb-6 text-3xl">Masuk</h1>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" autofocus />
            <x-form.field name="password" label="Password" type="password" required autocomplete="current-password" />

            <label class="mb-6 flex items-center gap-2">
                <input type="checkbox" name="remember" value="1" class="size-5"> Ingat saya
            </label>

            <x-button type="submit">Masuk</x-button>
        </form>

        <p class="mt-6">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
@endsection
