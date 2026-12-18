@extends('layouts.app')

@section('title', 'Permintaan saya')

@section('content')
    <x-page-header judul="Permintaan saya">
        <x-slot:aksi>
            <x-aksi-kain :href="route('buyer.impact.index')"
                         style="--warna-kain:#105748; --warna-kelim:#bcead2; margin-inline-end:1.25rem">
                Dampak material <x-ikon nama="panah" />
            </x-aksi-kain>
            <x-aksi-kain :href="route('buyer.needs.index')">Buka kebutuhan saya <x-ikon nama="panah" /></x-aksi-kain>
        </x-slot:aksi>
    </x-page-header>
    <x-filter-rak :filters="$filters" :status="$status" :total="$requests->total()" />
    @if ($requests->isEmpty())
        <x-empty-state kain :aksi-href="route('buyer.needs.index')" aksi-label="Buka kebutuhan saya">
            {{ $status ? 'Belum ada permintaan dengan status ini.' : 'Belum ada permintaan. Cari paket kain dari halaman kebutuhan untuk mengirim permintaan.' }}
        </x-empty-state>
    @else
        <ul class="rak inventaris">
            @foreach ($requests as $r)
                @php
                    $tujuan = route('buyer.procurement.show', $r);
                    $jumlah = $r->items->count();
                    $diterima = $r->items->where('provider_status', App\Enums\ProviderItemStatus::Accepted)->count();
                    $tanggal = $r->created_at->locale('id')->isoFormat('D MMM YYYY');
                @endphp
                <li>
                    <a class="kartu" href="{{ $tujuan }}" data-panel-kartu="paket-{{ $r->id }}">
                        <div class="carik"><img src="{{ \App\Support\TampilanPengrajin::foto($r->need) }}" alt="" loading="lazy"></div>
                        <div class="isi-kartu">
                            <div class="meta-rak">Permintaan #{{ $r->id }} <x-badge :status="$r->status" /></div>
                            <h2>{{ \App\Support\TampilanPengrajin::teks($r->need->title) }} <x-ikon nama="panah" /></h2>
                            <div class="bawah-kartu">
                                <strong>{{ $diterima }}/{{ $jumlah }} penyedia menerima</strong>
                                <time>{{ $tanggal }}</time>
                            </div>
                        </div>
                    </a>
                    <x-panel-kartu class="paket60" :id="'paket-'.$r->id" :judul="\App\Support\TampilanPengrajin::teks($r->need->title)" :label="$r->status->label()">
                        <x-slot:visual>
                            <div class="foto-kain">
                                <img src="{{ \App\Support\TampilanPengrajin::foto($r->need) }}" alt="" loading="lazy">

                            </div>
                        </x-slot:visual>
                        <p>Permintaan #{{ $r->id }} · {{ $tanggal }}</p>
                        <div class="panel-angka">
                            <div>Penyedia<b>{{ $jumlah }}</b></div>
                            <div>Menerima<b>{{ $diterima }}</b></div>
                        </div>
                        <dl>
                            @foreach ($r->items as $item)
                                <div>
                                    <dt>{{ \App\Support\TampilanPenyedia::nama($item->provider) }}</dt>
                                    <dd>{{ $r->status === App\Enums\ProcurementStatus::Cancelled ? 'Dibatalkan' : $item->provider_status->label() }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        <x-slot:aksi>
                            <x-button :href="route('buyer.needs.show', $r->need)" variant="kedua">Kebutuhan</x-button>
                            <x-button :href="$tujuan">Detail permintaan <x-ikon nama="panah" /></x-button>
                        </x-slot:aksi>
                    </x-panel-kartu>
                </li>
            @endforeach
        </ul>
        <div class="mt-8">{{ $requests->links() }}</div>
    @endif
@endsection
