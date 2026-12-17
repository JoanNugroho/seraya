@extends('layouts.app')

@section('title', 'Analitik')

@section('content')
    <x-page-header judul="Analitik" deskripsi="Permintaan material dan dampak di seluruh SERAYA."
        :kembali="route('admin.dashboard')" kembali-label="Kembali ke dashboard" />

    <h2 class="mb-4 text-3xl">Permintaan material</h2>
    @include('analytics._permintaan')

    <h2 class="mt-12 mb-4 text-3xl">Dampak</h2>
    @include('impact._ringkasan', ['tanpaTautan' => true, 'kosong' => 'Belum ada konfirmasi dari pengrajin. Angka dampak muncul setelah pengrajin mengonfirmasi penerimaan.'])
@endsection
