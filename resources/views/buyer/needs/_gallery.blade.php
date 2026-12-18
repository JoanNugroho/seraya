@php
    $choices = $criteria->fabrics ?: ($need->category ? [['id' => $need->category_id, 'name' => $need->category->name]] : []);
    $choices = collect($choices)->unique(fn ($item) => $item['id'] ?? 'other');
    $cols = max(1, ceil(sqrt($choices->count())));
@endphp
<div>
    <div class="label71">
        {{ $photos ? 'Referensi pengrajin' : 'Contoh bahan' }}
        @if ($photos)<span>{{ count($photos) }} foto</span>@endif
    </div>
    <div id="gallery71">
        <button id="zoom71" type="button" aria-label="Perbesar foto kain">
            @if ($photos)
                <img src="{{ reset($photos) }}" alt="Foto referensi">
                <b class="tag71 real71">Foto referensi</b>
            @else
                <div class="swatches" style="--cols:{{ $cols }};--rows:{{ max(1,ceil($choices->count()/$cols)) }}">
                    @forelse ($choices as $item)
                        <div style="min-height:0;grid-column:span {{ $loop->last ? 1 + ($cols - $choices->count() % $cols) % $cols : 1 }}">
                            <x-contoh-kain :kategori="$item['id'] ? $item['name'] : null" :indeks="$item['id'] ?? 0" :utama="true" />
                        </div>
                    @empty
                        <img class="folded" src="{{ asset('images/dashboard/gulung.webp') }}" alt="">
                    @endforelse
                </div>
                <b class="tag71">Ilustrasi kain</b>
            @endif
            <span>⛶</span>
        </button>
    </div>
    <div id="rail71">
        @forelse ($photos as $url)
            <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><img src="{{ $url }}" alt="Foto referensi {{ $loop->iteration }}"></button>
        @empty
            <p>Gambar hanya menunjukkan jenis kain. Warna dan motif mengikuti spesifikasi.</p>
            <a id="add71" href="{{ route('buyer.needs.edit', $need) }}#upload71">＋ Tambah foto</a>
        @endforelse
    </div>
    <dialog id="modal71" aria-label="Gambar kain">
        <button type="button" aria-label="Tutup" id="close71">×</button>
        <div id="content71"></div>
    </dialog>
</div>
