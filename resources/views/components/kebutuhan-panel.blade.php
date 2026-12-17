@props(['need'])
@use('App\Support\TampilanPengrajin', 'Karya')
@php
    $syarat = $need->criteria();
    $rincian = [
        ['tag','Kategori',$need->category?->name ?? 'Bebas'],
        ['bag','Rencana', Karya::teks($need->productionPlan?->product_name)],
        ['layers','Ketebalan',$syarat->thickness?->label()],
        ['layers','Kondisi minimal',$syarat->minCondition?->label()],
        ['layers','Warna',$syarat->color],
        ['layers','Motif',$syarat->pattern],
        ['date','Dibuat',$need->created_at?->locale('id')->isoFormat('D MMM YYYY')],
    ];
@endphp
<dialog id="butuh-{{ $need->id }}" class="popup60" aria-labelledby="judul-butuh-{{ $need->id }}">
    <article class="karya60">
        <div class="split">
            <div class="photo panel-visual"><x-karya.foto :need="$need" /></div>
            <div class="popbody panel-isi">
                <div class="row">
                    <div class="inline">
                        <button type="button" class="circle" data-arah="-1" aria-label="Sebelumnya"><x-karya.ikon nama="left" /></button>
                        <b data-posisi></b>
                        <button type="button" class="circle" data-arah="1" aria-label="Berikutnya"><x-karya.ikon nama="right" /></button>
                    </div>
                    <button type="button" class="circle" data-tutup aria-label="Tutup rincian" autofocus><x-karya.ikon nama="x" /></button>
                </div>
                <div class="popname"><span class="eyebrow">Kebutuhan material</span><h2 id="judul-butuh-{{ $need->id }}">{{ Karya::teks($need->title) }}</h2></div>
                <div class="duo">
                    <div class="tile mint">Dibutuhkan<strong>{{ Karya::angka($need->required_quantity) }} {{ $need->unit->label() }}</strong></div>
                    <div class="tile honey">Status<strong>{{ $need->status->label() }}</strong></div>
                </div>
                @foreach ($rincian as [$ikon, $label, $isi])
                    @if (filled($isi))
                        <div class="pair row"><span><x-karya.ikon :nama="$ikon" /> {{ $label }}</span><b>{{ $isi }}</b></div>
                    @endif
                @endforeach
                <div class="actions">
                    <a class="btn outline" href="{{ route('buyer.needs.show', $need) }}">Lihat detail</a>
                    @if ($need->status === App\Enums\NeedStatus::Open)
                        <form method="POST" action="{{ route('buyer.matching.store', $need) }}">@csrf
                            <button class="btn">Cari paket kain <x-karya.ikon nama="arrow" /></button>
                        </form>
                    @else
                        <a class="btn" href="{{ route('buyer.needs.edit', $need) }}">Ubah kebutuhan</a>
                    @endif
                </div>
            </div>
        </div>
    </article>
</dialog>
