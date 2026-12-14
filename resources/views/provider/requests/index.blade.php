@extends('layouts.app')

@section('title', 'Permintaan masuk')

@use('App\Enums\ProcurementStatus')
@use('App\Enums\ProviderItemStatus')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $telepon = fn (?string $nomor) => preg_replace('/[^0-9+]/', '', (string) $nomor);
    $bisaDijawab = fn ($item) => $item->provider_status === ProviderItemStatus::Pending
        && $item->request->status !== ProcurementStatus::Cancelled;
    [$perluDijawab, $riwayat] = $items->getCollection()->partition($bisaDijawab);
    // Setelah galat validasi alasan tolak, buka lagi lipatan tolak milik item yang sama.
    $itemGalat = $errors->has('provider_note') ? (int) old('item') : null;
@endphp

@section('content')
    <x-page-header judul="Permintaan masuk"
        deskripsi="Stok baru dikurangi saat kamu menerima. Harga, pengiriman, dan serah terima disepakati langsung dengan pengrajin." />

    @error('procurement')
        <x-alert jenis="error" class="mb-8">{{ $message }}</x-alert>
    @enderror

    @if ($items->isEmpty())
        <x-empty-state :aksi-href="route('provider.offers.index')" aksi-label="Lihat penawaran saya">
            Belum ada permintaan masuk. Permintaan muncul di sini setelah pengrajin memilih paket yang memakai penawaranmu.
        </x-empty-state>
    @else
        <section aria-labelledby="judul-perlu" class="mb-12">
            <h2 id="judul-perlu" class="mb-4 text-2xl">Perlu dijawab <span class="font-sans font-bold">({{ $perluDijawab->count() }})</span></h2>

            @if ($perluDijawab->isEmpty())
                <p class="rounded-3xl border border-dashed border-teal-logo bg-white/60 px-6 py-6 text-tinta">Tidak ada permintaan yang menunggu jawabanmu di halaman ini.</p>
            @else
                <div class="grid gap-5">
                    @foreach ($perluDijawab as $item)
                        @php
                            $satuan = $item->unit->label();
                            $diminta = (float) $item->requested_quantity;
                            $stok = (float) $item->offer->quantity_available;
                            $kurang = $stok < $diminta;
                        @endphp
                        <article aria-labelledby="permintaan-{{ $item->id }}" class="rounded-3xl border border-garis bg-white p-5 sm:p-7">
                            <h3 id="permintaan-{{ $item->id }}" class="text-[22px] leading-snug">{{ $item->offer->title }}</h3>
                            <p class="mt-1 max-w-[70ch] text-base text-abu">
                                Untuk “{{ $item->request->need->title }}” dari
                                <span class="font-semibold text-tinta">{{ $item->request->buyer->name }}</span>@if ($item->request->buyer->location), {{ $item->request->buyer->location }}@endif.
                                Dikirim <span class="font-sans">{{ $item->created_at->format('d/m/Y') }}</span>.
                            </p>

                            <dl class="mt-5 grid max-w-md grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-biru-tipis px-4 py-3">
                                    <dt class="text-[15px] text-tinta">Diminta</dt>
                                    <dd class="font-sans text-2xl font-bold text-teal">{{ $angka($diminta) }} {{ $satuan }}</dd>
                                </div>
                                <div @class(['rounded-2xl px-4 py-3', 'bg-biru-tipis' => ! $kurang, 'bg-krem ring-1 ring-merah-tombol/40 ring-inset' => $kurang])>
                                    <dt class="text-[15px] text-tinta">Stok sekarang</dt>
                                    <dd @class(['font-sans text-2xl font-bold', 'text-teal' => ! $kurang, 'text-merah-tombol' => $kurang])>{{ $angka($stok) }} {{ $satuan }}</dd>
                                </div>
                            </dl>

                            @if ($kurang)
                                <p class="mt-4 flex gap-3 rounded-r-2xl border-l-4 border-merah bg-krem px-4 py-3 text-base text-tinta">
                                    <svg aria-hidden="true" class="mt-0.5 flex-none text-merah-tombol" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3 2 17h16L10 3Z"/><path d="M10 8.5v3.5M10 14.5v.01"/></svg>
                                    <span>
                                        Stok sekarang kurang dari yang diminta, jadi permintaan ini belum bisa diterima.
                                        <a href="{{ route('provider.offers.edit', $item->offer) }}" class="font-semibold text-teal">Perbarui stok</a> dulu atau tolak permintaan ini.
                                    </span>
                                </p>
                            @else
                                <p class="mt-3 text-base text-abu">Kalau diterima, stok penawaran ini menjadi <span class="font-sans font-semibold text-tinta">{{ $angka($stok - $diminta) }} {{ $satuan }}</span>.</p>
                            @endif

                            @if ($item->request->note)
                                <div class="mt-4 max-w-[70ch]">
                                    <p class="text-[15px] font-semibold text-tinta">Catatan pengrajin</p>
                                    <p class="mt-1 border-l-2 border-garis pl-3 text-base text-tinta">{{ $item->request->note }}</p>
                                </div>
                            @endif

                            <div class="mt-6 flex flex-wrap items-start gap-3">
                                <form method="POST" action="{{ route('provider.requests.accept', $item) }}"
                                    data-konfirmasi="Terima {{ $angka($diminta) }} {{ $satuan }} {{ $item->offer->title }} untuk {{ $item->request->buyer->name }}? Stok langsung berkurang.">
                                    @csrf
                                    <x-button type="submit">Terima permintaan</x-button>
                                </form>

                                <details{{ $itemGalat === $item->id ? ' open' : '' }} class="group open:basis-full">
                                    <summary class="inline-flex min-h-[52px] cursor-pointer list-none items-center gap-2 rounded-full bg-white px-6.5 text-[17px] font-semibold text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">
                                        Tolak
                                        <svg aria-hidden="true" class="flex-none transition-transform group-open:rotate-180 motion-reduce:transition-none" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 6 4 4 4-4"/></svg>
                                    </summary>
                                    <form method="POST" action="{{ route('provider.requests.reject', $item) }}" class="mt-4 max-w-xl rounded-2xl bg-krem p-5">
                                        @csrf
                                        <input type="hidden" name="item" value="{{ $item->id }}">
                                        {{-- Input ditulis langsung (bukan x-form.field) supaya old input dan galat hanya muncul di item yang dikirim. --}}
                                        @php $galatDiSini = $itemGalat === $item->id; @endphp
                                        <div class="mb-5">
                                            <label for="alasan-{{ $item->id }}" class="mb-1.5 block font-semibold text-tinta">Alasan menolak (opsional)</label>
                                            <input id="alasan-{{ $item->id }}" name="provider_note" type="text" maxlength="500"
                                                value="{{ $galatDiSini ? old('provider_note') : '' }}"
                                                aria-describedby="alasan-{{ $item->id }}-hint{{ $galatDiSini ? ' alasan-'.$item->id.'-error' : '' }}"
                                                @if ($galatDiSini) aria-invalid="true" @endif
                                                @class(['block min-h-12 w-full rounded-xl border bg-white px-4 text-tinta', 'border-merah-tombol' => $galatDiSini, 'border-garis focus:border-teal' => ! $galatDiSini])>
                                            <p id="alasan-{{ $item->id }}-hint" class="mt-1.5 text-base text-abu">Pengrajin melihat alasan ini, lalu bisa mencari pengganti dari penyedia lain.</p>
                                            @if ($galatDiSini)
                                                <p id="alasan-{{ $item->id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $errors->first('provider_note') }}</p>
                                            @endif
                                        </div>
                                        <x-button type="submit">Kirim penolakan</x-button>
                                    </form>
                                </details>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($riwayat->isNotEmpty())
            <section aria-labelledby="judul-riwayat">
                <h2 id="judul-riwayat" class="mb-4 text-2xl">Sudah dijawab atau dibatalkan</h2>
                <ul class="divide-y divide-garis overflow-hidden rounded-3xl border border-garis bg-white">
                    @foreach ($riwayat as $item)
                        @php
                            $satuan = $item->unit->label();
                            $batal = $item->request->status === ProcurementStatus::Cancelled && $item->provider_status === ProviderItemStatus::Pending;
                        @endphp
                        <li class="grid gap-x-8 gap-y-3 px-5 py-5 sm:px-7 md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
                            <div class="min-w-0">
                                <p class="font-semibold text-tinta">{{ $item->offer->title }}</p>
                                <p class="text-base text-abu">Untuk “{{ $item->request->need->title }}” dari {{ $item->request->buyer->name }}</p>
                                <p class="mt-2 flex flex-wrap items-center gap-3">
                                    <span class="font-sans text-lg font-bold text-tinta">{{ $angka($item->requested_quantity) }} {{ $satuan }}</span>
                                    @if ($batal)
                                        <x-badge nada="abu">Permintaan dibatalkan pengrajin</x-badge>
                                    @else
                                        <x-badge :status="$item->provider_status" />
                                    @endif
                                </p>
                            </div>
                            <div class="min-w-0 text-base text-tinta">
                                @if ($item->provider_status === ProviderItemStatus::Accepted)
                                    @if ($item->request->buyer->phone)
                                        <p>Hubungi pengrajin untuk serah terima:</p>
                                        <a href="tel:{{ $telepon($item->request->buyer->phone) }}"
                                            class="mt-2 inline-flex min-h-12 items-center gap-2.5 rounded-full bg-white px-5 font-sans font-semibold text-teal no-underline ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">
                                            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 2.5h-2a2 2 0 0 0-2 2.2 15 15 0 0 0 12.8 12.8 2 2 0 0 0 2.2-2v-2l-3.5-1.5-1.7 1.7a11 11 0 0 1-4.5-4.5L9.5 7.5 8 4Z"/></svg>
                                            {{ $item->request->buyer->phone }}
                                        </a>
                                    @else
                                        <p class="text-abu">Pengrajin belum mengisi nomor telepon.</p>
                                    @endif
                                @elseif ($item->provider_status === ProviderItemStatus::Rejected)
                                    <p class="text-abu">{{ $item->provider_note ? 'Alasanmu: '.$item->provider_note : 'Kamu menolak tanpa menulis alasan.' }}</p>
                                @elseif ($batal)
                                    <p class="text-abu">Tidak perlu dijawab lagi.</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <div class="mt-8">{{ $items->links() }}</div>
    @endif
@endsection
