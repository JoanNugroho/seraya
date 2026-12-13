{{-- Field form penawaran; dipakai halaman tambah dan ubah. --}}
<x-form.select name="category_id" label="Kategori (jenis kain)" :options="$categories" :value="$offer->category_id" required />
<x-form.field name="title" label="Nama material" :value="$offer->title" required />

<div class="mb-4">
    <label for="description" class="mb-1 block font-semibold">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="3" class="block w-full rounded-lg border border-garis bg-white px-3 py-2">{{ old('description', $offer->description) }}</textarea>
    @error('description') <p class="mt-1 text-base text-merah-tombol">{{ $message }}</p> @enderror
</div>

<x-form.select name="thickness" label="Ketebalan" :options="$thicknesses" :value="$offer->thickness?->value" required />
<x-form.select name="condition" label="Kondisi" :options="$conditions" :value="$offer->condition?->value" required />
<x-form.field name="length" label="Panjang (cm, opsional)" type="number" step="0.01" :value="$offer->length" />
<x-form.field name="width" label="Lebar (cm, opsional)" type="number" step="0.01" :value="$offer->width" />
<x-form.field name="quantity_available" label="Jumlah stok" type="number" step="0.01" :value="$offer->quantity_available" required />
<x-form.select name="unit" label="Satuan" :options="$units" :value="$offer->unit?->value" required />
<x-form.field name="color" label="Warna (opsional)" :value="$offer->color" />
<x-form.field name="pattern" label="Pola/motif (opsional)" :value="$offer->pattern" />
<x-form.field name="price" label="Harga per satuan (Rp, opsional)" type="number" step="0.01" :value="$offer->price" />
<x-form.field name="location" label="Lokasi" :value="$offer->location ?? auth()->user()->location" required />
<x-form.select name="status" label="Status" :options="$statuses" :value="$offer->status?->value ?? 'active'" required />

<div class="mb-6">
    <label for="photos" class="mb-1 block font-semibold">Foto (JPG, PNG, atau WebP, maks 2 MB, maks {{ \App\Models\MaterialOfferImage::MAX_PER_OFFER }} foto)</label>
    <input id="photos" name="photos[]" type="file" multiple accept=".jpg,.jpeg,.png,.webp" class="block min-h-12">
    @error('photos') <p class="mt-1 text-base text-merah-tombol">{{ $message }}</p> @enderror
    @foreach ($errors->get('photos.*') as $pesan)
        <p class="mt-1 text-base text-merah-tombol">{{ $pesan[0] }}</p>
    @endforeach
</div>
