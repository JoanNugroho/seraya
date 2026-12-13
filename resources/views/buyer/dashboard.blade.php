@extends('layouts.app')

@section('title', 'Dashboard pengrajin')

@section('content')
    <h1 class="mb-6 text-3xl">Dashboard pengrajin</h1>
    <ul class="list-disc pl-6">
        <li>Kebutuhan material: {{ $jumlahKebutuhan }}</li>
        <li>Permintaan pengadaan: {{ $jumlahPermintaan }}</li>
    </ul>
    <p class="mt-6"><x-button :href="route('buyer.needs.index')">Kelola kebutuhan</x-button></p>
@endsection
