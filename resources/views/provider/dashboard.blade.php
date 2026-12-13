@extends('layouts.app')

@section('title', 'Dashboard penyedia')

@section('content')
    <h1 class="mb-6 text-3xl">Dashboard penyedia</h1>
    <ul class="list-disc pl-6">
        <li>Penawaran material: {{ $jumlahPenawaran }}</li>
        <li>Permintaan menunggu respons: {{ $permintaanMenunggu }}</li>
    </ul>
    <p class="mt-6 text-abu">Kelola penawaran tersedia di tahap berikutnya.</p>
@endsection
