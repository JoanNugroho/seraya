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
<div class="meja-form">
    <x-card class="lembar-form">
        <form method="POST" action="{{ $edit ? route('buyer.plans.update', $plan) : route('buyer.plans.store') }}" novalidate
              data-resep data-maks-baris="{{ $maks }}">
            @csrf
            @if ($edit) @method('PUT') @endif

            @if ($errors->has('recipe'))
                <x-alert jenis="error" class="mb-6">{{ $errors->first('recipe') }}</x-alert>
            @endif

            <x-form.bagian nomor="1" judul="Produk dan target">
                <x-form.field name="product_name" label="Nama produk" :value="$plan->product_name" required maxlength="150" placeholder="Mis. Tas selempang" />
                <x-form.field name="target_quantity" label="Target jumlah produk" type="number" step="1" min="1" max="1000000" inputmode="numeric"
                    :value="$plan->target_quantity" required akhiran="buah" />
                <x-form.textarea name="note" label="Catatan" :value="$plan->note" hint="Opsional. Mis. untuk pesanan bazar bulan depan." />
            </x-form.bagian>

            <x-form.bagian nomor="2" judul="Bahan per produk"
                deskripsi="Isi bahan yang dipakai untuk satu produk. Baris yang dibiarkan kosong diabaikan. Maksimal {{ $maks }} baris.">
                @if ($edit)
                    <p class="mb-5 rounded-2xl bg-biru-muda px-4 py-3">Mengubah resep tidak mengubah kebutuhan yang sudah dibuat dari rencana ini. Ubah kebutuhannya langsung di halaman kebutuhan.</p>
                @endif
                <div data-daftar-baris>
                    @foreach ($baris as $i => $row)
                        @include('production._baris', ['i' => $i, 'row' => is_array($row) ? $row : []])
                    @endforeach
                </div>
                <template data-baris-baru>
                    @include('production._baris', ['i' => '__INDEKS__', 'row' => []])
                </template>
                <button type="button" data-tambah-baris hidden class="mb-2 inline-flex min-h-12 items-center rounded-full px-5 font-semibold text-teal ring-[1.5px] ring-garis ring-inset hover:ring-teal-logo">＋ Tambah baris material</button>
            </x-form.bagian>

            <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-garis pt-6">
                <x-button type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan rencana' }}</x-button>
                <a href="{{ $batal }}" class="inline-flex min-h-12 items-center px-3 font-semibold text-teal">Batal</a>
            </div>
        </form>
    </x-card>
</div>
