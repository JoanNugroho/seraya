@extends('layouts.app')

@section('title', 'Dampak material')

@section('content')
    <x-page-header judul="Dampak material" deskripsi="Berapa kain perca yang sampai ke tanganmu dan berapa yang benar-benar kamu pakai lagi."
        :kembali="route('buyer.dashboard')" kembali-label="Kembali ke dashboard">
        <x-slot:aksi><x-button :href="route('buyer.procurement.index')" variant="kedua">Buka permintaan saya</x-button></x-slot:aksi>
    </x-page-header>

    @include('impact._ringkasan', ['kosong' => 'Belum ada konfirmasi. Setelah penyedia menerima permintaanmu dan kain sampai, catat jumlahnya di halaman detail permintaan.'])
@endsection
