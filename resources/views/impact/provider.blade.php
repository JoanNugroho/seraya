@extends('layouts.app')

@section('title', 'Dampak material')

{{-- Tata letak sama dengan halaman dampak pengrajin (dampak-pengrajin.css); penyesuaian penyedia ada di dampak-penyedia.css. --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dampak-pengrajin.css') }}?v=62">
    <link rel="stylesheet" href="{{ asset('css/dampak-penyedia.css') }}?v=1">
@endpush

@section('content')
    <div id="dampak-pengrajin" class="dampak-penyedia">
        <a href="{{ route('provider.dashboard') }}" class="-ml-2 inline-flex min-h-12 items-center gap-2 rounded-full px-2 font-semibold text-teal hover:underline">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4 6 9l5 5"/></svg>
            Kembali ke dashboard
        </a>
        <div class="intro">
            <div>
                @include('dashboard.judul', ['judul' => 'Dampak material', 'denganBenang' => true])
                <p>Lihat berapa banyak material dari penawaranmu yang diterima dan dipakai kembali oleh pengrajin.</p>
            </div>
            <x-aksi-kain :href="route('provider.requests.index')">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 16 5 5h14l3 11v4H2zM2 15h6l2 2h4l2-2h6"/></svg>
                Permintaan masuk <span aria-hidden="true">→</span>
            </x-aksi-kain>
        </div>
    </div>

    @php
        $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
        $totals = $ringkasan['per_satuan'];
        $jumlah = array_sum(array_column($totals, 'jumlah_item'));
    @endphp

    @forelse ($totals as $baris)
        @php
            $unit = $baris['satuan']->label();
            $received = $baris['diterima'];
            $used = $baris['dimanfaatkan'];
            $percent = $received > 0 ? 100 * $used / $received : 0;
            $dialogId = 'hitung-'.$unit;
        @endphp
        <div class="panels">
            <section class="usage">
                <img src="{{ asset('images/dashboard/tas.webp') }}" alt="">
                <svg class="thread" viewBox="0 0 250 220" aria-hidden="true"><path stroke="#ffe397" stroke-dasharray="3 4" fill="none" d="M0 156c75 0 25-60 17-30s35 44 51 37M198 70c47 16 32 59 17 41s16-32 42-14"/>
                <g fill="#ffda76"><path id="star-{{ $unit }}" d="M0 -15Q1 0 13 0Q1 1 0 15Q-2 0-13 0Q-1 0 0-15" transform="translate(42 58)"/><use href="#star-{{ $unit }}" transform="translate(176 110) scale(.8)"/><use href="#star-{{ $unit }}" transform="translate(34 6) scale(.55)" fill="white"/><use href="#star-{{ $unit }}" transform="translate(195 105) scale(.5)" fill="white"/></g></svg>
                <h2>Materialmu yang dipakai kembali{{ count($totals) > 1 ? ' ('.$unit.')' : '' }}</h2>
                <strong>{{ $fmt($percent) }}<small>%</small></strong>
                <div aria-hidden="true" class="meter" style="--usage: {{ $percent }}%"></div>
                <p><b>{{ $fmt($used) }} {{ $unit }}</b> dari <b>{{ $fmt($received) }} {{ $unit }}</b> yang diterima pengrajin sudah dipakai kembali.</p>
            </section>
            <section class="stats">
                <div>
                    <h2>Rincian material</h2>
                    <button type="button" aria-haspopup="dialog" aria-controls="{{ $dialogId }}" onclick="document.getElementById(this.getAttribute('aria-controls')).showModal()">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-11v2"/></svg>
                        Cara hitung
                    </button>
                </div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7zM3 7l9 5 9-5m-9 5v10"/></svg></i>Diterima pengrajin<b>{{ $fmt($received) }} {{ $unit }}</b></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4v6h6M21 20v-6h-6M3 10a9 9 0 0 1 17-2M21 14a9 9 0 0 1-17 2"/></svg></i>Dimanfaatkan kembali<b>{{ $fmt($used) }} {{ $unit }}</b></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m2 7 10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg></i>Belum digunakan<b>{{ $fmt($received - $used) }} {{ $unit }}</b></div>
            </section>
            @include('impact._cara-hitung-penyedia', ['dialogId' => $dialogId, 'rumus' => $received > 0 ? $fmt($used).' '.$unit.' ÷ '.$fmt($received).' '.$unit.' × 100% = '.$fmt($percent).'%' : null])
        </div>
    @empty
        <div class="panels">
            <section class="usage usage-kosong">
                <img src="{{ asset('images/dashboard/tas.webp') }}" alt="">
                <h2>Materialmu yang dipakai kembali</h2>
                <strong class="menunggu">Belum ada konfirmasi</strong>
                <div aria-hidden="true" class="meter"></div>
                <p>Persentase muncul setelah pengrajin mengonfirmasi kain yang mereka terima dari penawaranmu.</p>
            </section>
            <section class="stats langkah">
                <div>
                    <h2>Cara angka ini terisi</h2>
                    <button type="button" aria-haspopup="dialog" aria-controls="hitung-kosong" onclick="document.getElementById(this.getAttribute('aria-controls')).showModal()">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-11v2"/></svg>
                        Cara hitung
                    </button>
                </div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M2 16 5 5h14l3 11v4H2zM2 15h6l2 2h4l2-2h6"/></svg></i><span>Kamu menerima permintaan pengrajin dan mengirim kainnya.</span></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7zM3 7l9 5 9-5m-9 5v10"/></svg></i><span>Pengrajin mencatat berapa yang diterima dan dipakai kembali.</span></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4v6h6M21 20v-6h-6M3 10a9 9 0 0 1 17-2M21 14a9 9 0 0 1-17 2"/></svg></i><span>Angkanya tampil di sini, terpisah per satuan.</span></div>
            </section>
            @include('impact._cara-hitung-penyedia', ['dialogId' => 'hitung-kosong', 'rumus' => null])
        </div>
    @endforelse

    <p class="catatan-dampak">Angka hanya berasal dari konfirmasi pengrajin. Jumlah penawaran atau permintaan tidak ikut dihitung, dan tidak ada konversi ke CO₂ atau rupiah.</p>

    @if ($jumlah)
        <div class="recent">
            <h2>Konfirmasi terbaru</h2><span></span>
            {{ count($ringkasan['terbaru']) < $jumlah ? count($ringkasan['terbaru']).' dari ' : '' }}{{ $jumlah }} konfirmasi
        </div>
        @foreach ($ringkasan['terbaru'] as $r)
            @php
                $item = $r->item;
                $offer = $item->offer;
                $unit = $r->unit->label();
                $foto = $offer?->images->first()?->url();
                $fallback = str_contains(strtolower($offer?->title ?? ''), 'denim') ? 'kain-2' : 'perca';
            @endphp
            <details class="record">
                <summary>
                    <div class="name">
                        <img src="{{ $foto ?? asset('images/dashboard/'.$fallback.'.webp') }}" alt="" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('images/dashboard/perca.webp') }}'">
                        <div><b>{{ $offer?->title ?? 'Material' }}</b>{{ $item->request?->buyer?->name ?? 'Pengrajin' }}</div>
                    </div>
                    <div>Diterima<b>{{ $fmt($r->quantity_received) }} {{ $unit }}</b></div>
                    <div>Dipakai kembali<b>{{ $fmt($r->quantity_reused) }} {{ $unit }}</b></div>
                    <div class="date">Dikonfirmasi
                        <b>
                            <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M7 2v6m10-6v6"/></svg>
                            {{ $r->confirmed_at->locale('id')->isoFormat('D MMM YYYY') }}
                        </b>
                    </div>
                    <i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></i>
                </summary>
                <p>Belum digunakan <b>{{ $fmt($r->quantity_received - $r->quantity_reused) }} {{ $unit }}</b></p>
                @if ($r->note)
                    <p>{{ $r->note }}</p>
                @endif
                <a href="{{ route('provider.requests.index') }}">Lihat permintaan masuk</a>
            </details>
        @endforeach
    @endif
@endsection
