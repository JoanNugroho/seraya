@extends('layouts.app')

@section('title', $need->title)

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $nilai = [
        'category_id' => $need->category?->name,
        'thickness' => $criteria->thickness?->label(),
        'dimension' => collect([
            $criteria->length ? 'panjang ≥ '.$angka($criteria->length).' cm' : null,
            $criteria->width ? 'lebar ≥ '.$angka($criteria->width).' cm' : null,
        ])->filter()->join(', '),
        'condition' => $criteria->minCondition?->label(),
        'color' => $criteria->color,
        'pattern' => $criteria->pattern,
        'uniform_color' => 'Ya',
        'uniform_pattern' => 'Ya',
    ];
    $terbuka = $need->status === \App\Enums\NeedStatus::Open;
@endphp

@section('content')
    <x-page-header :judul="$need->title" :kembali="route('buyer.needs.index')" kembali-label="Kembali ke kebutuhan saya">
        <x-slot:aksi>
            <x-button :href="route('buyer.needs.edit', $need)" variant="kedua">Ubah kebutuhan</x-button>
        </x-slot:aksi>
    </x-page-header>

    <div class="-mt-4 mb-8 flex flex-wrap items-center gap-3">
        <p class="text-2xl font-bold text-teal">{{ $angka($need->required_quantity) }} {{ $need->unit->label() }}</p>
        <x-badge :status="$need->status" />
        @if ($need->productionPlan)
            <a href="{{ route('buyer.plans.show', $need->productionPlan) }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Dari rencana: {{ $need->productionPlan->product_name }}</a>
        @endif
    </div>

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)]">
        <section aria-labelledby="spek-judul">
            <h2 id="spek-judul" class="text-3xl">Spesifikasi</h2>
            @if (empty($criteria->filledAttributes()))
                <p class="mt-3">Tidak ada spesifikasi selain satuan. Semua penawaran dengan satuan {{ $need->unit->label() }} akan dipertimbangkan.</p>
            @else
                <x-card class="mt-4 p-0! sm:p-0!">
                    <table class="tabel-responsif">
                        <caption class="sr-only">Atribut kebutuhan beserta sifatnya (wajib atau preferensi)</caption>
                        <thead>
                            <tr><th scope="col">Atribut</th><th scope="col">Nilai</th><th scope="col">Sifat</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($criteria->filledAttributes() as $attr)
                                <tr>
                                    <th scope="row" data-label="Atribut" class="font-semibold text-tinta">{{ $attr['label'] }}</th>
                                    <td data-label="Nilai">{{ $nilai[$attr['key']] }}</td>
                                    <td data-label="Sifat">
                                        @if ($attr['required'])
                                            <x-badge nada="teal">Wajib</x-badge>
                                        @else
                                            <x-badge nada="biru">Preferensi</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-card>
                <p class="mt-3 text-base text-abu">Wajib: penawaran yang tidak sesuai tidak ikut. Preferensi: boleh mendekati, hanya memengaruhi urutan.</p>
            @endif
        </section>

        <x-card nada="biru" as="section" aria-labelledby="matching-judul">
            <div class="carik mb-5"><x-contoh-kain :kategori="$need->category?->name" :indeks="$need->id" /><span class="db-example">Contoh</span></div>
            <h2 id="matching-judul" class="text-3xl">Collective Fabric Matching</h2>
            <p class="mt-2">Cari kain yang sesuai. Jika stok satu penyedia kurang, SERAYA bisa menggabungkan beberapa penawaran dalam satu paket.</p>

            @error('matching')
                <x-alert jenis="error" class="mt-4">{{ $message }}</x-alert>
            @enderror

            @if ($terbuka)
                <form method="POST" action="{{ route('buyer.matching.store', $need) }}" class="mt-5">
                    @csrf
                    <x-button type="submit" class="w-full sm:w-auto">Jalankan Collective Fabric Matching</x-button>
                </form>
            @else
                <p class="mt-5 rounded-2xl bg-white px-4 py-3">Matching hanya bisa dijalankan untuk kebutuhan yang masih terbuka.</p>
            @endif

            @if ($need->matchingRuns->isNotEmpty())
                <h3 class="mt-7 font-sans text-lg font-bold text-tinta">Riwayat matching</h3>
                <ul class="mt-2 grid gap-1">
                    @foreach ($need->matchingRuns as $run)
                        <li>
                            <a href="{{ route('buyer.matching.show', $run) }}" class="flex min-h-12 items-center justify-between gap-3 rounded-xl bg-white px-4 no-underline hover:ring-1 hover:ring-teal-logo">
                                <span class="font-semibold text-teal">{{ $run->created_at->format('d/m/Y H:i') }}</span>
                                <span class="text-base text-abu">{{ $run->bundles_count }} paket</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-card>
    </div>

    <form method="POST" action="{{ route('buyer.needs.destroy', $need) }}" class="mt-10 border-t border-garis pt-6"
          data-konfirmasi="Hapus kebutuhan ini? Kalau sudah punya permintaan pengadaan, kebutuhan akan ditutup, bukan dihapus.">
        @csrf
        @method('DELETE')
        <button type="submit" class="min-h-12 rounded-full px-1 font-semibold text-merah-tombol underline-offset-4 hover:underline">Hapus kebutuhan</button>
    </form>
@endsection
