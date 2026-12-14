@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-page-header judul="Profil" deskripsi="Data ini dipakai untuk pencocokan lokasi dan kontak serah terima." />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,640px)_minmax(0,1fr)]">
        <x-card>
            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('PATCH')
                <x-form.field name="name" label="Nama" :value="$user->name" required autocomplete="name" />
                <x-form.field name="location" label="Lokasi (kota/kecamatan)" :value="$user->location" required autocomplete="address-level2" hint="Dipakai untuk mencari penyedia terdekat." />
                <x-form.field name="phone" label="Nomor telepon" type="tel" :value="$user->phone" autocomplete="tel" inputmode="tel" hint="Opsional. Ditampilkan ke pengrajin/penyedia setelah permintaan diterima, untuk serah terima." />

                <x-button type="submit" class="mt-2">Simpan</x-button>
            </form>
        </x-card>

        <x-card nada="biru" as="section" aria-labelledby="akun-judul">
            <h2 id="akun-judul" class="text-2xl">Akun</h2>
            <dl class="mt-4 grid gap-3">
                <div>
                    <dt class="text-base text-abu">Email</dt>
                    <dd class="font-semibold break-all">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-base text-abu">Peran</dt>
                    <dd class="font-semibold">{{ $user->role->label() }}</dd>
                </div>
            </dl>
            <p class="mt-4 text-base text-tinta">Email dan peran tidak bisa diubah dari halaman ini.</p>
        </x-card>
    </div>
@endsection
