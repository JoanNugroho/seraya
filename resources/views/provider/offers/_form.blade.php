{{--
    Field form penawaran; dipakai halaman tambah dan ubah, di dalam <form enctype="multipart/form-data">.
    Tombol hapus foto lama memakai atribut form="hapus-foto-{id}"; form-nya dirender oleh edit.blade.php
    setelah form utama, supaya form tidak bersarang.
--}}
@php
    $maksFoto = \App\Models\MaterialOfferImage::MAX_PER_OFFER;
    $fotoLama = $offer->exists ? $offer->images : collect();
    $sisaFoto = max(0, $maksFoto - $fotoLama->count());
    $satuanAwal = old('unit', $offer->unit?->value);
    $labelSatuan = $satuanAwal ? ($units[$satuanAwal] ?? 'satuan') : 'satuan';
    // Angka desimal dari database ("100.00") ditampilkan tanpa nol di belakang ("100")
    $desimal = fn ($v) => $v === null || $v === '' ? null : (float) $v;
@endphp

<x-form.bagian nomor="1" judul="Jenis material">
    <x-form.select name="category_id" label="Kategori (jenis kain)" :options="$categories" :value="$offer->category_id" required />
    <x-form.field name="title" label="Nama material" :value="$offer->title" required placeholder="mis. Sisa jeans tebal biru" hint="Nama singkat yang mudah dikenali pengrajin." />
    <x-form.textarea name="description" label="Deskripsi" :value="$offer->description" hint="Opsional. Asal material, kondisi, atau catatan lain." />
</x-form.bagian>

<x-form.bagian nomor="2" judul="Spesifikasi" deskripsi="Dipakai saat pencocokan dengan kebutuhan pengrajin. Makin lengkap, makin tepat.">
    <div class="grid gap-x-5 sm:grid-cols-2">
        <x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$offer->thickness?->value" required />
        <x-form.select name="condition" label="Kondisi" :options="$conditions" :value="$offer->condition?->value" required />
        <x-form.field name="length" label="Panjang" type="number" step="0.01" min="0" inputmode="decimal" akhiran="cm" :value="$desimal($offer->length)" hint="Opsional." />
        <x-form.field name="width" label="Lebar" type="number" step="0.01" min="0" inputmode="decimal" akhiran="cm" :value="$desimal($offer->width)" hint="Opsional." />
        <x-form.field name="color" label="Warna" :value="$offer->color" placeholder="mis. biru" hint="Opsional. Tulis sederhana, mis. biru, hitam." />
        <x-form.field name="pattern" label="Pola/motif" :value="$offer->pattern" placeholder="mis. polos" hint="Opsional. Mis. polos, garis, batik." />
    </div>
</x-form.bagian>

<x-form.bagian nomor="3" judul="Stok dan harga">
    <x-form.select name="unit" label="Satuan" :options="$units" :value="$offer->unit?->value" required data-satuan-sumber
        hint="Satuan tidak dikonversi: kebutuhan dalam kg hanya cocok dengan penawaran dalam kg." />
    <div class="grid gap-x-5 sm:grid-cols-2">
        <x-form.field name="quantity_available" label="Jumlah stok" type="number" step="0.01" min="0" inputmode="decimal"
            :value="$desimal($offer->quantity_available)" required :akhiran="$labelSatuan" data-pola="{satuan}" />
        <x-form.field name="price" label="Harga per satuan" type="number" step="0.01" min="0" inputmode="decimal"
            :value="$desimal($offer->price)" awalan="Rp" :akhiran="'per '.$labelSatuan" data-pola="per {satuan}" hint="Opsional. Boleh dikosongkan kalau harga dibicarakan langsung." />
    </div>
    <x-form.field name="location" label="Lokasi" :value="$offer->location ?? auth()->user()->location" required hint="Kota/kecamatan tempat material bisa diambil." />
</x-form.bagian>

<x-form.bagian nomor="4" judul="Foto" deskripsi="JPG, PNG, atau WebP. Maksimal 2 MB per foto dan {{ $maksFoto }} foto per penawaran.">
    @if ($fotoLama->isNotEmpty())
        <ul class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3" aria-label="Foto saat ini">
            @foreach ($fotoLama as $image)
                <li class="overflow-hidden rounded-2xl border border-garis bg-krem">
                    <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} {{ $offer->title }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                    <button type="submit" form="hapus-foto-{{ $image->id }}"
                            class="min-h-12 w-full font-semibold text-merah-tombol hover:bg-white">
                        Hapus foto {{ $loop->iteration }}
                    </button>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($sisaFoto === 0)
        <p class="mb-4 rounded-xl bg-biru-tipis px-4 py-3 text-base">Kuota foto penuh. Hapus salah satu foto dulu kalau ingin menggantinya.</p>
    @else
        <p class="mb-2 text-base text-abu">Bisa tambah {{ $sisaFoto }} foto lagi.</p>
        <x-form.field name="photos[]" label="Pilih foto" type="file" multiple accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            data-pratinjau-foto :data-sisa="$sisaFoto" data-maks-kb="{{ \App\Models\MaterialOfferImage::MAX_KB }}" />
        <ul data-pratinjau-wadah class="mb-4 grid grid-cols-3 gap-3 empty:hidden" aria-label="Pratinjau foto yang dipilih"></ul>
        <p data-pratinjau-peringatan hidden role="status" class="mb-4 text-base font-medium text-merah-tombol"></p>
    @endif

    @foreach ($errors->get('photos.*') as $pesan)
        <p class="mb-2 text-base font-medium text-merah-tombol">{{ $pesan[0] }}</p>
    @endforeach
</x-form.bagian>

<x-form.bagian nomor="5" judul="Status">
    <x-form.select name="status" label="Status penawaran" :options="$statuses" :value="$offer->status?->value ?? 'active'" required
        hint="Nonaktif: tidak tampil di katalog dan tidak ikut dicocokkan, tapi datanya tetap tersimpan." />
</x-form.bagian>
