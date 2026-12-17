@extends('layouts.app')

@section('title', 'Permintaan #'.$procurement->id)

@use('App\Enums\NeedStatus')
@use('App\Enums\ProcurementStatus')
@use('App\Enums\ProviderItemStatus')

@php
    $angka = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $rupiah = fn ($v) => 'Rp'.number_format((float) $v, 0, ',', '.');
    $satuan = $procurement->need->unit->label();
    $items = $procurement->items;
    $dibatalkan = $procurement->status === ProcurementStatus::Cancelled;
    $berjalan = in_array($procurement->status, [ProcurementStatus::Pending, ProcurementStatus::PartiallyAccepted, ProcurementStatus::Rejected], true);
    $bisaCariPengganti = $berjalan && $remaining > 0 && $procurement->need->status === NeedStatus::Open;
    $bisaBatal = in_array($procurement->status, [ProcurementStatus::Pending, ProcurementStatus::Rejected], true);
    $hitung = fn (ProviderItemStatus $s) => $items->filter(fn ($i) => $i->provider_status === $s)->count();
    $jumlahTerima = $hitung(ProviderItemStatus::Accepted);
    $jumlahTunggu = $hitung(ProviderItemStatus::Pending);
    $jumlahTolak = $hitung(ProviderItemStatus::Rejected);
    $telepon = fn (?string $nomor) => preg_replace('/[^0-9+]/', '', (string) $nomor);
    $target = (float) $procurement->need->required_quantity;
    $setuju = $items->where('provider_status', ProviderItemStatus::Accepted)->sum('requested_quantity');
    $tunggu = $items->where('provider_status', ProviderItemStatus::Pending)->sum('requested_quantity');
    $persen = fn ($jumlah) => min(100, round($jumlah * 100 / max(0.01, $target), 3));
    $warna = match ($procurement->status) {
        ProcurementStatus::Pending => 'honey',
        ProcurementStatus::Rejected, ProcurementStatus::Cancelled => 'red',
        default => 'green'
    };
@endphp
@use('App\Support\TampilanPengrajin', 'Karya')
@use('App\Support\TampilanPenyedia', 'Toko')

@section('content')
    <div class="karya60">
        <x-karya.kembali :href="route('buyer.procurement.index')" label="daftar permintaan" />
        <div class="row heading">
            <x-karya.judul :teks="'Permintaan #'.$procurement->id" />
            <span class="pill {{ $warna }}"><x-karya.ikon :nama="$warna === 'green' ? 'ok' : ($warna === 'red' ? 'x' : 'time')" />{{ $procurement->status->label() }}</span>
        </div>
        @error('procurement') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
        <div class="request-top">
            <section class="card pad">
                <a class="lineitem" href="{{ route('buyer.needs.show', $procurement->need) }}">
                    <img src="{{ Karya::foto($procurement->need) }}" alt="">
                    <div><h2>{{ Karya::teks($procurement->need->title) }}</h2>
                        <p>Dikirim {{ $procurement->created_at->locale('id')->isoFormat('D MMM YYYY') }} · {{ $items->count() }} penyedia</p>
                    </div>
                </a>
                @unless ($dibatalkan)
                    <div class="row fulfilled"><b>{{ $angka($setuju) }} dari {{ $angka($target) }} {{ $satuan }} disetujui</b><strong>{{ $angka($persen($setuju)) }}%</strong></div>
                    <div class="bar meter" aria-hidden="true">
                        <i style="width:{{ $persen($setuju) }}%"></i><i style="width:{{ $persen($tunggu) }}%"></i>
                    </div>
                    <div class="key">
                        <div><span>Disetujui</span><b>{{ $angka($setuju) }} {{ $satuan }}</b></div>
                        <div><span>Menunggu</span><b>{{ $angka($tunggu) }} {{ $satuan }}</b></div>
                        <div><span>Masih dicari</span><b>{{ $angka($remaining) }} {{ $satuan }}</b></div>
                    </div>
                @endunless
            </section>
            <aside class="sew remaining">
                <img src="{{ asset('images/dashboard/'.(Str::contains(mb_strtolower($procurement->need->category?->name ?? ''), ['jeans','denim']) ? 'denim-v58' : 'gulung').'.webp') }}" alt="">
                @if ($dibatalkan)
                    <h3>Permintaan ini dibatalkan</h3>
                    <p>Kalau masih butuh material, cari paket lagi dari halaman kebutuhan.</p>
                    <a class="btn cream" href="{{ route('buyer.needs.show', $procurement->need) }}">Lihat kebutuhan</a>
                @elseif ($remaining > 0)
                    <h3>Masih dicari</h3>
                    <strong aria-label="Sisa kebutuhan yang belum diminta">{{ $angka($remaining) }} {{ $satuan }}</strong>
                    @if ($bisaCariPengganti)
                        <p>@if ($jumlahTolak){{ $jumlahTolak }} penyedia menolak. @endif Cari pengganti untuk sisa kain ini.</p>
                        <form method="POST" action="{{ route('buyer.procurement.rematch', $procurement) }}">
                            @csrf
                            <button class="btn cream" aria-label="Cari pengganti untuk sisa {{ $angka($remaining) }} {{ $satuan }}"><x-karya.ikon nama="search" />Cari pengganti</button>
                        </form>
                    @else
                        <p>Pencarian pengganti tersedia saat kebutuhan dan permintaan masih terbuka.</p>
                    @endif
                @else
                    <h3>{{ $jumlahTunggu ? 'Menunggu jawaban' : 'Kebutuhan terpenuhi' }}</h3>
                    <p>{{ $jumlahTunggu ? $jumlahTunggu.' penyedia belum menjawab permintaanmu.' : 'Hubungi penyedia untuk menyepakati serah terima kain.' }}</p>
                @endif
            </aside>
        </div>
        <div class="row sectiontitle">
            <h2>Jawaban penyedia</h2>
            @unless ($dibatalkan)
                <span>{{ $jumlahTerima + $jumlahTolak }} dari {{ $items->count() }} sudah menjawab</span>
            @endunless
        </div>
        @unless ($dibatalkan)
            <p class="sr-only">{{ $jumlahTerima }} dari {{ $items->count() }} penyedia sudah menerima</p>
        @endunless
        <section class="card answer">
            @foreach ($items as $item)
                @php
                    $status = $item->provider_status;
                    $terima = $status === ProviderItemStatus::Accepted;
                    $tolak = $status === ProviderItemStatus::Rejected;
                    $bahan = Toko::material($item->offer, $item->provider);
                    $alasan = $item->provider_note;
                    if (auth()->user()->email === 'pengrajin@contoh.seraya.test' && $alasan === 'Data contoh: stok sudah terpakai.') {
                        $alasan = 'Stok sudah dipakai untuk pesanan lain.';
                    }
                @endphp
                <div id="item-{{ $item->id }}" class="jawaban">
                    <div class="supplier">
                        <div class="lineitem">
                            <x-karya.bahan :offer="$item->offer" :provider="$item->provider" />
                            <div><h3>{{ Toko::nama($item->provider) }}</h3>
                                <small>{{ $bahan->judul }} · {{ $angka($item->requested_quantity) }} {{ $satuan }}</small>
                            </div>
                        </div>
                        <div><span class="pill {{ $terima ? 'green' : ($tolak ? 'red' : 'honey') }}">
                            <x-karya.ikon :nama="$terima ? 'ok' : ($tolak ? 'x' : 'time')" />
                            {{ $dibatalkan && !$terima && !$tolak ? 'Tidak dijawab' : $status->label() }}
                        </span></div>
                        <p>
                            @if ($terima)
                                {{ $item->agreed_price !== null ? $rupiah($item->agreed_price).'/'.$satuan.' disepakati.' : 'Sepakati harga dengan penyedia.' }}
                            @elseif ($tolak)
                                {{ $alasan ?: 'Penyedia tidak menulis alasan.' }}
                            @else
                                {{ $dibatalkan ? 'Dibatalkan sebelum dijawab.' : 'Menunggu konfirmasi stok.' }}
                            @endif
                        </p>
                        <button type="button" class="link" data-buka-jawaban hidden aria-controls="jawaban-{{ $item->id }}">{{ $terima ? 'Lihat penerimaan' : 'Rincian' }} <x-karya.ikon nama="right" /></button>
                    </div>
                    <div id="jawaban-{{ $item->id }}" class="rincian60" @if ($errors->has('impact_'.$item->id) || (string) old('_item') === (string) $item->id) data-galat @endif>
                        <p><b>{{ $bahan->judul }}</b> · {{ $item->offer->location }}</p>
                        @if ($bahan->deskripsi)<p>{{ $bahan->deskripsi }}</p>@endif
                        @if ($terima)
                            <p>Sepakati pengiriman dan serah terima langsung dengan penyedia.</p>
                            @if ($item->provider->phone)
                                <p class="mt-1">Hubungi untuk serah terima:</p>
                                <a href="tel:{{ $telepon($item->provider->phone) }}"
                                    class="mt-2 inline-flex min-h-12 items-center gap-2.5 rounded-full bg-white px-5 font-sans font-semibold text-teal no-underline ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">
                                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 2.5h-2a2 2 0 0 0-2 2.2 15 15 0 0 0 12.8 12.8 2 2 0 0 0 2.2-2v-2l-3.5-1.5-1.7 1.7a11 11 0 0 1-4.5-4.5L9.5 7.5 8 4Z"/></svg>
                                    {{ $item->provider->phone }}
                                </a>
                            @else
                                <p class="mt-1 text-abu">Penyedia belum mengisi nomor telepon.</p>
                            @endif
                            @include('impact._form', ['item' => $item])

                        @endif
                    </div>
                </div>
            @endforeach
        </section>
        @if (filled($procurement->note))
            <aside class="note"><x-karya.ikon nama="note" /><div><b>Catatan untuk penyedia</b><p>{{ Karya::teks($procurement->note) }}</p></div></aside>
        @endif
    @if ($bisaBatal)
        <form method="POST" action="{{ route('buyer.procurement.cancel', $procurement) }}"
            data-konfirmasi="Batalkan permintaan #{{ $procurement->id }}? Penyedia yang belum menjawab tidak bisa menerimanya lagi."
            class="flex flex-wrap items-center gap-4 border-t border-garis pt-6">
            @csrf
            <x-button type="submit" variant="kedua">Batalkan permintaan</x-button>
            <p class="text-base text-abu">Hanya bisa selama belum ada penyedia yang menerima.</p>
        </form>
    @endif
    </div>
@endsection
