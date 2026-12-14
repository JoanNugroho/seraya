@extends('layouts.app')

@section('title', 'Ubah kategori')

@section('content')
    <x-page-header judul="Ubah kategori" :kembali="route('admin.categories.index')" kembali-label="Kembali ke kategori"
        deskripsi="Perubahan nama langsung terlihat di semua penawaran dan kebutuhan yang memakai kategori ini." />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" novalidate>
            @csrf
            @method('PUT')
            @include('admin.categories._form')
            <div class="flex flex-wrap items-center gap-4">
                <x-button type="submit">Simpan perubahan</x-button>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
