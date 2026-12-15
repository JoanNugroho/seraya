@props(['item'])
@use('App\Enums\ProviderItemStatus')
@use('App\Enums\ProcurementStatus')
@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $satuan = $item->unit->label();
    $diminta = (float) $item->requested_quantity;
    $stok = (float) $item->offer->quantity_available;
    $pengrajin = $item->request->buyer;
    $batal = $item->request->status === ProcurementStatus::Cancelled;
    $menunggu = !$batal && $item->provider_status === ProviderItemStatus::Pending;
    $galat = $errors->has('provider_note') && (int) old('item') === $item->id;
@endphp
<x-panel-kartu :id="'jawab-'.$item->id" :judul="$item->offer->title"
    :label="$batal ? 'Permintaan dibatalkan pengrajin' : $item->provider_status->label()">
    <x-slot:visual><x-katalog.foto :offer="$item->offer" /></x-slot:visual>
    <p>{{ $pengrajin->name }} · {{ $item->created_at->format('d/m/Y') }}</p>
    <p>{{ $item->request->need->title }}</p>
    <div class="panel-angka">
        <div>Diminta<b>{{ $angka($diminta) }} {{ $satuan }}</b></div>
        <div>Stok sekarang<b>{{ $angka($stok) }} {{ $satuan }}</b></div>
    </div>
    @if ($item->request->note)
        <blockquote class="mb-4 border-l-2 border-teal-logo pl-3">{{ $item->request->note }}</blockquote>
    @endif
</x-panel-kartu>
{{-- Tanpa dukungan dialog, jawaban tetap bisa dikirim dari daftar. --}}
<div id="masuk-{{ $item->id }}" data-jawaban="jawab-{{ $item->id }}" class="jawaban">
    @if ($menunggu)
        @if ($stok < $diminta)
            <p>Stok kurang dari yang diminta. <a class="font-bold text-teal underline" href="{{ route('provider.offers.edit', $item->offer) }}">Perbarui stok</a> sebelum menerima.</p>
        @else
            <p>Jika diterima, sisa stok <b>{{ $angka($stok - $diminta) }} {{ $satuan }}</b>.</p>
        @endif
        <div class="aksi-jawaban">
            <form method="POST" action="{{ route('provider.requests.accept', $item) }}"
                data-konfirmasi="Terima {{ $angka($diminta) }} {{ $satuan }} {{ $item->offer->title }} untuk {{ $pengrajin->name }}? Stok langsung berkurang.">
                @csrf
                <x-button type="submit" :disabled="$stok < $diminta" class="disabled:cursor-not-allowed disabled:opacity-50">Terima permintaan</x-button>
            </form>
            <details{{ $galat ? ' open' : '' }}>
                <summary>Tolak</summary>
                <form method="POST" action="{{ route('provider.requests.reject', $item) }}">
                    @csrf
                    <input type="hidden" name="item" value="{{ $item->id }}">
                    <label for="alasan-{{ $item->id }}">Alasan menolak (opsional)</label>
                    <input id="alasan-{{ $item->id }}" name="provider_note" type="text" maxlength="500"
                        value="{{ $galat ? old('provider_note') : '' }}"
                        @if ($galat) aria-invalid="true" aria-describedby="galat-{{ $item->id }}" @endif>
                    @if ($galat)
                        <p id="galat-{{ $item->id }}" class="text-merah-tombol">{{ $errors->first('provider_note') }}</p>
                    @endif
                    <x-button type="submit">Kirim penolakan</x-button>
                </form>
            </details>
        </div>
    @elseif ($batal)
        <p>Permintaan dibatalkan pengrajin. Tidak perlu dijawab lagi.</p>
    @elseif ($item->provider_status === ProviderItemStatus::Accepted)
        @if ($pengrajin->phone)
            <p>Hubungi pengrajin untuk serah terima.</p>
            <x-button :href="'tel:'.preg_replace('/[^0-9+]/', '', $pengrajin->phone)" variant="kedua">{{ $pengrajin->phone }}</x-button>
        @else
            <p>Pengrajin belum mengisi nomor telepon.</p>
        @endif
    @else
        <p>{{ $item->provider_note ? 'Alasanmu: '.$item->provider_note : 'Kamu menolak tanpa menulis alasan.' }}</p>
    @endif
</div>
