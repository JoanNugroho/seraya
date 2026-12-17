@props(['id', 'judul', 'label', 'rincian' => [], 'sampel' => false])

<dialog {{ $attributes->class(['db-detail', 'buku-sampel' => $sampel]) }} id="{{ $id }}" aria-labelledby="judul-{{ $id }}">
    <article>
        <div class="panel-atas">
            <button type="button" data-arah="-1" aria-label="Sebelumnya"><x-ikon nama="panah" class="rotate-180" /></button>
            <span data-posisi></span>
            <button type="button" data-arah="1" aria-label="Berikutnya"><x-ikon nama="panah" /></button>
            <button type="button" data-tutup aria-label="Tutup rincian" autofocus>
                <svg width="20" height="20" viewBox="0 0 20 20" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" aria-hidden="true"><path d="m5 5 10 10M5 15 15 5"/></svg>
            </button>
        </div>
        <div class="panel-visual">{{ $visual }}</div>
        <div class="panel-isi">
            <span class="panel-label">{{ $label }}</span>
            <h2 id="judul-{{ $id }}">{{ $judul }}</h2>
            {{ $slot }}
            @if ($rincian)
                <dl>
                    @foreach ($rincian as $nama => $nilai)
                        @if (filled($nilai))
                            <div><dt>{{ $nama }}</dt><dd>{{ $nilai }}</dd></div>
                        @endif
                    @endforeach
                </dl>
            @endif
        </div>
        @isset($aksi)
            <div class="panel-aksi">{{ $aksi }}</div>
        @endisset
    </article>
</dialog>
