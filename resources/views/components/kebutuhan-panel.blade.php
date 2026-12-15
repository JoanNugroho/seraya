@props(['need'])
@php
    $syarat = $need->criteria();
    $jumlah = rtrim(rtrim(number_format((float) $need->required_quantity, 2, ',', '.'), '0'), ',').' '.$need->unit->label();
    $rincian = [
        'Kategori' => $need->category?->name ?? 'Bebas',
        'Ketebalan' => $syarat->thickness?->label(),
        'Kondisi minimal' => $syarat->minCondition?->label(),
        'Warna' => $syarat->color,
        'Motif' => $syarat->pattern,
        'Dibuat' => $need->created_at?->format('d/m/Y'),
    ];
@endphp
<x-panel-kartu :id="'butuh-'.$need->id" :judul="$need->title" label="Kebutuhan material" :rincian="$rincian">
    <x-slot:visual>
        <div class="foto-kain">
            <x-contoh-kain :kategori="$need->category?->name" :indeks="$need->id" />
            <span class="db-example">Contoh</span>
        </div>
    </x-slot:visual>
    <div class="panel-angka">
        <div>Dibutuhkan<b>{{ $jumlah }}</b></div>
        <div>Status<b>{{ $need->status->label() }}</b></div>
    </div>
    <x-slot:aksi>
        <x-button :href="route('buyer.needs.show', $need)" variant="kedua">Lihat detail</x-button>
        @if ($need->status === App\Enums\NeedStatus::Open)
            <form method="POST" action="{{ route('buyer.matching.store', $need) }}">
                @csrf
                <x-button type="submit">Cari paket kain <x-ikon nama="panah" /></x-button>
            </form>
        @else
            <x-button :href="route('buyer.needs.edit', $need)">Ubah kebutuhan</x-button>
        @endif
    </x-slot:aksi>
</x-panel-kartu>
