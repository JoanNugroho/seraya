@extends('layouts.app')

@section('title', 'Penawaran saya')

@section('content')
    <x-page-header judul="Penawaran saya" deskripsi="Penawaran aktif dengan stok tersedia akan tampil di katalog.">
        <x-slot:aksi>
            <x-aksi-kain :href="route('provider.offers.create')"><span aria-hidden="true">＋</span> Tambah material</x-aksi-kain>
        </x-slot:aksi>
    </x-page-header>
    <x-filter-rak :filters="$filters" :status="$status" :total="$offers->total()" />
    @if ($offers->isEmpty())
        <x-empty-state kain :aksi-href="route('provider.offers.create')" aksi-label="Tambah material">
            {{ $status ? 'Belum ada penawaran dengan status ini.' : 'Belum ada penawaran. Tambahkan material pertamamu.' }}
        </x-empty-state>
    @else
        <ul class="rak inventaris">
            @foreach ($offers as $offer)
                <li>
                    <a class="kartu" data-panel-kartu="kain-{{ $offer->id }}" href="{{ route('provider.offers.edit', $offer) }}">
                        <x-katalog.foto :offer="$offer" />
                        <div class="isi-kartu">
                            <div class="meta-rak">{{ $offer->category->name }} <x-badge :status="$offer->status" /></div>
                            <h2>{{ $offer->title }} <x-ikon nama="panah" /></h2>
                            <div class="bawah-kartu">
                                @if ((float) $offer->quantity_available <= 0)
                                    <x-badge nada="merah">Stok habis</x-badge>
                                @else
                                    <strong>{{ rtrim(rtrim(number_format((float) $offer->quantity_available, 2, ',', '.'), '0'), ',') }} {{ $offer->unit->label() }}</strong>
                                @endif
                                <span>{{ $offer->images->count() }} dari {{ App\Models\MaterialOfferImage::MAX_PER_OFFER }} foto</span>
                            </div>
                        </div>
                    </a>
                    <x-katalog.panel :offer="$offer" :kelola="true" />
                    <form id="hapus-{{ $offer->id }}" method="POST" action="{{ route('provider.offers.destroy', $offer) }}"
                        data-konfirmasi="Hapus penawaran ini? Jika sudah dipakai dalam paket atau permintaan, penawaran akan dinonaktifkan.">
                        @csrf
                        @method('DELETE')
                        <noscript><button type="submit">Hapus {{ $offer->title }}</button></noscript>
                    </form>
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $offers->links() }}</div>
    @endif
@endsection
