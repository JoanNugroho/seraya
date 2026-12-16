@extends('layouts.app')

@section('title', $plan->product_name)

@php
    $angka = fn ($v, $desimal = 2) => rtrim(rtrim(number_format((float) $v, $desimal, ',', '.'), '0'), ',');
@endphp

@section('content')
    <x-page-header :judul="$plan->product_name" :kembali="route('buyer.plans.index')" kembali-label="Kembali ke rencana produksi">
        <x-slot:aksi>
            <x-button :href="route('buyer.plans.edit', $plan)" variant="kedua">Ubah rencana</x-button>
        </x-slot:aksi>
    </x-page-header>

    <div class="-mt-4 mb-8 flex flex-wrap items-center gap-3">
        <p class="text-2xl font-bold text-teal">Target {{ $angka($plan->target_quantity) }} buah</p>
        <x-badge :status="$plan->status" />
    </div>

    @error('selesai')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    @if ($plan->status === \App\Enums\ProductionPlanStatus::Active)
        <form method="POST" action="{{ route('buyer.plans.complete', $plan) }}" class="mb-8">
            @csrf
            <x-button type="submit" variant="kedua">Tandai selesai</x-button>
        </form>
    @endif

    @error('baris')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    @if ($plan->note)
        <p class="mb-8 max-w-3xl">{{ $plan->note }}</p>
    @endif

    <section aria-labelledby="bahan-judul">
        <h2 id="bahan-judul" class="text-3xl">Kebutuhan bahan</h2>
        <p class="mt-2 max-w-3xl text-abu">Hasil dibulatkan ke atas, dua angka di belakang koma. Satuan tidak dikonversi. Mengubah resep tidak mengubah kebutuhan yang sudah dibuat.</p>

        <x-card class="mt-4 p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Kebutuhan bahan per baris resep</caption>
                <thead>
                    <tr><th scope="col">Material</th><th scope="col">Rumus</th><th scope="col">Kebutuhan</th><th scope="col">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($requirements as $i => $row)
                        <tr>
                            <th scope="row" data-label="Material" class="font-semibold text-tinta">
                                {{ $row['material'] }}
                                <span class="block text-base font-normal text-abu">{{ $row['category'] ?? 'Jenis bebas' }}</span>
                            </th>
                            <td data-label="Rumus">
                                {{ $angka($plan->target_quantity) }} produk × {{ $angka($row['usage_per_unit'], 4) }} {{ $row['unit'] }} × (1 + {{ $angka($row['waste_percent']) ?: '0' }}%) = {{ $angka($row['total_quantity']) }} {{ $row['unit'] }}
                            </td>
                            <td data-label="Kebutuhan" class="font-bold text-teal">{{ $angka($row['total_quantity']) }} {{ $row['unit'] }}</td>
                            <td data-label="Aksi">
                                @if ($row['need_id'])
                                    <a href="{{ route('buyer.needs.show', $row['need_id']) }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Lihat kebutuhan</a>
                                @else
                                    <form method="POST" action="{{ route('buyer.plans.needs.store', [$plan, $i]) }}">
                                        @csrf
                                        <x-button type="submit" size="sm" class="min-h-12!">Jadikan kebutuhan</x-button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>

        <h3 class="mt-8 font-sans text-lg font-bold text-tinta">Total per satuan</h3>
        <ul class="mt-2 grid gap-1">
            @foreach ($totals as $unit => $total)
                <li class="text-2xl font-bold text-teal">{{ $angka($total) }} {{ $unit }}</li>
            @endforeach
        </ul>
    </section>

    <form method="POST" action="{{ route('buyer.plans.destroy', $plan) }}" class="mt-10 border-t border-garis pt-6"
          data-konfirmasi="Hapus rencana ini? Kebutuhan yang sudah dibuat dari rencana ini tetap ada.">
        @csrf
        @method('DELETE')
        <button type="submit" class="min-h-12 rounded-full px-1 font-semibold text-merah-tombol underline-offset-4 hover:underline">Hapus rencana</button>
    </form>
@endsection
