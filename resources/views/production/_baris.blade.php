{{-- Satu baris resep. $i = indeks baris, $row = isian awal (array), dipakai juga untuk <template> baris baru. --}}
@php($nomor = is_numeric($i) ? $i + 1 : null)
<fieldset class="mb-5 rounded-2xl border border-garis p-4 sm:p-5" data-baris-resep>
    <legend class="px-2 font-semibold text-tinta">Material <span data-nomor-baris>{{ $nomor }}</span></legend>
    <div class="grid gap-x-5 sm:grid-cols-2">
        <x-form.field :name="'recipe['.$i.'][material]'" label="Nama material" :value="$row['material'] ?? null" maxlength="100" placeholder="Mis. Kain utama" />
        <x-form.select :name="'recipe['.$i.'][category_id]'" label="Jenis kain" :options="$categories" :value="$row['category_id'] ?? null" placeholder="Bebas" />
        <x-form.field :name="'recipe['.$i.'][usage_per_unit]'" label="Pemakaian per produk" type="number" step="any" min="0" inputmode="decimal"
            :value="isset($row['usage_per_unit']) ? (float) $row['usage_per_unit'] : null" placeholder="Mis. 0,4" />
        <x-form.select :name="'recipe['.$i.'][unit]'" label="Satuan" :options="$units" :value="$row['unit'] ?? null" placeholder="Pilih satuan" />
        <x-form.field :name="'recipe['.$i.'][waste_percent]'" label="Cadangan sisa potong (%)" type="number" step="any" min="0" max="100" inputmode="decimal"
            :value="isset($row['waste_percent']) ? (float) $row['waste_percent'] : null" placeholder="0" hint="Kosongkan bila tidak ada." />
    </div>
    <button type="button" data-hapus-baris hidden class="min-h-12 rounded-full px-1 font-semibold text-merah-tombol underline-offset-4 hover:underline">Hapus baris</button>
</fieldset>
