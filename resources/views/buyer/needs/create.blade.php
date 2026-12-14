@extends('layouts.app')

@section('title', 'Buat kebutuhan')

@section('content')
    <x-page-header judul="Buat kebutuhan" deskripsi="Setelah disimpan, kamu bisa langsung menjalankan Collective Fabric Matching."
        :kembali="route('buyer.needs.index')" kembali-label="Kembali ke kebutuhan saya" />

    <x-card class="max-w-[760px]">
        <form method="POST" action="{{ route('buyer.needs.store') }}" novalidate>
            @csrf
            @include('buyer.needs._form')
            <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-garis pt-6">
                <x-button type="submit">Simpan kebutuhan</x-button>
                <a href="{{ route('buyer.needs.index') }}" class="inline-flex min-h-12 items-center px-3 font-semibold text-teal">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
