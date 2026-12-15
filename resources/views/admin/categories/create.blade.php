@extends('layouts.app')

@section('title', 'Tambah kategori')

@section('content')
    <x-page-header judul="Tambah kategori" :kembali="route('admin.categories.index')" kembali-label="Kembali ke kategori" />

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)]">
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
        <aside class="saringan hidden rounded-3xl py-6 lg:block">
            <div class="carik">
                <x-contoh-kain :kategori="$category->name" :indeks="$category->id ?? 0" />
            </div>
            <h2 class="mt-4">{{ $category->name ?: 'Kategori baru' }}</h2>
            <p class="mt-1">Kategori membantu penyedia dan pengrajin menemukan jenis kain yang sama.</p>
        </aside>
    </div>
@endsection
