@extends('layouts.app')

@section('title', 'Dampak material')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dampak-pengrajin.css') }}?v=62">
@endpush

@section('content')
    <div id="dampak-pengrajin">
        <a href="{{ route('buyer.dashboard') }}" class="-ml-2 inline-flex min-h-12 items-center gap-2 rounded-full px-2 font-semibold text-teal hover:underline">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4 6 9l5 5"/></svg>
            Kembali ke dashboard
        </a>
        <div class="intro">
            <div>
                @include('dashboard.judul', ['judul' => 'Dampak material', 'denganBenang' => true])
                <p>Pantau berapa banyak kain yang kamu terima dan pakai kembali.</p>
            </div>
            <x-aksi-kain :href="route('buyer.procurement.index')">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 16 5 5h14l3 11v4H2zM2 15h6l2 2h4l2-2h6"/></svg>
                Permintaan saya <span aria-hidden="true">→</span>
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
                <h2>Pemanfaatan kain{{ count($totals) > 1 ? ' ('.$unit.')' : '' }}</h2>
                <strong>{{ $fmt($percent) }}<small>%</small></strong>
                <div aria-hidden="true" class="meter" style="--usage: {{ $percent }}%"></div>
                <p><b>{{ $fmt($used) }} {{ $unit }}</b> dari <b>{{ $fmt($received) }} {{ $unit }}</b> sudah dipakai kembali.</p>
            </section>
            <section class="stats">
                <div>
                    <h2>Rincian material</h2>
                    <button type="button" aria-haspopup="dialog" aria-controls="{{ $dialogId }}" onclick="document.getElementById(this.getAttribute('aria-controls')).showModal()">
                        <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-11v2"/></svg>
                        Cara hitung
                    </button>
                </div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7zM3 7l9 5 9-5m-9 5v10"/></svg></i>Diterima<b>{{ $fmt($received) }} {{ $unit }}</b></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 4v6h6M21 20v-6h-6M3 10a9 9 0 0 1 17-2M21 14a9 9 0 0 1-17 2"/></svg></i>Dimanfaatkan kembali<b>{{ $fmt($used) }} {{ $unit }}</b></div>
                <div><i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m2 7 10-5 10 5-10 5zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg></i>Belum digunakan<b>{{ $fmt($received - $used) }} {{ $unit }}</b></div>
            </section>
            <dialog class="impact-info" id="{{ $dialogId }}" aria-labelledby="{{ $dialogId }}-title">
                <h2 id="{{ $dialogId }}-title">Cara hitung</h2>
                <p>Persentase pemanfaatan kain dihitung dari jumlah yang dipakai kembali dibagi jumlah yang diterima.</p>
                @if ($received > 0)
                    <b>{{ $fmt($used) }} {{ $unit }} ÷ {{ $fmt($received) }} {{ $unit }} × 100% = {{ $fmt($percent) }}%</b>
                @endif
                <p>Data hanya berasal dari konfirmasi pengrajin. Setiap satuan dihitung terpisah.</p>
                <form method="dialog"><button type="submit">Tutup</button></form>
            </dialog>
        </div>
    @empty
        <x-empty-state>Belum ada konfirmasi. Setelah kain sampai, buka detail permintaan dan catat jumlah yang kamu terima serta pakai kembali.</x-empty-state>
    @endforelse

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
                        <div><b>{{ $offer?->title ?? 'Material' }}</b>{{ $item->provider?->name ?? 'Penyedia' }}</div>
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
                <a href="{{ route('buyer.procurement.show', $item->request_id) }}#item-{{ $item->id }}">Lihat detail permintaan</a>
            </details>
        @endforeach
    @endif
@endsection
