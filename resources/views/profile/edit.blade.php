@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="max-w-md">
        <h1 class="mb-2 text-3xl">Profil</h1>
        <p class="mb-6 text-abu">{{ $user->email }} · {{ $user->role->label() }}</p>

        <form method="POST" action="{{ route('profile.update') }}" novalidate>
            @csrf
            @method('PATCH')
            <x-form.field name="name" label="Nama" :value="$user->name" required />
            <x-form.field name="phone" label="Nomor telepon (opsional)" type="tel" :value="$user->phone" />
            <x-form.field name="location" label="Lokasi (kota/kecamatan)" :value="$user->location" required />

            <x-button type="submit">Simpan</x-button>
        </form>
    </div>
@endsection
