@extends('layouts.app')

@section('title', 'Katalog material')

@section('content')
    <h1 class="mb-6 text-3xl">Katalog material</h1>

    <form method="GET" action="{{ route('marketplace.index') }}" class="mb-8 grid gap-x-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-form.field name="q" label="Cari" :value="$filters->q" placeholder="mis. jeans, biru" />
        <x-form.select name="category_id" label="Kategori" :options="$categories" :value="$filters->categoryId" placeholder="Semua" />
        <x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$filters->thickness?->value" placeholder="Semua" />
        <x-form.select name="min_condition" label="Kondisi minimal" :options="$conditions" :value="$filters->minCondition?->value" placeholder="Semua" />
        <x-form.select name="unit" label="Satuan" :options="$units" :value="$filters->unit?->value" placeholder="Semua" />
        <x-form.field name="location" label="Lokasi" :value="$filters->location" />
        <x-form.field name="color" label="Warna" :value="$filters->color" />
        <x-form.field name="min_quantity" label="Stok minimal" type="number" step="0.01" :value="$filters->minQuantity" />
        <x-form.field name="max_price" label="Harga maks per satuan (Rp)" type="number" :value="$filters->maxPrice" />
        <x-form.select name="sort" label="Urutkan" :options="['terbaru' => 'Terbaru', 'harga_termurah' => 'Harga termurah', 'stok_terbanyak' => 'Stok terbanyak']" :value="$filters->sort" placeholder="Terbaru" />
        <div class="flex items-end gap-4 pb-4">
            <x-button type="submit">Terapkan</x-button>
            <a href="{{ route('marketplace.index') }}">Reset</a>
        </div>
    </form>

    <p class="mb-4 text-abu">{{ $offers->total() }} penawaran ditemukan.</p>

    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($offers as $offer)
            <li class="rounded-lg border border-garis bg-white p-4">
                @if ($offer->images->isNotEmpty())
                    <img src="{{ $offer->images->first()->url() }}" alt="" class="mb-3 h-40 w-full rounded object-cover">
                @endif
                <h2 class="mb-1 text-xl"><a href="{{ route('marketplace.show', $offer) }}">{{ $offer->title }}</a></h2>
                <p class="text-base">
                    {{ $offer->category->name }} · {{ $offer->thickness->label() }} · {{ $offer->condition->label() }}<br>
                    Stok {{ (float) $offer->quantity_available }} {{ $offer->unit->label() }}
                    @if ($offer->price !== null) · Rp{{ number_format((float) $offer->price, 0, ',', '.') }}/{{ $offer->unit->label() }} @endif<br>
                    {{ $offer->location }} · {{ $offer->provider->name }}
                </p>
            </li>
        @empty
            <li>Belum ada penawaran yang cocok dengan filter ini.</li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $offers->links() }}</div>
@endsection
