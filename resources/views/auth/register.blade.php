@extends('layouts.app')

@section('title', 'Daftar')

@php
    // Penjelasan singkat tiap peran yang boleh mendaftar (kunci = nilai enum UserRole)
    $penjelasan = [
        'provider' => ['Saya punya sisa kain atau stok material', 'Tawarkan sisa produksi, stok lama, atau kain bekas layak pakai ke pengrajin.'],
        'buyer' => ['Saya butuh bahan untuk produksi', 'Catat kebutuhan material, lalu dapatkan paket pasokan dari satu atau beberapa penyedia.'],
    ];
@endphp

@section('content')
    <x-auth.kerangka judul="Daftar" deskripsi="Buat akun SERAYA sebagai penyedia material atau pengrajin.">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <fieldset class="mb-7" @error('role') aria-describedby="role-error" @enderror>
                <legend class="mb-3 font-semibold text-tinta">Saya mendaftar sebagai <span class="font-normal text-abu">(wajib)</span></legend>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($roles as $role)
                        @php([$judulPeran, $isiPeran] = $penjelasan[$role->value] ?? [$role->label(), ''])
                        <label @class([
                            'flex cursor-pointer gap-3 rounded-2xl border-[1.5px] bg-white p-4 transition-colors hover:border-teal-logo',
                            'has-checked:border-teal has-checked:bg-biru-tipis has-focus-visible:outline-3 has-focus-visible:outline-offset-3 has-focus-visible:outline-merah',
                            'border-merah-tombol' => $errors->has('role'),
                            'border-garis' => ! $errors->has('role'),
                        ])>
                            <input type="radio" name="role" value="{{ $role->value }}"{!! old('role', $selectedRole ?? null) === $role->value ? ' checked' : '' !!} required
                                   class="mt-1 size-5 flex-none accent-teal focus-visible:outline-none">
                            <span>
                                <span class="block font-bold text-teal">{{ $role->label() }}</span>
                                <span class="mt-0.5 block font-semibold text-tinta">{{ $judulPeran }}</span>
                                <span class="mt-1 block text-base text-abu">{{ $isiPeran }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('role')
                    <p id="role-error" class="mt-2 text-base font-medium text-merah-tombol">{{ $message }}</p>
                @enderror
            </fieldset>

            <x-form.field name="name" label="Nama" required autocomplete="name" hint="Nama usaha atau nama kamu. Ditampilkan ke pengguna lain." />
            <x-form.field name="email" label="Email" type="email" required autocomplete="email" />
            <x-form.field name="location" label="Lokasi (kota/kecamatan)" required autocomplete="address-level2" placeholder="mis. Laweyan, Surakarta" hint="Dipakai untuk mencari penyedia terdekat." />
            <x-form.field name="phone" label="Nomor telepon" type="tel" autocomplete="tel" inputmode="tel" hint="Opsional. Ditampilkan ke pengrajin/penyedia setelah permintaan diterima, untuk serah terima." />
            <x-form.password name="password" label="Password" required autocomplete="new-password" hint="Minimal 8 karakter." />
            <x-form.password name="password_confirmation" label="Ulangi password" required autocomplete="new-password" />

            <x-button type="submit" class="mt-2 w-full sm:w-auto">Daftar</x-button>
        </form>

        <x-slot:bawah>
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-teal">Masuk</a>
        </x-slot:bawah>
    </x-auth.kerangka>
@endsection
