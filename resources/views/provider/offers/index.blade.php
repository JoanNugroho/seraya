@extends('layouts.app')

@section('title', 'Penawaran saya')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $maksFoto = \App\Models\MaterialOfferImage::MAX_PER_OFFER;
@endphp

@section('content')
    <x-page-header judul="Penawaran saya" deskripsi="Material yang kamu tawarkan. Penawaran aktif dengan stok di atas 0 tampil di katalog dan ikut dicocokkan.">
        <x-slot:aksi>
            <x-button :href="route('provider.offers.create')">Tambah material</x-button>
        </x-slot:aksi>
    </x-page-header>

    @if ($offers->isEmpty())
        <x-empty-state :aksi-href="route('provider.offers.create')" aksi-label="Tambah material">
            Belum ada penawaran. Tambahkan material pertamamu.
        </x-empty-state>
    @else
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Daftar penawaran material milikmu</caption>
                <thead>
                    <tr>
                        <th scope="col">Material</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                        <th scope="col">Foto</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($offers as $offer)
                        <tr>
                            <td data-label="Material">
                                <a href="{{ route('provider.offers.edit', $offer) }}" class="font-semibold text-teal">{{ $offer->title }}</a>
                            </td>
                            <td data-label="Kategori">{{ $offer->category->name }}</td>
                            <td data-label="Stok">
                                <span class="font-semibold whitespace-nowrap">{{ $angka($offer->quantity_available) }} {{ $offer->unit->label() }}</span>
                                @if ((float) $offer->quantity_available <= 0)
                                    <x-badge nada="merah" class="mt-1">Stok habis</x-badge>
                                @endif
                            </td>
                            <td data-label="Status"><x-badge :status="$offer->status" /></td>
                            <td data-label="Foto" class="whitespace-nowrap">{{ $offer->images_count }} dari {{ $maksFoto }}</td>
                            <td>
                                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                    <x-button :href="route('provider.offers.edit', $offer)" variant="kedua">Ubah<span class="sr-only"> {{ $offer->title }}</span></x-button>
                                    <form method="POST" action="{{ route('provider.offers.destroy', $offer) }}"
                                          data-konfirmasi="Hapus penawaran ini? Kalau sudah dipakai dalam paket atau permintaan, penawaran akan dinonaktifkan, bukan dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-12 rounded-full px-4 font-semibold text-merah-tombol underline-offset-4 hover:underline">
                                            Hapus<span class="sr-only"> {{ $offer->title }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>

        <div class="mt-6">{{ $offers->links() }}</div>
    @endif
@endsection
