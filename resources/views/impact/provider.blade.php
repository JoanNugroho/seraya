@extends('layouts.app')

@section('title', 'Dampak material')

@section('content')
    <x-page-header judul="Dampak material" deskripsi="Berapa material dari penawaranmu yang sudah dikonfirmasi diterima dan dimanfaatkan kembali oleh pengrajin."
        :kembali="route('provider.dashboard')" kembali-label="Kembali ke dashboard">
        <x-slot:aksi><x-button :href="route('provider.requests.index')" variant="kedua">Buka permintaan masuk</x-button></x-slot:aksi>
    </x-page-header>

    @include('impact._ringkasan', ['untukPenyedia' => true, 'kosong' => 'Belum ada konfirmasi dari pengrajin untuk materialmu. Angka muncul setelah pengrajin mengonfirmasi penerimaan.'])
@endsection
