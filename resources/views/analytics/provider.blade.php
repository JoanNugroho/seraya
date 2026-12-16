@extends('layouts.app')

@section('title', 'Kebutuhan pasar')

@section('content')
    <x-page-header judul="Kebutuhan pasar" deskripsi="Kategori material yang sedang dicari pengrajin di SERAYA. Pakai untuk melihat peluang dari stokmu."
        :kembali="route('provider.dashboard')" kembali-label="Kembali ke dashboard">
        <x-slot:aksi><x-button :href="route('provider.offers.create')" variant="kedua">Tambah material</x-button></x-slot:aksi>
    </x-page-header>

    @include('analytics._permintaan', ['untukPenyedia' => true])
@endsection
