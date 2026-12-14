@extends('layouts.app')

@section('title', 'Kebutuhan saya')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
@endphp

@section('content')
    <x-page-header judul="Kebutuhan saya" deskripsi="Buka sebuah kebutuhan untuk menjalankan Collective Fabric Matching.">
        <x-slot:aksi>
            <x-button :href="route('buyer.needs.create')">Buat kebutuhan</x-button>
        </x-slot:aksi>
    </x-page-header>

    @if ($needs->isEmpty())
        <x-empty-state :aksi-href="route('buyer.needs.create')" aksi-label="Buat kebutuhan">
            Belum ada kebutuhan. Tulis kebutuhan material pertamamu.
        </x-empty-state>
    @else
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Daftar kebutuhan material milikmu</caption>
                <thead>
                    <tr>
                        <th scope="col">Kebutuhan</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($needs as $need)
                        <tr>
                            <td data-label="Kebutuhan"><a href="{{ route('buyer.needs.show', $need) }}" class="font-semibold text-teal">{{ $need->title }}</a></td>
                            <td data-label="Jenis">{{ $need->category?->name ?? 'Bebas' }}</td>
                            <td data-label="Jumlah" class="font-semibold whitespace-nowrap">{{ $angka($need->required_quantity) }} {{ $need->unit->label() }}</td>
                            <td data-label="Status"><x-badge :status="$need->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>

        <div class="mt-6">{{ $needs->links() }}</div>
    @endif
@endsection
