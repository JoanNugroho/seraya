@extends('layouts.app')

@section('title', 'Hasil matching')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $rupiah = fn ($v) => 'Rp'.number_format((float) $v, 0, ',', '.');
    $satuan = $need->unit->label();
@endphp

@section('content')
    <p class="mb-4"><a href="{{ route('buyer.needs.show', $need) }}">Kembali ke kebutuhan</a></p>
    <h1 class="mb-2 text-3xl">Hasil Collective Fabric Matching</h1>
    <p class="mb-1">{{ $need->title }}: {{ $angka($need->required_quantity) }} {{ $satuan }}</p>
    @if ($rematchRequest)
        <p class="mb-1 font-semibold">
            Pencocokan ulang untuk sisa {{ $angka($run->matching_parameters['pencocokan_ulang']['sisa']) }} {{ $satuan }}
            dari <a href="{{ route('buyer.procurement.show', $rematchRequest) }}">permintaan #{{ $rematchRequest->id }}</a>.
        </p>
    @endif
    @error('procurement')
        <p role="alert" class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror
    <p class="mb-6 text-base text-abu">
        Dijalankan {{ $run->created_at->format('d/m/Y H:i') }}.
        {{ $run->matching_parameters['jumlah_kandidat'] }} dari {{ $run->matching_parameters['jumlah_penawaran_diperiksa'] }} penawaran lolos syarat wajib.
        Rekomendasi disusun dengan algoritma berbasis aturan, bukan AI.
    </p>

    @forelse ($run->bundles as $bundle)
        <section class="mb-8 rounded-lg border border-garis bg-white p-5">
            <h2 class="mb-1 text-2xl">Paket {{ $bundle->rank }}</h2>
            <p class="mb-3 font-semibold">{{ $bundle->explanation['ringkasan'] }}</p>

            @foreach ($bundle->explanation['peringatan'] as $peringatan)
                <p class="mb-2 rounded bg-biru-tipis px-3 py-2">{{ $peringatan }}</p>
            @endforeach

            <table class="mb-4 w-full border-collapse text-left text-base">
                <thead>
                    <tr class="border-b border-garis">
                        <th class="py-2">Penyedia</th>
                        <th>Material</th>
                        <th>Diambil</th>
                        <th>Stok</th>
                        <th>Skor</th>
                        <th>Lokasi</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bundle->items as $item)
                        <tr class="border-b border-garis align-top">
                            <td class="py-2">{{ $item->offer->provider->name }}</td>
                            <td>
                                <a href="{{ route('marketplace.show', $item->offer) }}">{{ $item->offer->title }}</a>
                                <br><span class="text-abu">{{ implode(', ', $item->score_breakdown['catatan'] ?? []) }}</span>
                            </td>
                            <td>{{ $angka($item->allocated_quantity) }} {{ $satuan }}</td>
                            <td>{{ $angka($item->offer->quantity_available) }} {{ $satuan }}</td>
                            <td>{{ $angka($item->item_score) }}</td>
                            <td>{{ $item->offer->location }}</td>
                            <td>{{ $item->offer->price !== null ? $rupiah($item->offer->price).'/'.$satuan : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h3 class="mb-1 text-lg">Kenapa paket ini</h3>
            <ul class="mb-4 list-disc pl-6">
                @foreach ($bundle->explanation['alasan'] as $alasan)
                    <li>{{ $alasan }}</li>
                @endforeach
            </ul>

            @if ($rematchRequest)
                <form method="POST" action="{{ route('buyer.procurement.append', [$rematchRequest, $bundle]) }}" class="mb-4">
                    @csrf
                    <x-button type="submit">Tambahkan ke permintaan #{{ $rematchRequest->id }}</x-button>
                </form>
            @elseif ($activeRequest)
                <p class="mb-4 text-abu">Kebutuhan ini sudah punya <a href="{{ route('buyer.procurement.show', $activeRequest) }}">permintaan yang sedang berjalan</a>.</p>
            @elseif ($need->status === \App\Enums\NeedStatus::Open)
                <form method="POST" action="{{ route('buyer.procurement.store', $bundle) }}" class="mb-4 max-w-xl">
                    @csrf
                    <label for="note-{{ $bundle->id }}" class="mb-1 block font-semibold">Catatan untuk penyedia (opsional)</label>
                    <textarea id="note-{{ $bundle->id }}" name="note" rows="2" class="mb-3 block w-full rounded-lg border border-garis bg-white px-3 py-2"></textarea>
                    <x-button type="submit">Ajukan permintaan untuk paket ini</x-button>
                </form>
            @endif

            <details>
                <summary class="min-h-12 cursor-pointer">Rincian skor (akhir {{ $angka($bundle->final_score) }} dari 100)</summary>
                <table class="mt-2 border-collapse text-left text-base">
                    <thead><tr><th class="pr-6">Komponen</th><th class="pr-6">Nilai</th><th>Bobot</th></tr></thead>
                    <tbody>
                        {{-- Urutan tetap mengikuti $labels; MySQL tidak menjaga urutan kunci JSON. --}}
                        @foreach ($labels as $key => $label)
                            @isset($bundle->score_breakdown['komponen'][$key])
                                @php($komponen = $bundle->score_breakdown['komponen'][$key])
                                <tr><td class="pr-6">{{ $label }}</td><td class="pr-6">{{ $angka($komponen['nilai']) }}</td><td>{{ $komponen['bobot'] }}</td></tr>
                            @endisset
                        @endforeach
                    </tbody>
                </table>
            </details>
        </section>
    @empty
        <p class="mb-8">Belum ada kombinasi yang layak untuk kebutuhan ini. Lihat alasan penolakan di bawah, atau longgarkan syarat wajib.</p>
    @endforelse

    @if (! empty($run->matching_parameters['ditolak']))
        <h2 class="mb-2 text-xl">Penawaran yang tidak ikut</h2>
        <ul class="list-disc pl-6">
            @foreach ($run->matching_parameters['ditolak'] as $ditolak)
                <li>{{ $ditolak['title'] }} ({{ $ditolak['provider'] ?? '-' }}): {{ $ditolak['alasan'] }}</li>
            @endforeach
        </ul>
    @endif
@endsection
