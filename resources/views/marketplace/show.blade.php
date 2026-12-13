@extends('layouts.app')

@section('title', $offer->title)

@section('content')
    <p class="mb-4"><a href="{{ route('marketplace.index') }}">Kembali ke katalog</a></p>
    <h1 class="mb-6 text-3xl">{{ $offer->title }}</h1>

    @if ($offer->images->isNotEmpty())
        <ul class="mb-6 flex flex-wrap gap-4">
            @foreach ($offer->images as $image)
                <li><img src="{{ $image->url() }}" alt="Foto {{ $offer->title }}" class="h-48 w-48 rounded-lg object-cover"></li>
            @endforeach
        </ul>
    @endif

    <dl class="grid max-w-xl grid-cols-[auto_1fr] gap-x-6 gap-y-2">
        <dt class="font-semibold">Kategori</dt><dd>{{ $offer->category->name }}</dd>
        <dt class="font-semibold">Ketebalan</dt><dd>{{ $offer->thickness->label() }}</dd>
        <dt class="font-semibold">Kondisi</dt><dd>{{ $offer->condition->label() }}</dd>
        <dt class="font-semibold">Ukuran</dt><dd>{{ $offer->length ? (float) $offer->length.' cm' : '-' }} × {{ $offer->width ? (float) $offer->width.' cm' : '-' }}</dd>
        <dt class="font-semibold">Stok</dt><dd>{{ (float) $offer->quantity_available }} {{ $offer->unit->label() }}</dd>
        <dt class="font-semibold">Harga</dt><dd>{{ $offer->price !== null ? 'Rp'.number_format((float) $offer->price, 0, ',', '.').' per '.$offer->unit->label() : 'Belum dicantumkan' }}</dd>
        <dt class="font-semibold">Warna</dt><dd>{{ $offer->color ?? '-' }}</dd>
        <dt class="font-semibold">Pola</dt><dd>{{ $offer->pattern ?? '-' }}</dd>
        <dt class="font-semibold">Lokasi</dt><dd>{{ $offer->location }}</dd>
        <dt class="font-semibold">Penyedia</dt><dd>{{ $offer->provider->name }}</dd>
        <dt class="font-semibold">Status</dt><dd>{{ $offer->status->label() }}</dd>
    </dl>

    @if ($offer->description)
        <h2 class="mt-6 mb-2 text-xl">Deskripsi</h2>
        <p>{{ $offer->description }}</p>
    @endif

    @can('report', $offer)
        <details class="mt-10 max-w-xl" @if ($errors->has('reason')) open @endif>
            <summary class="min-h-12 cursor-pointer">Laporkan penawaran ini</summary>
            <form method="POST" action="{{ route('reports.store', $offer) }}" class="mt-3" novalidate>
                @csrf
                <x-form.select name="reason" label="Alasan" :options="array_combine(\App\Models\Report::REASONS, \App\Models\Report::REASONS)" required />
                <div class="mb-4">
                    <label for="report-description" class="mb-1 block font-semibold">Keterangan (opsional)</label>
                    <textarea id="report-description" name="description" rows="3" class="block w-full rounded-lg border border-garis bg-white px-3 py-2">{{ old('description') }}</textarea>
                </div>
                <x-button type="submit" variant="kedua">Kirim laporan</x-button>
            </form>
        </details>
    @endcan
@endsection
