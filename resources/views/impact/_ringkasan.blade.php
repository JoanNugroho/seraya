{{-- Ringkasan dampak per satuan. Perlu $ringkasan (lihat ImpactService) dan $kosong (kalimat saat belum ada data). --}}
@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $untukPenyedia = $untukPenyedia ?? false;
    // Admin tidak punya halaman detail permintaan; rute pengrajin akan 403.
    $tanpaTautan = $tanpaTautan ?? false;
@endphp

<x-alert jenis="info" class="mb-8">
    Angka di halaman ini hanya berasal dari konfirmasi pengrajin: berapa yang <strong>diterima</strong> dan berapa yang <strong>dimanfaatkan kembali</strong>.
    Jumlah penawaran atau permintaan tidak ikut dihitung. Tiap satuan dihitung sendiri, tanpa konversi ke CO₂ atau rupiah.
</x-alert>

@if ($ringkasan['per_satuan'] === [])
    <x-empty-state>{{ $kosong }}</x-empty-state>
@else
    <section aria-labelledby="judul-total" class="mb-10">
        <h2 id="judul-total" class="mb-4 text-2xl">Total per satuan</h2>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($ringkasan['per_satuan'] as $baris)
                <x-card as="section" :aria-label="'Satuan '.$baris['satuan']->label()">
                    <h3 class="text-xl">{{ ucfirst($baris['satuan']->label()) }}</h3>
                    <dl class="mt-3 space-y-2">
                        <div class="flex items-baseline justify-between gap-4"><dt class="text-tinta">Diterima</dt><dd class="font-sans text-2xl font-bold tabular-nums text-teal">{{ $fmt($baris['diterima']) }} {{ $baris['satuan']->label() }}</dd></div>
                        <div class="flex items-baseline justify-between gap-4"><dt class="text-tinta">Dimanfaatkan kembali</dt><dd class="font-sans text-2xl font-bold tabular-nums text-teal">{{ $fmt($baris['dimanfaatkan']) }} {{ $baris['satuan']->label() }}</dd></div>
                        <div class="flex items-baseline justify-between gap-4"><dt class="text-abu">Jumlah konfirmasi</dt><dd class="font-sans tabular-nums text-abu">{{ $baris['jumlah_item'] }}</dd></div>
                    </dl>
                </x-card>
            @endforeach
        </div>
    </section>

    <section aria-labelledby="judul-terbaru">
        <h2 id="judul-terbaru" class="mb-4 text-2xl">Konfirmasi terbaru</h2>
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Konfirmasi dampak terbaru</caption>
                <thead>
                    <tr>
                        <th scope="col">Material</th>
                        <th scope="col">{{ $untukPenyedia ? 'Pengrajin' : 'Penyedia' }}</th>
                        <th scope="col">Diterima</th>
                        <th scope="col">Dimanfaatkan kembali</th>
                        <th scope="col">Dikonfirmasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ringkasan['terbaru'] as $r)
                        <tr>
                            <th scope="row" data-label="Material" class="font-semibold text-tinta">
                                @if ($tanpaTautan)
                                    {{ $r->item->offer?->title ?? 'Material' }}
                                @else
                                    <a href="{{ $untukPenyedia ? route('provider.requests.index') : route('buyer.procurement.show', $r->item->request_id) }}" class="text-teal">{{ $r->item->offer?->title ?? 'Material' }}</a>
                                @endif
                            </th>
                            <td data-label="{{ $untukPenyedia ? 'Pengrajin' : 'Penyedia' }}">{{ $untukPenyedia ? $r->item->request->buyer->name : $r->item->provider->name }}</td>
                            <td data-label="Diterima">{{ $fmt($r->quantity_received) }} {{ $r->unit->label() }}</td>
                            <td data-label="Dimanfaatkan kembali">{{ $fmt($r->quantity_reused) }} {{ $r->unit->label() }}</td>
                            <td data-label="Dikonfirmasi">{{ $r->confirmed_at->locale('id')->isoFormat('D MMM YYYY') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
    </section>
@endif
