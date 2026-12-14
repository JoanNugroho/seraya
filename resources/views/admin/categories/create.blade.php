@extends('layouts.app')

@section('title', 'Tambah kategori')

@section('content')
    <x-page-header judul="Tambah kategori" :kembali="route('admin.categories.index')" kembali-label="Kembali ke kategori" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.store') }}" novalidate>
            @csrf
            @include('admin.categories._form')
            <div class="flex flex-wrap items-center gap-4">
                <x-button type="submit">Simpan kategori</x-button>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
