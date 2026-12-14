@extends('layouts.app')

@section('title', 'Dashboard penyedia')

@section('content')
    <x-page-header judul="Dashboard penyedia" deskripsi="Kelola stok material sisa dan jawab permintaan dari pengrajin.">
        <x-slot:aksi>
            <x-button :href="route('provider.offers.create')">Tambah material</x-button>
        </x-slot:aksi>
    </x-page-header>

    @if ($permintaanMenunggu > 0)
        <x-card nada="biru" class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <p class="text-lg">
                <span class="font-semibold text-teal">Ada {{ $permintaanMenunggu }} permintaan yang menunggu jawabanmu.</span>
                Stok baru dikurangi saat kamu menerima.
            </p>
            <x-button :href="route('provider.requests.index')">Lihat permintaan masuk</x-button>
        </x-card>
    @endif

    <section aria-labelledby="ringkasan-judul" class="mb-8">
        <h2 id="ringkasan-judul" class="sr-only">Ringkasan</h2>
        <div class="grid gap-3 sm:grid-cols-2">
            <x-stat label="Penawaran material" :nilai="$jumlahPenawaran" :href="route('provider.offers.index')" />
            <x-stat label="Permintaan menunggu jawaban" :nilai="$permintaanMenunggu" :href="route('provider.requests.index')" />
        </div>
    </section>

    @if ($jumlahPenawaran === 0)
        <x-empty-state :aksi-href="route('provider.offers.create')" aksi-label="Tambah material">
            Tambah material pertamamu. Sisa produksi, stok lama, atau kain bekas layak pakai bisa ditawarkan ke pengrajin di sekitarmu.
        </x-empty-state>
    @else
        <x-card as="section" aria-labelledby="langkah-judul">
            <h2 id="langkah-judul" class="text-2xl">Supaya penawaranmu mudah dipilih</h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-3">
                <li class="border-l-[3px] border-teal-logo pl-4">Perbarui jumlah stok setiap ada yang terjual atau terpakai.</li>
                <li class="border-l-[3px] border-teal-logo pl-4">Isi warna, pola, dan ukuran. Data ini dipakai saat pencocokan.</li>
                <li class="border-l-[3px] border-teal-logo pl-4">Unggah foto yang jelas, maksimal 3 foto per penawaran.</li>
            </ul>
        </x-card>
    @endif
@endsection
