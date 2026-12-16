@extends('layouts.app')

@section('title', 'Kebutuhan saya')

@section('content')
    <x-page-header judul="Kebutuhan saya" deskripsi="Pilih kebutuhan untuk mencari paket kain yang sesuai.">
        <x-slot:aksi>
            <x-aksi-kain :href="route('buyer.needs.create')"><span aria-hidden="true">＋</span> Buat kebutuhan</x-aksi-kain>
        </x-slot:aksi>
    </x-page-header>
    <x-filter-rak :filters="$filters" :status="$status" :total="$needs->total()" />
    @if ($needs->isEmpty())
        <x-empty-state kain :aksi-href="route('buyer.needs.create')" aksi-label="Buat kebutuhan">
            {{ $status ? 'Belum ada kebutuhan dengan status ini.' : 'Belum ada kebutuhan. Tulis kebutuhan material pertamamu.' }}
        </x-empty-state>
    @else
        <ul class="rak rak-kebutuhan">
            @foreach ($needs as $need)
                <li>
                    <a class="kartu" href="{{ route('buyer.needs.show', $need) }}" data-panel-kartu="butuh-{{ $need->id }}">
                        <div class="carik"><x-contoh-kain :kategori="$need->category?->name" :indeks="$need->id" /><span class="db-example">Contoh</span></div>
                        <div class="isi-kartu">
                            <div class="meta-rak">{{ $need->category?->name ?? 'Jenis bebas' }} <x-badge :status="$need->status" /></div>
                            <h2>{{ $need->title }} <x-ikon nama="panah" /></h2>
                            <div class="bawah-kartu">
                                <strong>{{ rtrim(rtrim(number_format((float) $need->required_quantity, 2, ',', '.'), '0'), ',') }} {{ $need->unit->label() }}</strong>
                                <time>{{ $need->created_at?->locale('id')->isoFormat('D MMM YYYY') }}</time>
                            </div>
                        </div>
                    </a>
                    <x-kebutuhan-panel :need="$need" />
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $needs->links() }}</div>
    @endif
@endsection
