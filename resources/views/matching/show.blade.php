@extends('layouts.app')

@section('title', 'Hasil matching')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $rupiah = fn ($v) => 'Rp'.number_format((float) $v, 0, ',', '.');
    $satuan = $need->unit->label();
    $parameter = $run->matching_parameters;
    // Pada pencocokan ulang, jumlah yang dicari adalah sisa, bukan jumlah awal kebutuhan.
    $dibutuhkan = (float) ($parameter['kebutuhan']['jumlah'] ?? $need->required_quantity);
    $diperiksa = (int) $parameter['jumlah_penawaran_diperiksa'];
    $kandidat = (int) $parameter['jumlah_kandidat'];
    $ditolak = $parameter['ditolak'] ?? [];
    $jumlahDitolak = max(count($ditolak), $diperiksa - $kandidat);
    $paket = $run->bundles;
@endphp

@section('content')
    <x-page-header judul="Hasil Collective Fabric Matching" :kembali="route('buyer.needs.show', $need)" kembali-label="Kembali ke kebutuhan" class="mb-6" />

    {{-- Ringkasan kebutuhan dan jalur penyaringan --}}
    <section aria-labelledby="judul-kebutuhan" class="mb-8 grid gap-6 rounded-3xl border border-garis bg-white p-6 sm:p-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center lg:gap-10">
        <div class="min-w-0">
            <h2 id="judul-kebutuhan" class="text-2xl sm:text-[28px]">{{ $need->title }}</h2>
            <p class="mt-2 text-abu">
                <span class="font-sans font-bold text-tinta">{{ $angka($need->required_quantity) }} {{ $satuan }}</span>
                · {{ $need->category?->name ?? 'Jenis bebas' }}
                · Dijalankan <span class="font-sans">{{ $run->created_at->format('d/m/Y H:i') }}</span>
            </p>
            <p class="mt-4 max-w-[62ch] text-base text-tinta">
                {{ $kandidat }} dari {{ $diperiksa }} penawaran lolos syarat wajib.
                Rekomendasi disusun dengan algoritma berbasis aturan, bukan AI.
            </p>
        </div>
        <ol class="grid grid-cols-3 gap-2 sm:gap-3">
            @foreach ([[$diperiksa, 'penawaran diperiksa'], [$kandidat, 'lolos syarat wajib'], [$paket->count(), 'paket disusun']] as [$nilai, $keterangan])
                <li class="rounded-2xl bg-biru-tipis px-3 py-3 sm:min-w-32 sm:px-4">
                    <span class="block font-sans text-[28px] leading-none font-bold text-teal">{{ $nilai }}</span>
                    <span class="mt-1.5 block text-[15px] leading-snug text-tinta">{{ $keterangan }}</span>
                </li>
            @endforeach
        </ol>
    </section>

    @if ($rematchRequest)
        <div class="mb-8 rounded-3xl bg-biru px-6 py-5 sm:px-8">
            <p class="text-lg font-semibold text-teal">
                Pencocokan ulang untuk sisa {{ $angka($parameter['pencocokan_ulang']['sisa']) }} {{ $satuan }}
                dari <a href="{{ route('buyer.procurement.show', $rematchRequest) }}" class="text-teal">permintaan #{{ $rematchRequest->id }}</a>.
            </p>
            <p class="mt-1 text-base text-tinta">Penawaran yang sudah pernah masuk permintaan itu tidak diikutkan lagi. Paket yang kamu pilih ditambahkan ke permintaan yang sama.</p>
        </div>
    @endif

    @error('procurement')
        <x-alert jenis="error" class="mb-8">{{ $message }}</x-alert>
    @enderror

    @if ($paket->isEmpty())
        <x-empty-state :aksi-href="route('buyer.needs.edit', $need)" aksi-label="Ubah syarat kebutuhan" class="mb-8">
            Belum ada kombinasi yang layak untuk kebutuhan ini.
            @if ($jumlahDitolak > 0)
                Lihat alasannya di bagian penawaran yang tidak ikut, atau longgarkan syarat wajib.
            @else
                Saat ini belum ada penawaran aktif dalam satuan {{ $satuan }}.
            @endif
        </x-empty-state>
    @else
        {{-- Baris perbandingan: angka yang sama untuk semua paket, sejajar --}}
        @if ($paket->count() > 1)
            <section aria-labelledby="judul-banding" class="mb-10">
                <h2 id="judul-banding" class="mb-3 text-2xl">Bandingkan paket</h2>
                <x-card class="p-0! sm:p-0!">
                    <table class="tabel-responsif">
                        <caption class="sr-only">Perbandingan paket hasil matching</caption>
                        <thead>
                            <tr>
                                <th scope="col">Paket</th>
                                <th scope="col">Pemenuhan</th>
                                <th scope="col">Estimasi biaya</th>
                                <th scope="col">Penyedia</th>
                                <th scope="col">Skor akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paket as $bundle)
                                <tr>
                                    <th scope="row" data-label="Paket">
                                        <span class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                            <a href="#paket-{{ $bundle->rank }}" class="inline-flex min-h-12 items-center font-semibold text-teal">Paket {{ $bundle->rank }}</a>
                                            @if ($loop->first)
                                                <span class="text-[15px] font-semibold text-abu">Rekomendasi teratas</span>
                                            @endif
                                        </span>
                                    </th>
                                    <td data-label="Pemenuhan" class="font-sans">
                                        <span>{{ $angka($bundle->total_quantity) }} dari {{ $angka($dibutuhkan) }} {{ $satuan }} <span class="text-abu">({{ (int) round($bundle->fulfillment_ratio * 100) }}%)</span></span>
                                    </td>
                                    <td data-label="Estimasi biaya" class="font-sans">
                                        {{ $bundle->estimated_total_cost !== null ? $rupiah($bundle->estimated_total_cost) : 'Harga belum lengkap' }}
                                    </td>
                                    <td data-label="Penyedia" class="font-sans">{{ $bundle->provider_count }}</td>
                                    <td data-label="Skor akhir" class="font-sans"><span><span class="font-bold text-teal">{{ $angka($bundle->final_score) }}</span><span class="text-abu"> / 100</span></span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-card>
            </section>
        @endif

        @foreach ($paket as $bundle)
            <article id="paket-{{ $bundle->rank }}" aria-labelledby="judul-paket-{{ $bundle->rank }}"
                @class(['mb-8 scroll-mt-24 rounded-3xl border bg-white p-5 sm:p-8', 'border-teal-logo ring-1 ring-teal-logo' => $loop->first, 'border-garis' => ! $loop->first])>
                <header class="flex flex-wrap items-start justify-between gap-x-6 gap-y-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 id="judul-paket-{{ $bundle->rank }}" class="text-[30px] leading-tight">Paket <span class="font-sans font-bold">{{ $bundle->rank }}</span></h2>
                            @if ($loop->first)
                                <x-badge nada="teal">Rekomendasi teratas</x-badge>
                            @endif
                        </div>
                        <p class="mt-2 text-lg font-semibold text-tinta">{{ $bundle->explanation['ringkasan'] }}</p>
                    </div>
                    <p class="text-left sm:text-right">
                        <span class="font-sans text-[32px] leading-none font-bold text-teal">{{ $angka($bundle->final_score) }}</span>
                        <span class="block text-[15px] text-abu">skor akhir dari 100</span>
                    </p>
                </header>

                <x-matching.bar-pemenuhan class="mt-6" :items="$bundle->items" :dibutuhkan="$dibutuhkan" :satuan="$satuan" />

                @foreach ($bundle->explanation['peringatan'] as $peringatan)
                    <p class="mt-4 flex gap-3 rounded-r-2xl border-l-4 border-merah bg-krem px-4 py-3 text-base text-tinta">
                        <svg aria-hidden="true" class="mt-0.5 flex-none text-merah-tombol" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3 2 17h16L10 3Z"/><path d="M10 8.5v3.5M10 14.5v.01"/></svg>
                        <span>{{ $peringatan }}</span>
                    </p>
                @endforeach

                <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(320px,380px)]">
                    <section aria-labelledby="alasan-{{ $bundle->rank }}">
                        <h3 id="alasan-{{ $bundle->rank }}" class="text-xl">Kenapa paket ini</h3>
                        <ul class="mt-3 grid gap-2.5">
                            @foreach ($bundle->explanation['alasan'] as $alasan)
                                <li class="flex gap-3">
                                    <svg aria-hidden="true" class="mt-1 flex-none text-teal" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m3.5 9.5 3.5 3.5 7.5-8"/></svg>
                                    <span>{{ $alasan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <div class="self-start rounded-2xl bg-biru-tipis p-5">
                        @if ($rematchRequest)
                            <form method="POST" action="{{ route('buyer.procurement.append', [$rematchRequest, $bundle]) }}"
                                data-konfirmasi="Tambahkan Paket {{ $bundle->rank }} ke permintaan #{{ $rematchRequest->id }}?">
                                @csrf
                                <p class="mb-4 text-base text-tinta">Bagian dari paket ini dikirim ke {{ $bundle->provider_count }} penyedia sebagai tambahan untuk permintaan #{{ $rematchRequest->id }}.</p>
                                <x-button type="submit" class="w-full py-3 leading-snug!">Tambahkan ke permintaan #{{ $rematchRequest->id }}</x-button>
                            </form>
                        @elseif ($activeRequest)
                            <p class="text-base text-tinta">
                                Kebutuhan ini sudah punya
                                <a href="{{ route('buyer.procurement.show', $activeRequest) }}" class="font-semibold text-teal">permintaan yang sedang berjalan</a>.
                                Pantau jawaban penyedia dari sana.
                            </p>
                        @elseif ($need->status === \App\Enums\NeedStatus::Open)
                            <form method="POST" action="{{ route('buyer.procurement.store', $bundle) }}"
                                data-konfirmasi="Kirim permintaan Paket {{ $bundle->rank }} ke {{ $bundle->provider_count }} penyedia?">
                                @csrf
                                <p class="text-base text-tinta">Permintaan dikirim ke {{ $bundle->provider_count }} penyedia. Tiap penyedia menerima atau menolak bagiannya sendiri.</p>
                                <details class="group mt-3" @if ($errors->has('note')) open @endif>
                                    <summary class="flex min-h-12 cursor-pointer list-none items-center gap-2 font-semibold text-teal">
                                        <svg aria-hidden="true" class="flex-none transition-transform group-open:rotate-45" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M8 3v10M3 8h10"/></svg>
                                        Tambah catatan untuk penyedia
                                    </summary>
                                    <x-form.textarea name="note" id="note-{{ $bundle->id }}" label="Catatan untuk penyedia (opsional)" rows="3" maxlength="1000"
                                        hint="Misalnya jadwal ambil atau permintaan potongan. Maksimal 1.000 karakter." class="mt-1" />
                                </details>
                                <x-button type="submit" class="mt-2 w-full py-3 leading-snug!">Ajukan permintaan untuk paket ini</x-button>
                            </form>
                        @else
                            <p class="text-base text-tinta">Kebutuhan ini berstatus {{ $need->status->label() }}, jadi paket tidak bisa diajukan.</p>
                        @endif
                    </div>
                </div>

                <section aria-labelledby="rincian-{{ $bundle->rank }}" class="mt-8">
                    <h3 id="rincian-{{ $bundle->rank }}" class="mb-3 text-xl">Rincian per penyedia</h3>
                    <div class="overflow-hidden rounded-2xl border border-garis">
                        <table class="tabel-responsif">
                            <caption class="sr-only">Rincian penyedia Paket {{ $bundle->rank }}</caption>
                            <thead class="bg-krem">
                                <tr>
                                    <th scope="col">Penyedia</th>
                                    <th scope="col">Material</th>
                                    <th scope="col">Diambil</th>
                                    <th scope="col">Stok</th>
                                    <th scope="col">Skor item</th>
                                    <th scope="col">Lokasi</th>
                                    <th scope="col">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bundle->items as $item)
                                    <tr>
                                        <th scope="row" data-label="Penyedia" class="font-semibold">{{ $item->offer->provider->name }}</th>
                                        <td data-label="Material">
                                            <span>
                                                <x-katalog.foto :offer="$item->offer" />
                                                <a href="{{ route('marketplace.show', $item->offer) }}" class="font-semibold text-teal">{{ $item->offer->title }}</a>
                                                @if (! empty($item->score_breakdown['catatan']))
                                                    <span class="mt-0.5 block text-[15px] text-abu">{{ implode(', ', $item->score_breakdown['catatan']) }}</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td data-label="Diambil" class="font-sans font-bold whitespace-nowrap">{{ $angka($item->allocated_quantity) }} {{ $satuan }}</td>
                                        <td data-label="Stok" class="font-sans whitespace-nowrap">{{ $angka($item->offer->quantity_available) }} {{ $satuan }}</td>
                                        <td data-label="Skor item" class="font-sans">{{ $angka($item->item_score) }}</td>
                                        <td data-label="Lokasi">{{ $item->offer->location }}</td>
                                        <td data-label="Harga" class="font-sans whitespace-nowrap">{{ $item->offer->price !== null ? $rupiah($item->offer->price).'/'.$satuan : 'Belum dicantumkan' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <details class="group mt-6 rounded-2xl border border-garis">
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-5 font-semibold text-teal">
                        Rincian skor (akhir {{ $angka($bundle->final_score) }} dari 100)
                        <svg aria-hidden="true" class="flex-none transition-transform group-open:rotate-180" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 6 4 4 4-4"/></svg>
                    </summary>
                    <div class="px-5 pb-5">
                        <p class="text-base text-abu">Skor akhir adalah rata-rata berbobot dari komponen di bawah. Setiap komponen bernilai 0–100.</p>
                        <ul class="mt-4 grid gap-4">
                            {{-- Urutan tetap mengikuti $labels; MySQL tidak menjaga urutan kunci JSON. --}}
                            @foreach ($labels as $key => $label)
                                @isset($bundle->score_breakdown['komponen'][$key])
                                    @php($komponen = $bundle->score_breakdown['komponen'][$key])
                                    <li>
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-4">
                                            <span class="font-semibold text-tinta">{{ $label }}</span>
                                            <span class="font-sans text-base text-abu"><span class="font-bold text-tinta">{{ $angka($komponen['nilai']) }}</span> · bobot {{ $komponen['bobot'] }}%</span>
                                        </div>
                                        <div aria-hidden="true" class="mt-1.5 h-2 overflow-hidden rounded-full bg-biru-tipis">
                                            <div class="h-full rounded-full bg-teal" style="width: {{ max(0, min(100, (float) $komponen['nilai'])) }}%"></div>
                                        </div>
                                    </li>
                                @endisset
                            @endforeach
                        </ul>
                    </div>
                </details>
            </article>
        @endforeach
    @endif

    {{-- Transparansi aturan: penawaran yang gugur di syarat wajib. Dirender server, tidak dimuat lewat JS. --}}
    @if (! empty($ditolak))
        <details{{ $paket->isEmpty() ? ' open' : '' }} class="group mt-10 rounded-3xl border border-garis bg-white">
            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-4 px-6 py-3 sm:px-8">
                <span class="font-serif text-xl text-teal">Penawaran yang tidak ikut <span class="font-sans font-bold">({{ $jumlahDitolak }})</span></span>
                <svg aria-hidden="true" class="flex-none text-teal transition-transform group-open:rotate-180" width="18" height="18" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 6 4 4 4-4"/></svg>
            </summary>
            <div class="px-6 pb-6 sm:px-8">
                <p class="text-base text-abu">
                    Penawaran ini tidak memenuhi syarat wajib kebutuhanmu, jadi tidak ikut disusun menjadi paket.
                    @if (count($ditolak) < $jumlahDitolak)
                        Menampilkan {{ count($ditolak) }} dari {{ $jumlahDitolak }}.
                    @endif
                </p>
                <ul class="mt-3 divide-y divide-garis">
                    @foreach ($ditolak as $item)
                        <li class="grid gap-1 py-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] sm:gap-6">
                            <span>
                                <span class="block font-semibold text-tinta">{{ $item['title'] }}</span>
                                <span class="block text-[15px] text-abu">{{ $item['provider'] ?? '-' }}</span>
                            </span>
                            <span class="flex gap-2 text-base text-tinta">
                                <svg aria-hidden="true" class="mt-1 flex-none text-merah-tombol" width="14" height="14" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m3 3 6 6M9 3 3 9"/></svg>
                                {{ $item['alasan'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </details>
    @endif
@endsection
