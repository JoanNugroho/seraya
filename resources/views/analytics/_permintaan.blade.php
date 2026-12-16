{{-- Ringkasan permintaan material. Perlu $demand (lihat DemandIntelligenceService); $untukPenyedia membuka penanda stok. --}}
@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $untukPenyedia = $untukPenyedia ?? false;
    $satuan = fn (array $jumlah) => collect($jumlah)->map(fn ($v, $k) => $fmt($v).' '.App\Enums\Unit::from($k)->label())->implode(' · ') ?: '-';
    $maksTerbuka = max(1, collect($demand['per_kategori'])->max('terbuka') ?? 0);
    $maksDicari = max(1, collect($demand['paling_dicari'])->max('jumlah') ?? 0);
    $totalPermintaan = array_sum($demand['permintaan_per_status']);
    $maksStatus = max(1, ...array_values($demand['permintaan_per_status']));
    $belum = $demand['belum_terpenuhi'];
@endphp

<x-alert jenis="info" class="mb-8">
    Dihitung dari kebutuhan dan permintaan yang tercatat di SERAYA, bukan prediksi pasar.
    Tiap satuan dihitung sendiri, tanpa konversi. Kebutuhan baru dan permintaan dihitung dari {{ $demand['hari'] }} hari terakhir.
</x-alert>

@if ($demand['per_kategori'] === [])
    <x-empty-state>Belum ada kebutuhan yang tercatat di SERAYA.</x-empty-state>
@else
    <section aria-labelledby="judul-belum" class="mb-10">
        <h2 id="judul-belum" class="mb-4 text-2xl">Belum terpenuhi</h2>
        <x-card>
            <p class="text-tinta"><strong class="font-sans text-2xl tabular-nums text-teal">{{ $belum['jumlah'] }}</strong> kebutuhan terbuka belum punya permintaan yang diterima penyedia.</p>
            @if ($belum['sisa'] !== [])
                <p class="mt-2 text-tinta">Sisa yang masih dicari: <strong>{{ $satuan($belum['sisa']) }}</strong></p>
            @endif
        </x-card>
    </section>

    <section aria-labelledby="judul-kategori" class="mb-10">
        <h2 id="judul-kategori" class="mb-4 text-2xl">Kebutuhan terbuka per kategori</h2>
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Kebutuhan terbuka per kategori material</caption>
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Kebutuhan terbuka</th>
                        <th scope="col">Jumlah terbuka</th>
                        <th scope="col">Baru ({{ $demand['hari'] }} hari)</th>
                        @if ($untukPenyedia)<th scope="col">Stokmu</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($demand['per_kategori'] as $baris)
                        <tr>
                            <th scope="row" data-label="Kategori" class="font-semibold text-tinta">{{ $baris['kategori'] }}</th>
                            <td data-label="Kebutuhan terbuka">
                                <div class="flex items-center gap-3">
                                    <span class="h-3 w-24 shrink-0 overflow-hidden rounded-full bg-garis" aria-hidden="true"><span class="block h-full rounded-full bg-teal" style="width: {{ round(100 * $baris['terbuka'] / $maksTerbuka) }}%"></span></span>
                                    <span class="tabular-nums">{{ $baris['terbuka'] }}</span>
                                </div>
                            </td>
                            <td data-label="Jumlah terbuka">{{ $satuan($baris['jumlah']) }}</td>
                            <td data-label="Baru ({{ $demand['hari'] }} hari)" class="tabular-nums">{{ $baris['baru'] }}</td>
                            @if ($untukPenyedia)
                                <td data-label="Stokmu">
                                    @if ($baris['punya_stok'])
                                        <x-badge>Kamu punya stok</x-badge>
                                    @else
                                        <span class="text-abu">Belum ada stok</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
    </section>

    <div class="grid gap-8 lg:grid-cols-2">
        <section aria-labelledby="judul-dicari">
            <h2 id="judul-dicari" class="mb-4 text-2xl">Paling sering dicari</h2>
            <x-card>
                @forelse ($demand['paling_dicari'] as $baris)
                    <div class="mb-3 last:mb-0">
                        <div class="flex items-baseline justify-between gap-4"><span class="text-tinta">{{ $baris['kategori'] }}</span><span class="font-sans font-bold tabular-nums text-teal">{{ $baris['jumlah'] }} kebutuhan</span></div>
                        <span class="mt-1 block h-3 overflow-hidden rounded-full bg-garis" aria-hidden="true"><span class="block h-full rounded-full bg-teal" style="width: {{ round(100 * $baris['jumlah'] / $maksDicari) }}%"></span></span>
                    </div>
                @empty
                    <p class="text-abu">Belum ada kebutuhan baru dalam {{ $demand['hari'] }} hari terakhir.</p>
                @endforelse
            </x-card>
        </section>

        <section aria-labelledby="judul-status">
            <h2 id="judul-status" class="mb-4 text-2xl">Permintaan pengadaan</h2>
            <x-card>
                <p class="mb-3 text-tinta">{{ $totalPermintaan }} permintaan dalam {{ $demand['hari'] }} hari terakhir.</p>
                @foreach ($demand['permintaan_per_status'] as $status => $jumlah)
                    <div class="mb-3 last:mb-0">
                        <div class="flex items-baseline justify-between gap-4"><span class="text-tinta">{{ App\Enums\ProcurementStatus::from($status)->label() }}</span><span class="font-sans font-bold tabular-nums text-teal">{{ $jumlah }}</span></div>
                        <span class="mt-1 block h-3 overflow-hidden rounded-full bg-garis" aria-hidden="true"><span class="block h-full rounded-full bg-teal" style="width: {{ round(100 * $jumlah / $maksStatus) }}%"></span></span>
                    </div>
                @endforeach
            </x-card>
        </section>
    </div>
@endif
