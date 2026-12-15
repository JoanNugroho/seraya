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
    $rincian = collect([
        $jumlahTunggu > 0 ? $jumlahTunggu.' masih menunggu' : null,
        $jumlahTolak > 0 ? $jumlahTolak.' menolak' : null,
    ])->filter()->join(', ');
    $telepon = fn (?string $nomor) => preg_replace('/[^0-9+]/', '', (string) $nomor);
@endphp

@php
    // Nomor memakai font-sans: angka Young Serif mudah terbaca sebagai huruf (1 seperti I).
    $judulHalaman = new \Illuminate\Support\HtmlString(e('Permintaan').' <span class="font-sans font-bold">#'.e($procurement->id).'</span>');
@endphp

@section('content')
    <x-page-header :judul="$judulHalaman" :kembali="route('buyer.procurement.index')" kembali-label="Kembali ke daftar permintaan" class="mb-6">
        <x-slot:aksi><x-badge :status="$procurement->status" /></x-slot:aksi>
    </x-page-header>

    <p class="-mt-3 mb-8 max-w-[70ch] text-abu">
        Untuk kebutuhan <a href="{{ route('buyer.needs.show', $procurement->need) }}" class="font-semibold text-teal">{{ $procurement->need->title }}</a>,
        <span class="font-sans font-semibold text-tinta">{{ $angka($procurement->need->required_quantity) }} {{ $satuan }}</span>.
        Dikirim <span class="font-sans">{{ $procurement->created_at->format('d/m/Y') }}</span>.
    </p>

    @error('procurement')
        <x-alert jenis="error" class="mb-8">{{ $message }}</x-alert>
    @enderror

    {{-- Progres: siapa yang sudah menerima, apa yang masih menunggu, dan berapa yang belum diminta --}}
    <section aria-labelledby="judul-progres" class="mb-8 rounded-3xl border border-garis bg-white p-5 sm:p-8">
        @if ($dibatalkan)
            <h2 id="judul-progres" class="text-2xl">Permintaan ini dibatalkan</h2>
            <p class="mt-2 max-w-[62ch] text-tinta">Penyedia yang belum menjawab tidak bisa menerima bagiannya lagi. Kalau masih butuh material, jalankan matching lagi dari halaman kebutuhan.</p>
        @else
            <h2 id="judul-progres" class="text-2xl">
                <span class="font-sans font-bold">{{ $jumlahTerima }}</span> dari <span class="font-sans font-bold">{{ $items->count() }}</span> penyedia sudah menerima
            </h2>
            @if ($rincian !== '')
                <p class="mt-1 text-abu">{{ ucfirst($rincian) }}.</p>
            @endif

            <x-pengadaan.bar-progres class="mt-6" :items="$items" :dibutuhkan="$procurement->need->required_quantity" :sisa="$remaining" :satuan="$satuan" />

            @if ($remaining > 0)
                <div class="mt-6 flex flex-wrap items-center justify-between gap-x-8 gap-y-4 rounded-2xl bg-biru px-5 py-5 sm:px-6">
                    <div class="min-w-0 max-w-[52ch]">
                        <p class="text-lg font-semibold text-teal">
                            Sisa kebutuhan yang belum diminta: <span class="font-sans font-bold whitespace-nowrap">{{ $angka($remaining) }} {{ $satuan }}</span>
                        </p>
                        <p class="mt-1 text-base text-tinta">
                            @if ($bisaCariPengganti)
                                Bagian yang ditolak bisa dicarikan dari penyedia lain. Penawaran yang sudah ada di permintaan ini tidak diikutkan.
                            @else
                                Pencarian pengganti hanya bisa dijalankan selama kebutuhan masih terbuka.
                            @endif
                        </p>
                    </div>
                    @if ($bisaCariPengganti)
                        <form method="POST" action="{{ route('buyer.procurement.rematch', $procurement) }}">
                            @csrf
                            <x-button type="submit" class="py-3 leading-snug!">Cari pengganti untuk sisa {{ $angka($remaining) }} {{ $satuan }}</x-button>
                        </form>
                    @endif
                </div>
            @else
                <p class="mt-5 text-base text-tinta">Semua jumlah kebutuhan sudah diminta ke penyedia. Sisa kebutuhan yang belum diminta: <span class="font-sans font-semibold">0 {{ $satuan }}</span>.</p>
            @endif
        @endif
    </section>

    <section aria-labelledby="judul-penyedia" class="mb-8">
        <h2 id="judul-penyedia" class="mb-1 text-2xl">Jawaban penyedia</h2>
        <p class="mb-4 max-w-[70ch] text-base text-abu">Harga, pengiriman, dan serah terima disepakati langsung dengan penyedia. Nomor telepon muncul setelah penyedia menerima.</p>

        <ul class="divide-y divide-garis overflow-hidden rounded-3xl border border-garis bg-white">
            @foreach ($items as $item)
                @php $status = $item->provider_status; @endphp
                <li class="grid gap-x-8 gap-y-3 px-5 py-5 sm:px-7 md:grid-cols-[minmax(0,1.2fr)_minmax(0,1.5fr)]">
                    <div class="min-w-0">
                        <x-katalog.foto :offer="$item->offer" />
                        <p class="font-semibold text-tinta">{{ $item->provider->name }}</p>
                        <p class="text-base text-abu">{{ $item->offer->title }}</p>
                        <p class="mt-2 flex flex-wrap items-center gap-3">
                            <span class="font-sans text-lg font-bold text-tinta">{{ $angka($item->requested_quantity) }} {{ $satuan }}</span>
                            @if ($dibatalkan && $status === ProviderItemStatus::Pending)
                                <x-badge nada="abu">Tidak dijawab</x-badge>
                            @else
                                <x-badge :status="$status" />
                            @endif
                        </p>
                    </div>

                    <div class="min-w-0 text-base text-tinta md:pt-0.5">
                        @if ($status === ProviderItemStatus::Accepted)
                            @if ($item->agreed_price !== null)
                                <p>Harga disepakati <span class="font-sans font-semibold">{{ $rupiah($item->agreed_price) }}/{{ $satuan }}</span></p>
                            @endif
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
                        @elseif ($status === ProviderItemStatus::Rejected)
                            @if ($item->provider_note)
                                <p class="text-abu">Alasan penyedia:</p>
                                <p class="mt-1 border-l-2 border-garis pl-3">{{ $item->provider_note }}</p>
                            @else
                                <p class="text-abu">Penyedia tidak menulis alasan.</p>
                            @endif
                        @elseif ($dibatalkan)
                            <p class="text-abu">Dibatalkan sebelum penyedia menjawab.</p>
                        @else
                            <p class="text-abu">Menunggu jawaban penyedia.</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    @if ($procurement->note)
        <section aria-labelledby="judul-catatan" class="mb-8 max-w-3xl">
            <h2 id="judul-catatan" class="mb-2 text-xl">Catatanmu untuk penyedia</h2>
            <p class="rounded-2xl bg-white px-5 py-4 text-tinta ring-1 ring-garis ring-inset">{{ $procurement->note }}</p>
        </section>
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
@endsection
