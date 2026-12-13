@extends('layouts.app')

@section('title', 'Tambah kategori')

@section('content')
    <h1 class="mb-6 text-3xl">Tambah kategori</h1>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="max-w-xl" novalidate>
        @csrf
        @include('admin.categories._form')
        <x-button type="submit">Simpan</x-button>
    </form>
@endsection
