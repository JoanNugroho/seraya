{{--
    Field form kebutuhan; dipakai halaman tambah dan ubah.
    Setiap atribut spesifikasi bisa ditandai "Wajib" (penawaran yang tidak memenuhi langsung dikeluarkan)
    atau dibiarkan sebagai preferensi (hanya memengaruhi skor). Atribut yang dikosongkan tidak dipakai.
--}}
@php
    $satuanAwal = old('unit', $need->unit?->value);
    $labelSatuan = $satuanAwal ? ($units[$satuanAwal] ?? 'satuan') : 'satuan';
    $desimal = fn ($v) => $v === null || $v === '' ? null : (float) $v;
@endphp

<x-form.bagian nomor="1" judul="Apa yang kamu butuhkan?">
    <x-form.field name="title" label="Nama kebutuhan" :value="$need->title" required placeholder="mis. Bahan tas jeans" />
    <div class="grid gap-x-5 sm:grid-cols-2">
        <x-form.select name="unit" label="Satuan" :options="$units" :value="$need->unit?->value" required data-satuan-sumber
            hint="Selalu wajib sama: kebutuhan dalam kg hanya dicocokkan dengan penawaran dalam kg." />
        <x-form.field name="required_quantity" label="Jumlah dibutuhkan" type="number" step="0.01" min="0" inputmode="decimal"
            :value="$desimal($need->required_quantity)" required :akhiran="$labelSatuan" data-pola="{satuan}" />
    </div>
</x-form.bagian>

<x-form.bagian nomor="2" judul="Spesifikasi">
    <div class="mb-5 grid gap-2 rounded-2xl bg-biru-tipis p-4 text-base sm:grid-cols-3 sm:gap-4">
        <p><span class="font-semibold text-teal">Wajib aktif:</span> penawaran yang tidak sesuai tidak ikut dihitung.</p>
        <p><span class="font-semibold text-teal">Wajib mati:</span> boleh mendekati. Hanya memengaruhi urutan rekomendasi.</p>
        <p><span class="font-semibold text-teal">Dikosongkan:</span> atribut itu tidak dipakai sama sekali.</p>
    </div>

    @foreach ([
        'category' => 'Jenis (kategori)',
        'thickness' => 'Ketebalan',
        'dimension' => 'Ukuran minimal',
        'condition' => 'Kondisi minimal',
        'color' => 'Warna',
        'pattern' => 'Pola/motif',
    ] as $atribut => $judulAtribut)
        <div data-atribut class="mb-4 rounded-2xl border border-garis p-4 sm:p-5">
            @switch($atribut)
                @case('category')
                    <x-form.select name="category_id" label="Jenis (kategori)" :options="$categories" :value="$criteria->categoryId" placeholder="Bebas" />
                    @break
                @case('thickness')
                    <x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$criteria->thickness?->value" placeholder="Bebas" />
                    @break
                @case('dimension')
                    <div class="grid gap-x-5 sm:grid-cols-2">
                        <x-form.field name="length" label="Panjang minimal" type="number" step="0.01" min="0" inputmode="decimal" akhiran="cm" :value="$criteria->length" />
                        <x-form.field name="width" label="Lebar minimal" type="number" step="0.01" min="0" inputmode="decimal" akhiran="cm" :value="$criteria->width" />
                    </div>
                    @break
                @case('condition')
                    <x-form.select name="condition" label="Kondisi minimal" :options="$conditions" :value="$criteria->minCondition?->value" placeholder="Bebas"
                        hint="Kondisi yang lebih baik ikut terhitung." />
                    @break
                @case('color')
                    <x-form.field name="color" label="Warna" :value="$criteria->color" placeholder="mis. biru" />
                    @break
                @case('pattern')
                    <x-form.field name="pattern" label="Pola/motif" :value="$criteria->pattern" placeholder="mis. polos" />
                    @break
            @endswitch

            <div class="-mt-1 border-t border-garis pt-2">
                <x-form.sakelar :name="$atribut.'_required'" :label="'Wajib'.($atribut === 'dimension' ? ' (panjang dan lebar)' : '')"
                    :checked="$criteria->{$atribut.'Required'}" :konteks="$judulAtribut" />
                <p data-catatan-kosong class="text-base text-abu">Isi nilainya dulu kalau ingin dijadikan wajib.</p>
            </div>
        </div>
    @endforeach
</x-form.bagian>

<x-form.bagian nomor="3" judul="Kalau digabung dari beberapa penyedia" deskripsi="Berlaku saat satu paket berisi kain dari lebih dari satu penyedia.">
    <x-form.checkbox name="uniform_color" label="Semua kain dalam satu paket harus sama warnanya" :checked="$criteria->uniformColor" />
    <x-form.checkbox name="uniform_pattern" label="Semua kain dalam satu paket harus sama polanya" :checked="$criteria->uniformPattern" />
</x-form.bagian>
