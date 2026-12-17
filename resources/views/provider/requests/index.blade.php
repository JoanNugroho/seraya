@extends('layouts.app')

@section('title', 'Permintaan masuk')

@use('App\Enums\ProcurementStatus')
@use('App\Enums\ProviderItemStatus')

@php
    [$perluDijawab, $riwayat] = $items->getCollection()->partition(fn ($item) =>
        $item->provider_status === ProviderItemStatus::Pending && $item->request->status !== ProcurementStatus::Cancelled);
@endphp

@section('content')
    <x-page-header judul="Permintaan masuk" />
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
                            @php($teks = App\Support\TampilanPenyedia::permintaan($item, auth()->user()))
                            <li>
                                <a class="kartu" href="#masuk-{{ $item->id }}" data-panel-kartu="jawab-{{ $item->id }}">
                                    <div class="foto-kain"><x-penyedia.foto :bahan="$teks->bahan" /></div>
                                    <div class="isi-kartu">
                                        <div class="meta-rak">{{ $teks->pengrajin }}
                                            @if ($item->request->status === ProcurementStatus::Cancelled)
                                                <x-badge nada="abu">Dibatalkan</x-badge>
                                            @else
                                                <x-badge :status="$item->provider_status" />
                                            @endif
                                        </div>
                                        <h2>{{ $teks->bahan->judul }} <x-ikon nama="panah" /></h2>
                                        <small>{{ $teks->kebutuhan }}</small>
                                        <div class="bawah-kartu">
                                            <strong>{{ rtrim(rtrim(number_format((float) $item->requested_quantity, 2, ',', '.'), '0'), ',') }} {{ $item->unit->label() }}</strong>
                                            <time>{{ $item->created_at->locale('id')->isoFormat('D MMM YYYY') }}</time>
                                        </div>
                                    </div>
                                </a>
                                <x-masuk-panel :item="$item" :teks="$teks" />
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
@endsection
