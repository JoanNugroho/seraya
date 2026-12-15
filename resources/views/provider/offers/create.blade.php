@extends('layouts.app')

@section('title', 'Tambah material')

@section('content')
    <x-page-header judul="Tambah material" deskripsi="Isi bagian demi bagian. Yang bertanda (wajib) harus diisi."
        :kembali="route('provider.offers.index')" kembali-label="Kembali ke penawaran saya" />

    <div class="meja-form">
        <x-card class="lembar-form">
            <form method="POST" action="{{ route('provider.offers.store') }}" enctype="multipart/form-data" novalidate>
                @csrf
                @include('provider.offers._form')
                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-garis pt-6">
                    <x-button type="submit">Simpan penawaran</x-button>
                    <a href="{{ route('provider.offers.index') }}" class="inline-flex min-h-12 items-center px-3 font-semibold text-teal">Batal</a>
                </div>
            </form>
        </x-card>
        <x-ringkasan-form />
    </div>
@endsection
