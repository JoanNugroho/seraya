@extends('layouts.app')

@section('title', 'Permintaan masuk')

@use('App\Enums\ProcurementStatus')
@use('App\Enums\ProviderItemStatus')

@php
    [$perluDijawab, $riwayat] = $items->getCollection()->partition(fn ($item) =>
        $item->provider_status === ProviderItemStatus::Pending && $item->request->status !== ProcurementStatus::Cancelled);
@endphp

@section('content')
    <x-page-header judul="Permintaan masuk" deskripsi="Periksa jumlah yang diminta. Stok baru berkurang saat kamu menerima." />
    @error('procurement')
        <x-alert jenis="error" class="mb-8">{{ $message }}</x-alert>
    @enderror
    <x-filter-rak :filters="$filters" :status="$status" :total="$items->total()" />
    @if ($items->isEmpty())
        <x-empty-state :aksi-href="route('provider.offers.index')" aksi-label="Lihat penawaran saya">
            {{ $status ? 'Tidak ada permintaan dengan status ini.' : 'Belum ada permintaan masuk. Permintaan muncul setelah pengrajin memilih penawaranmu.' }}
        </x-empty-state>
    @else
        @foreach (['Perlu dijawab' => $perluDijawab, 'Sudah dijawab atau dibatalkan' => $riwayat] as $judul => $daftar)
            @if ($daftar->isNotEmpty())
                <section class="mb-8">
                    <h2 class="mb-4">{{ $judul }}</h2>
                    <ul class="rak inventaris">
                        @foreach ($daftar as $item)
                            <li>
                                <a class="kartu" href="#masuk-{{ $item->id }}" data-panel-kartu="jawab-{{ $item->id }}">
                                    <x-katalog.foto :offer="$item->offer" />
                                    <div class="isi-kartu">
                                        <div class="meta-rak">{{ $item->request->buyer->name }}
                                            @if ($item->request->status === ProcurementStatus::Cancelled)
                                                <x-badge nada="abu">Dibatalkan</x-badge>
                                            @else
                                                <x-badge :status="$item->provider_status" />
                                            @endif
                                        </div>
                                        <h2>{{ $item->offer->title }} <x-ikon nama="panah" /></h2>
                                        <small>{{ $item->request->need->title }}</small>
                                        <div class="bawah-kartu">
                                            <strong>{{ rtrim(rtrim(number_format((float) $item->requested_quantity, 2, ',', '.'), '0'), ',') }} {{ $item->unit->label() }}</strong>
                                            <time>{{ $item->created_at->locale('id')->isoFormat('D MMM YYYY') }}</time>
                                        </div>
                                    </div>
                                </a>
                                <x-masuk-panel :item="$item" />
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
@endsection
