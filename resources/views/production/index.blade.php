@extends('layouts.app')
@section('title', 'Rencana produksi')
@inject('hitung', 'App\Services\Production\ProductionPlanService')
@section('content')
    <div class="karya60">
        <div class="row heading">
            <x-karya.judul teks="Rencana produksi" />
            <x-aksi-kain :href="route('buyer.plans.create')"><x-karya.ikon nama="plus" /> Buat rencana</x-aksi-kain>
        </div>
        @forelse ($plans as $plan)
            @php
                $baris = collect($plan->material_recipe)->map(fn ($r) => [
                    'unit' => $r['unit'],
                    'total_quantity' => $hitung->lineQuantity($plan->target_quantity, $r['usage_per_unit'], $r['waste_percent'] ?? 0),
                ]);
            @endphp
            @include('production._kartu', ['detail' => false, 'jumlah' => $hitung->totalsPerUnit($baris->all())])
        @empty
            <div class="card pad">Belum ada rencana produksi. Pilih Buat rencana untuk menghitung bahan dari target produkmu.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $plans->links() }}</div>
@endsection
