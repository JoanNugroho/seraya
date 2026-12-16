@extends('layouts.app')

@section('title', 'Buat rencana produksi')

@section('content')
    <x-page-header judul="Buat rencana produksi" deskripsi="Tulis produk, targetnya, dan bahan yang dipakai per produk. SERAYA menghitung kebutuhan bahannya."
        :kembali="route('buyer.plans.index')" kembali-label="Kembali ke rencana produksi" />
    @include('production._form')
@endsection
