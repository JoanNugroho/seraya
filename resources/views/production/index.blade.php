@extends('layouts.app')

@section('title', 'Rencana produksi')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
@endphp

@section('content')
    <x-page-header judul="Rencana produksi" deskripsi="Hitung kebutuhan bahan dari target produk, lalu jadikan kebutuhan material.">
        <x-slot:aksi>
            <x-aksi-kain :href="route('buyer.plans.create')"><span aria-hidden="true">＋</span> Buat rencana</x-aksi-kain>
        </x-slot:aksi>
    </x-page-header>

    @if ($plans->isEmpty())
        <x-empty-state kain :aksi-href="route('buyer.plans.create')" aksi-label="Buat rencana">
            Belum ada rencana produksi. Tulis produk dan targetnya, SERAYA menghitung bahan yang dibutuhkan.
        </x-empty-state>
    @else
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Daftar rencana produksi</caption>
                <thead>
                    <tr><th scope="col">Produk</th><th scope="col">Target</th><th scope="col">Bahan</th><th scope="col">Status</th><th scope="col">Dibuat</th></tr>
                </thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr>
                            <th scope="row" data-label="Produk" class="font-semibold text-tinta">
                                <a href="{{ route('buyer.plans.show', $plan) }}" class="text-teal">{{ $plan->product_name }}</a>
                            </th>
                            <td data-label="Target">{{ $angka($plan->target_quantity) }} buah</td>
                            <td data-label="Bahan">{{ count($plan->material_recipe) }} baris</td>
                            <td data-label="Status"><x-badge :status="$plan->status" /></td>
                            <td data-label="Dibuat">{{ $plan->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
        <div class="mt-6">{{ $plans->links() }}</div>
    @endif
@endsection
