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

@if ($paket->isEmpty())
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/hasil-kosong.css') }}">
    @endpush
@endif

@section('content')
    @use('App\Support\TampilanPengrajin', 'Karya')
    @use('App\Support\TampilanPenyedia', 'Toko')
    <div @class(['karya60', 'hasil-kosong' => $paket->isEmpty()])>
        <x-karya.kembali :href="route('buyer.needs.show', $need)" label="kebutuhan" />
        <div class="row heading"><x-karya.judul teks="Hasil Collective Fabric Matching" :benang="false" /></div>
        <section class="card run">
            <div class="lineitem">
                <img src="{{ Karya::foto($need) }}" alt="">
                <div>
                    <h2>{{ Karya::teks($need->title) }}</h2>
                    <p>{{ $angka($dibutuhkan) }} {{ $satuan }} · {{ $need->fabricLabel() ?? 'Jenis bebas' }}</p>
                    <small>{{ $run->created_at->locale('id')->isoFormat('D MMM YYYY, HH.mm') }}</small>
                </div>
            </div>
            <div class="stats">
                <div class="tile sky"><strong>{{ $diperiksa }}</strong>Penawaran diperiksa</div>
                <div class="tile honey"><strong>{{ $kandidat }}</strong>Lolos syarat wajib</div>
                <div class="tile mint"><strong>{{ $paket->count() }}</strong>Paket tersedia</div>
            </div>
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
        <section class="card tanpa-paket" aria-labelledby="judul-kosong">
            <x-karya.ilustrasi gambar="perca" />
            <div>
                <h2 id="judul-kosong">Belum ada kombinasi yang layak</h2>
                <p>
                    @if ($diperiksa === 0)
                        @if ($rematchRequest)
                            Tidak ada penawaran baru dalam satuan {{ $satuan }} untuk memenuhi sisa kebutuhanmu.
                        @else
                            Saat ini belum ada penawaran aktif dalam satuan {{ $satuan }}.
                        @endif
                        Cek katalog untuk melihat stok yang tersedia.
                    @elseif (count($parameter['kebutuhan']['wajib']['fabrics'] ?? []) > 1)
                        Belum ada paket yang memenuhi semua jenis kain wajib dan syarat lainnya.
                        Periksa stok atau nonaktifkan “Hanya jenis yang dipilih” untuk melihat alternatif.
                    @elseif ($jumlahDitolak > 0)
                        Lihat alasannya di bagian “Penawaran yang tidak ikut” atau longgarkan syarat wajib.
                    @else
                        Penawaran yang lolos belum bisa digabungkan menjadi paket untuk kebutuhanmu.
                    @endif
                </p>
                <div class="pilihan-matching">
                    <x-aksi-kain :href="route('buyer.needs.edit', $need)"><x-karya.ikon nama="edit" /> Ubah syarat kebutuhan</x-aksi-kain>
                    <a class="btn outline" href="{{ route('marketplace.index') }}">Lihat katalog <x-karya.ikon nama="arrow" /></a>
                </div>
            </div>
        </section>
    @else

        <div class="row sectiontitle">
            <h2>{{ $paket->count() > 1 ? 'Bandingkan paket' : 'Paket tersedia' }}</h2>
            <details class="score-help"><summary>Cara membaca skor</summary>
                <p>Rekomendasi berbasis aturan. Skor akhir adalah rata-rata berbobot dari komponen kecocokan. Lihat bobot dan rincian skor di paket yang kamu pilih. Persentase menunjukkan bagian kebutuhan yang bisa dipenuhi.</p>
            </details>
        </div>
        <div class="packages">
            @foreach ($paket as $bundle)
                @php $persen = (int) round($bundle->fulfillment_ratio * 100); @endphp
                <a class="card pack" data-pilih-paket href="#paket-{{ $bundle->rank }}" aria-label="Paket {{ $bundle->rank }}, lihat rincian">
                    <div class="collage">
                        @foreach ($bundle->items as $item)
                            <x-karya.bahan :offer="$item->offer" />
                        @endforeach
                        @if ($loop->first)<span class="pill honey"><x-karya.ikon nama="star" />Rekomendasi teratas</span>@endif
                    </div>
                    <div class="inside">
                        <div class="row"><h3>Paket {{ $bundle->rank }}</h3><span class="score">Skor <b>{{ $angka($bundle->final_score) }}</b> / 100</span></div>
                        <div class="row fulfillment"><span><b>{{ $angka($bundle->total_quantity) }} dari {{ $angka($dibutuhkan) }} {{ $satuan }}</b> terpenuhi</span><b>{{ $persen }}%</b></div>
                        <div class="bar"><i style="width:{{ min(100, max(0, $persen)) }}%"></i></div>
                        <div class="row cost"><strong>{{ $bundle->estimated_total_cost !== null ? $rupiah($bundle->estimated_total_cost) : 'Harga belum lengkap' }}</strong><span>{{ $bundle->provider_count }} penyedia</span></div>
                        <span class="btn outline lihat">Lihat rincian <x-karya.ikon nama="right" /></span>
                        <span class="btn dipilih"><x-karya.ikon nama="ok" /> Paket dipilih</span>
                    </div>
                </a>
            @endforeach
        </div>

        @foreach ($paket as $bundle)
            <article id="paket-{{ $bundle->rank }}" class="card pad breakdown" tabindex="-1" data-isi-paket>
                <div>
                    <div class="row"><h2>Isi Paket {{ $bundle->rank }}</h2><span>{{ $bundle->provider_count }} penyedia</span></div>
                    @foreach ($bundle->items as $item)
                        @php
                            $offer = $item->offer;
                            $bahan = Toko::material($offer, $offer->provider);
                        @endphp
                        <div class="row piece">
                            <div class="lineitem">
                                <x-karya.bahan :offer="$offer" />
                                <div><a href="{{ route('marketplace.show', $offer) }}"><b>{{ $bahan->judul }}</b></a>
                                    <small>{{ Toko::nama($offer->provider) }}</small>
                                </div>
                            </div>
                            <div><b>{{ $angka($item->allocated_quantity) }} {{ $satuan }}</b>
                                <small>{{ $offer->price !== null ? $rupiah($offer->price * $item->allocated_quantity) : 'Harga belum tersedia' }}</small>
                            </div>
                        </div>
                    @endforeach
                    <details>
                        <summary>Rincian per penyedia</summary>
                        <x-matching.bar-pemenuhan :items="$bundle->items" :dibutuhkan="$dibutuhkan" :satuan="$satuan" />
                        @foreach ($bundle->items as $item)
                            <div class="piece">
                                <b>{{ Toko::nama($item->offer->provider) }}</b> · {{ $item->offer->location }}
                                <small>Stok {{ $angka($item->offer->quantity_available) }} {{ $satuan }} · Skor item {{ $angka($item->item_score) }} · {{ $item->offer->price !== null ? $rupiah($item->offer->price).'/'.$satuan : 'Harga belum dicantumkan' }}</small>
                                @if (!empty($item->score_breakdown['catatan']))<small>{{ implode(', ', $item->score_breakdown['catatan']) }}</small>@endif
                            </div>
                        @endforeach
                    </details>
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

                </div>
                <aside class="soft">
                    <h3>Kenapa paket ini?</h3>
                    <p>{{ $bundle->explanation['ringkasan'] }}</p>
                    @foreach ($bundle->explanation['peringatan'] as $peringatan)
                        <p class="tile honey">{{ $peringatan }}</p>
                    @endforeach
                    <details><summary>Alasan kecocokan</summary>
                        @foreach ($bundle->explanation['alasan'] as $alasan)<p>✓ {{ $alasan }}</p>@endforeach
                    </details>
                    @if ($rematchRequest)
                        <form data-perlu-wa method="POST" action="{{ route('buyer.procurement.append', [$rematchRequest, $bundle]) }}"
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
                        <form data-perlu-wa method="POST" action="{{ route('buyer.procurement.store', $bundle) }}"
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
                            <button type="submit" class="btn" aria-label="Ajukan permintaan untuk paket ini">Ajukan permintaan <x-karya.ikon nama="arrow" /></button>
                        </form>
                    @else
                        <p class="text-base text-tinta">Kebutuhan ini berstatus {{ $need->status->label() }}, jadi paket tidak bisa diajukan.</p>
                    @endif
                </aside>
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
    </div>
@endsection
