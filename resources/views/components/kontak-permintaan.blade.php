@props(['item', 'permintaan'])
@php($kontak = \App\Support\KontakPermintaan::untuk($permintaan, $item, auth()->user()))
@if ($kontak)
    @once
        @push('styles')
            <link rel="stylesheet" href="{{ asset('css/kontak-v74.css') }}">
        @endpush
    @endonce
    <section class="kontak74" aria-label="Hubungi {{ $kontak['peran'] }} untuk {{ $item->offer->title }}">
        <div class="identitas74">
            <b class="inisial74" aria-hidden="true">{{ mb_strtoupper(mb_substr($kontak['nama'], 0, 1)) }}</b>
            <div>
                <h3>Hubungi {{ $kontak['peran'] }}</h3>
                <strong>{{ $kontak['nama'] }}</strong>
                @if ($kontak['tel'])<span>{{ $kontak['nomor'] }}</span>@endif
            </div>
        </div>
        <div class="aksi74">
            @if ($kontak['chat'])
                <a class="wa74" href="{{ $kontak['chat'] }}" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.6 17.3A10 10 0 1 1 7 20.6L2 22Z"/><path transform="translate(5.5 5.5) scale(.55)" fill="currentColor" d="M5 3h3l2 5-2 2q2 4 6 6l2-2 5 2v3q0 2-3 2Q5 19 3 6q0-3 2-3Z"/></svg>
                    Chat WhatsApp
                </a>
            @endif
            @if ($kontak['tel'])
                <a href="tel:{{ $kontak['tel'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h3l2 5-2 2q2 4 6 6l2-2 5 2v3q0 2-3 2Q5 19 3 6q0-3 2-3Z"/></svg>
                    Telepon
                </a>
            @endif
        </div>
        <small>
            @if ($kontak['chat'])
                Sepakati waktu dan tempat serah terima. Kamu bisa mengubah pesan di WhatsApp sebelum mengirimnya.
            @elseif ($kontak['tel'])
                Nomor ini hanya tersedia untuk panggilan telepon.
            @elseif ($kontak['nomor'])
                Format nomor telepon {{ $kontak['peran'] }} belum valid.
            @else
                {{ ucfirst($kontak['peran']) }} belum mengisi nomor telepon.
            @endif
        </small>
    </section>
@endif
