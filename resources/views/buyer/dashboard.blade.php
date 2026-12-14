@extends('layouts.app')

@section('title', 'Dashboard pengrajin')

@section('content')
    <x-page-header judul="Dashboard pengrajin" deskripsi="Catat kebutuhan material, temukan paket pasokan, dan pantau permintaanmu.">
        <x-slot:aksi>
            <x-button :href="route('buyer.needs.create')">Buat kebutuhan</x-button>
        </x-slot:aksi>
    </x-page-header>

    <section aria-labelledby="ringkasan-judul" class="mb-8">
        <h2 id="ringkasan-judul" class="sr-only">Ringkasan</h2>
        <div class="grid gap-3 sm:grid-cols-2">
            <x-stat label="Kebutuhan material" :nilai="$jumlahKebutuhan" :href="route('buyer.needs.index')" />
            <x-stat label="Permintaan pengadaan" :nilai="$jumlahPermintaan" :href="route('buyer.procurement.index')" />
        </div>
    </section>

    @if ($jumlahKebutuhan === 0)
        <x-empty-state :aksi-href="route('buyer.needs.create')" aksi-label="Buat kebutuhan" class="mb-8">
            Tulis kebutuhan material pertamamu. Kalau tidak ada satu penyedia yang punya cukup stok, SERAYA mencoba menggabungkan stok dari beberapa penyedia.
        </x-empty-state>
    @endif

    <x-card as="section" aria-labelledby="cara-judul">
        <h2 id="cara-judul" class="text-2xl">Cara kerjanya</h2>
        <ol class="mt-5 grid gap-5 sm:grid-cols-3">
            @foreach ([
                ['Tulis kebutuhan', 'Jumlah, satuan, dan spesifikasi. Tandai mana yang wajib dan mana yang boleh mendekati.'],
                ['Jalankan Collective Fabric Matching', 'Sistem mencari kombinasi stok dari satu atau beberapa penyedia dengan algoritma berbasis aturan, bukan AI.'],
                ['Ajukan permintaan', 'Pilih satu paket, kirim permintaan, lalu pantau jawaban tiap penyedia.'],
            ] as [$judulLangkah, $isiLangkah])
                <li class="flex gap-4">
                    <span aria-hidden="true" class="flex size-10 flex-none items-center justify-center rounded-full bg-biru font-bold text-teal">{{ $loop->iteration }}</span>
                    <div>
                        <p class="font-semibold text-tinta">{{ $judulLangkah }}</p>
                        <p class="mt-1 text-base text-abu">{{ $isiLangkah }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </x-card>
@endsection
