@extends('layouts.app')

@section('title', 'Ubah material')

@section('content')
    <x-page-header judul="Ubah material" :deskripsi="$offer->title"
        :kembali="route('provider.offers.index')" kembali-label="Kembali ke penawaran saya" />

    <div class="meja-form">
        <x-card class="lembar-form">
            <form method="POST" action="{{ route('provider.offers.update', $offer) }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
                @include('provider.offers._form')
                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-garis pt-6">
                    <x-button type="submit">Simpan perubahan</x-button>
                    <a href="{{ route('provider.offers.index') }}" class="inline-flex min-h-12 items-center px-3 font-semibold text-teal">Batal</a>
                </div>
            </form>
            <x-hapus-data jenis="penawaran" :data="$offer" />
        </x-card>
        <x-ringkasan-form />
    </div>

    {{-- Form hapus foto: di luar form utama (form tidak boleh bersarang). Tombolnya ada di bagian Foto. --}}
    @foreach ($offer->images as $image)
        <form id="hapus-foto-{{ $image->id }}" method="POST" action="{{ route('provider.offers.images.destroy', [$offer, $image]) }}"
              data-konfirmasi="Hapus foto ini? Foto langsung dihapus dari penawaran." hidden>
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endsection
