@extends('layouts.app')

@section('title', 'Dashboard pengrajin')

@section('content')
    <h1 class="mb-6 text-3xl">Dashboard pengrajin</h1>
    <ul class="list-disc pl-6">
        <li>Kebutuhan material: {{ $jumlahKebutuhan }}</li>
        <li>Permintaan pengadaan: {{ $jumlahPermintaan }}</li>
    </ul>
    <p class="mt-6 text-abu">Form kebutuhan dan Collective Fabric Matching tersedia di tahap berikutnya.</p>
@endsection
