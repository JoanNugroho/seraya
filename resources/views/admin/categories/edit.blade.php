@extends('layouts.app')

@section('title', 'Ubah kategori')

@section('content')
    <h1 class="mb-6 text-3xl">Ubah kategori</h1>
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="max-w-xl" novalidate>
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <x-button type="submit">Simpan perubahan</x-button>
    </form>
@endsection
