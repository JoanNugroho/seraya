@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    @php
        $pengrajin = $user->isRole(\App\Enums\UserRole::Buyer);
        $nama = preg_replace('/^Data contoh – /u', '', $user->name) ?: $user->name;
    @endphp
    <div class="profil">
        @include('dashboard.judul', ['judul' => 'Profil saya', 'denganBenang' => true])

        <div class="profil-grid">
            <section class="profil-akun" aria-labelledby="nama-profil">
                @include('profile.perca')
                <div class="profil-identitas">
                    <span class="profil-inisial" aria-hidden="true">{{ Str::upper(Str::substr($nama, 0, 1)) }}</span>
                    <h2 id="nama-profil">{{ $user->name }}</h2>
                    <p class="profil-peran"><span class="sr-only">Peran </span>{{ $user->role->label() }}</p>
                </div>
                <div class="profil-kontak">
                    <p class="profil-email">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="4"/><path d="m3 6 8 6a2 2 0 0 0 2 0l8-6"/>
                        </svg>
                        <span><span class="sr-only">Email </span>{{ $user->email }}</span>
                    </p>
                    <p class="profil-kunci"><x-ikon nama="kunci" ukuran="size-4" /> Email dan peran tidak dapat diubah di sini.</p>
                </div>
            </section>

            <form class="profil-form" method="POST" action="{{ route('profile.update') }}" aria-labelledby="judul-form" novalidate>
                @csrf
                @method('PATCH')
                <h2 id="judul-form">Informasi pribadi</h2>
                <x-form.field name="name" label="Nama" :value="$user->name" required autocomplete="name">
                    <x-slot:awalan><x-ikon nama="user" ukuran="size-5" /></x-slot:awalan>
                </x-form.field>
                <x-form.field name="location" label="Kota atau kecamatan" :value="$user->location" required autocomplete="address-level2"
                    :hint="$pengrajin ? 'Dipakai untuk mencari penyedia terdekat.' : null">
                    <x-slot:awalan>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/>
                        </svg>
                    </x-slot:awalan>
                </x-form.field>
                @if ($user->isAdmin())
                    <x-form.field name="phone" label="Nomor telepon (opsional)" type="tel" :value="$user->phone"
                        autocomplete="tel" inputmode="tel" placeholder="Contoh 0812 3456 7890">
                        <x-slot:awalan>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 3H4a2 2 0 0 0-2 2c.7 8.9 8.1 16.3 17 17a2 2 0 0 0 2-2v-3.5l-5.2-2.1-2.2 2.2a16 16 0 0 1-6.2-6.2l2.2-2.2L7 3Z"/>
                            </svg>
                        </x-slot:awalan>
                    </x-form.field>
                @else
                    <x-form.whatsapp :value="$user->phone" />
                @endif
                <button type="submit" class="profil-simpan lilit-benang">
                    <x-ikon nama="check" ukuran="size-5" /> Simpan perubahan
                    <x-benang-lilit />
                </button>
            </form>
        </div>
    </div>
@endsection
