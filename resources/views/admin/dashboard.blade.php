@extends('layouts.app')

@section('title', 'Dashboard administrator')

@section('content')
    <h1 class="mb-6 text-3xl">Dashboard administrator</h1>
    <h2 class="mb-2 text-xl">Jumlah pengguna per peran</h2>
    <ul class="list-disc pl-6">
        @foreach ($jumlahPerPeran as $peran => $jumlah)
            <li>{{ $peran }}: {{ $jumlah }}</li>
        @endforeach
    </ul>
@endsection
