@extends('layouts.app')

@section('title', 'Tambah kebutuhan')

@section('content')
    <h1 class="mb-6 text-3xl">Tambah kebutuhan</h1>

    <form method="POST" action="{{ route('buyer.needs.store') }}" novalidate class="max-w-xl">
        @csrf
        @include('buyer.needs._form')
        <x-button type="submit">Simpan</x-button>
    </form>
@endsection
