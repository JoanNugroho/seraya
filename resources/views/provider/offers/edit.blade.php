@extends('layouts.app')

@section('title', 'Ubah material')

@section('content')
    <h1 class="mb-6 text-3xl">Ubah material</h1>

    @if ($offer->images->isNotEmpty())
        <h2 class="mb-2 text-xl">Foto saat ini</h2>
        <ul class="mb-6 flex flex-wrap gap-4">
            @foreach ($offer->images as $image)
                <li>
                    <img src="{{ $image->url() }}" alt="Foto {{ $offer->title }}" class="mb-2 h-28 w-28 rounded-lg object-cover">
                    <form method="POST" action="{{ route('provider.offers.images.destroy', [$offer, $image]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="underline">Hapus foto</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('provider.offers.update', $offer) }}" enctype="multipart/form-data" novalidate class="max-w-xl">
        @csrf
        @method('PUT')
        @include('provider.offers._form')
        <x-button type="submit">Simpan perubahan</x-button>
    </form>
@endsection
