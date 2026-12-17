{{-- Konfirmasi penerimaan dan pemanfaatan satu bagian permintaan yang sudah diterima penyedia. Perlu $item (impact dimuat). --}}
@php
    $fmt = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
    $impact = $item->impact;
    $satuanItem = $item->unit->label();
    $ini = (string) old('_item') === (string) $item->id;
    $pesan = $errors->first('impact_'.$item->id);
    $galat = fn (string $k) => $ini ? $errors->first($k) : '';
    $nilai = fn (string $k, $asal) => $ini ? old($k) : $asal;
@endphp
<div class="mt-5 border-t border-garis pt-4">
    <p class="font-semibold text-tinta">Material sudah sampai?</p>
    @if ($impact)
        <p class="mt-1 text-abu" role="status">
            Terkonfirmasi: diterima <span class="font-sans font-semibold text-tinta">{{ $fmt($impact->quantity_received) }} {{ $satuanItem }}</span>,
            dimanfaatkan kembali <span class="font-sans font-semibold text-tinta">{{ $fmt($impact->quantity_reused) }} {{ $satuanItem }}</span>.
            Kamu bisa memperbaruinya di bawah.
        </p>
    @else
        <p class="mt-1 text-abu">Catat jumlah yang benar-benar kamu terima dan yang sudah kamu pakai lagi. Angka ini jadi dasar ringkasan dampak.</p>
    @endif

    @if ($pesan !== '')
        <x-alert jenis="error" class="mt-3">{{ $pesan }}</x-alert>
    @endif

    <form method="POST" action="{{ route('buyer.impact.store', $item) }}" class="mt-3" novalidate>
        @csrf
        <input type="hidden" name="_item" value="{{ $item->id }}">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="diterima-{{ $item->id }}" class="mb-1.5 block font-semibold text-tinta">Jumlah diterima ({{ $satuanItem }})</label>
                <input id="diterima-{{ $item->id }}" name="quantity_received" type="number" step="0.01" min="0.01" max="{{ (float) $item->requested_quantity }}" inputmode="decimal" required
                    value="{{ $nilai('quantity_received', $impact ? (float) $impact->quantity_received : (float) $item->requested_quantity) }}"
                    @if ($galat('quantity_received') !== '') aria-invalid="true" aria-describedby="diterima-{{ $item->id }}-error" @endif
                    class="block min-h-12 w-full rounded-xl border border-garis bg-white px-4 text-tinta focus:border-teal">
                @if ($galat('quantity_received') !== '')
                    <p id="diterima-{{ $item->id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $galat('quantity_received') }}</p>
                @endif
            </div>
            <div>
                <label for="dimanfaatkan-{{ $item->id }}" class="mb-1.5 block font-semibold text-tinta">Sudah dimanfaatkan kembali ({{ $satuanItem }})</label>
                <input id="dimanfaatkan-{{ $item->id }}" name="quantity_reused" type="number" step="0.01" min="0" inputmode="decimal"
                    value="{{ $nilai('quantity_reused', $impact ? (float) $impact->quantity_reused : 0) }}"
                    @if ($galat('quantity_reused') !== '') aria-invalid="true" aria-describedby="dimanfaatkan-{{ $item->id }}-error" @endif
                    class="block min-h-12 w-full rounded-xl border border-garis bg-white px-4 text-tinta focus:border-teal">
                @if ($galat('quantity_reused') !== '')
                    <p id="dimanfaatkan-{{ $item->id }}-error" class="mt-1.5 text-base font-medium text-merah-tombol">{{ $galat('quantity_reused') }}</p>
                @endif
            </div>
        </div>
        <div class="mt-4">
            <label for="catatan-{{ $item->id }}" class="mb-1.5 block font-semibold text-tinta">Catatan <span class="font-normal text-abu">(boleh kosong)</span></label>
            <textarea id="catatan-{{ $item->id }}" name="note" rows="2" maxlength="500"
                class="block w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-tinta focus:border-teal">{{ $nilai('note', \App\Support\TampilanPengrajin::teks($impact?->note)) }}</textarea>
            @if ($galat('note') !== '')
                <p class="mt-1.5 text-base font-medium text-merah-tombol">{{ $galat('note') }}</p>
            @endif
        </div>
        <x-button type="submit" class="mt-4">{{ $impact ? 'Perbarui konfirmasi' : 'Simpan konfirmasi' }}</x-button>
    </form>
</div>
