@extends('layouts.app')

@section('title', 'Analitik')

@section('content')
    <x-page-header judul="Analitik" deskripsi="Permintaan material dan dampak di seluruh SERAYA."
        :kembali="route('admin.dashboard')" kembali-label="Kembali ke dashboard" />

    <nav class="analitik-loncat" aria-label="Bagian halaman">
        <a href="#bagian-permintaan">Permintaan material</a>
        <a href="#bagian-dampak">Dampak</a>
    </nav>

    <section id="bagian-permintaan" aria-labelledby="judul-permintaan" class="analitik-bab">
        <h2 id="judul-permintaan" class="analitik-judul">Permintaan material</h2>
        @include('analytics._pasar', ['judul' => 'h3'])
    </section>

    <section id="bagian-dampak" aria-labelledby="judul-dampak" class="analitik-bab">
        <h2 id="judul-dampak" class="analitik-judul">Dampak</h2>
        @include('analytics._dampak', ['kosong' => 'Belum ada konfirmasi dari pengrajin. Angka dampak muncul setelah pengrajin mengonfirmasi penerimaan.'])
    </section>
@endsection
