@extends('layouts.app')

@section('title', 'Penawaran saya')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl">Penawaran saya</h1>
        <x-button :href="route('provider.offers.create')">Tambah material</x-button>
    </div>

    @if ($offers->isEmpty())
        <p>Belum ada penawaran. Tambahkan material pertamamu.</p>
    @else
        <table class="w-full border-collapse text-left text-base">
            <thead>
                <tr class="border-b border-garis">
                    <th class="py-2">Material</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($offers as $offer)
                    <tr class="border-b border-garis">
                        <td class="py-2">{{ $offer->title }}</td>
                        <td>{{ $offer->category->name }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',') }} {{ $offer->unit->label() }}</td>
                        <td>{{ $offer->status->label() }}</td>
                        <td>{{ $offer->images_count }}</td>
                        <td class="flex flex-wrap gap-3 py-2">
                            <a href="{{ route('provider.offers.edit', $offer) }}">Ubah</a>
                            <form method="POST" action="{{ route('provider.offers.destroy', $offer) }}" onsubmit="return confirm('Hapus penawaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">{{ $offers->links() }}</div>
    @endif
@endsection
