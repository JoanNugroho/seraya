@php
    $edit = $plan->exists;
    $maks = \App\Models\ProductionPlan::MAX_RECIPE_ROWS;
    $baris = old('recipe', $plan->material_recipe ?? []);
    $baris = is_array($baris) ? $baris : [];
    // Minimal 3 baris tampil agar form bisa diisi tanpa JavaScript; baris kosong diabaikan saat disimpan.
    $berikut = $baris === [] ? 0 : max(array_map('intval', array_keys($baris))) + 1;
    for ($k = $berikut; count($baris) < 3; $k++) {
        $baris[$k] = [];
    }
    $batal = $edit ? route('buyer.plans.show', $plan) : route('buyer.plans.index');
@endphp
@use('App\Support\TampilanPengrajin', 'Karya')
<div class="karya60">
    <x-karya.kembali :href="$batal" label="rencana produksi" />
    <div class="row heading"><x-karya.judul :teks="$edit ? 'Ubah rencana produksi' : 'Buat rencana produksi'" /></div>
    <form class="production" method="POST" action="{{ $edit ? route('buyer.plans.update', $plan) : route('buyer.plans.store') }}"
          data-resep data-maks-baris="{{ $maks }}" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif
        <div class="fields">
            <section class="card pad">
                <h2><span class="step">1</span> Produk dan target</h2>
                <div class="productrow">
                    <x-form.field name="product_name" label="Nama produk" :value="Karya::teks($plan->product_name)" required maxlength="150" placeholder="Mis. Tas selempang" />
                    <x-form.field name="target_quantity" label="Target produksi (buah)" type="number" step="1" min="1" max="1000000" inputmode="numeric" required :value="$plan->target_quantity" placeholder="25" />
                </div>
                <x-form.textarea name="note" label="Catatan (opsional)" :value="Karya::teks($plan->note)" maxlength="1000" rows="2" placeholder="Mis. Untuk pesanan bazar bulan depan" />
            </section>
            <section class="card pad materials">
                <h2><span class="step honey">2</span> Bahan per produk</h2>
                @error('recipe') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
                @if ($edit)<p class="mt-4">Mengubah resep tidak mengubah kebutuhan yang sudah dibuat dari rencana ini.</p>@endif
                <div data-daftar-baris>
                    @foreach ($baris as $i => $row)
                        @include('production._baris', ['i'=>$i, 'row'=>is_array($row) ? $row : []])
                    @endforeach
                </div>
                <template data-baris-baru>@include('production._baris', ['i'=>'__INDEKS__','row'=>[]])</template>
                <button type="button" data-tambah-baris hidden class="link"><x-karya.ikon nama="plus" /> Tambah bahan</button>
            </section>
        </div>
        <aside class="card recap">
            <div class="sew"><h2>Ringkasan rencana</h2><img src="{{ asset('images/dashboard/perca.webp') }}" alt=""></div>
            <div class="inside">
                <div data-ringkasan60 aria-live="polite">Kebutuhan bahan dihitung dari target, pemakaian per produk dan cadangan.</div>
                @unless ($edit)
                    <button type="button" hidden class="link copyplan" data-isian60>Gunakan isian Tas jeans <x-karya.ikon nama="arrow" /></button>
                @endunless
                <div class="formacts">
                    <button class="btn" type="submit"><x-karya.ikon nama="ok" /> {{ $edit ? 'Simpan perubahan' : 'Simpan rencana' }}</button>
                    <a class="link" href="{{ $batal }}">Batal</a>
                </div>
            </div>
        </aside>
    </form>
</div>
