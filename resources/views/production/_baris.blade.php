<fieldset class="recipe" data-baris-resep>
    <legend class="sr-only">Bahan per produk</legend>
    <div class="row">
        <b>Bahan <span data-nomor-baris>{{ is_numeric($i) ? $i+1 : '' }}</span></b>
        <button class="link danger" type="button" data-hapus-baris hidden><x-karya.ikon nama="x" /> Hapus</button>
    </div>
    <div class="duo">
        <x-form.field :name="'recipe['.$i.'][material]'" label="Nama material" :value="$row['material'] ?? null" maxlength="100" placeholder="Mis. Kain utama" />
        <x-form.select :name="'recipe['.$i.'][category_id]'" label="Jenis kain" :options="$categories" :value="$row['category_id'] ?? null" placeholder="Bebas" />
    </div>
    <div class="triple">
        <x-form.field :name="'recipe['.$i.'][usage_per_unit]'" label="Pemakaian per produk" type="number" step="any" min="0" inputmode="decimal"
            :value="isset($row['usage_per_unit']) ? (float) $row['usage_per_unit'] : null" placeholder="Mis. 0,4" />
        <x-form.select :name="'recipe['.$i.'][unit]'" label="Satuan" :options="$units" :value="$row['unit'] ?? null" placeholder="Pilih satuan" />
        <x-form.field :name="'recipe['.$i.'][waste_percent]'" label="Cadangan (%)" title="Cadangan sisa potong (%)" type="number" step="any" min="0" max="100" inputmode="decimal"
            :value="isset($row['waste_percent']) ? (float) $row['waste_percent'] : null" placeholder="0" />
    </div>
</fieldset>
