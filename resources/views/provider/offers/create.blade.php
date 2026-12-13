@extends('layouts.app')

@section('title', 'Tambah material')

@section('content')
    <h1 class="mb-6 text-3xl">Tambah material</h1>

    <form method="POST" action="{{ route('provider.offers.store') }}" enctype="multipart/form-data" novalidate class="max-w-xl">
        @csrf
        @include('provider.offers._form')
        <x-button type="submit">Simpan</x-button>
    </form>
@endsection
