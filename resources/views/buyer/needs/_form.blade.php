@php
    $edit = $need->exists;
    $batal = $edit ? route('buyer.needs.show', $need) : route('buyer.needs.index');
    $unit = old('unit', $edit ? $need->unit->value : request()->query('unit'));
    $unit = is_string($unit) && isset($units[$unit]) ? $unit : '';
    $jenis = old('category_id', $edit ? $criteria->categoryId : request()->integer('category_id'));
    $jenis = is_numeric($jenis) && isset($categories[$jenis]) ? (int) $jenis : null;
    $pilihan = session()->hasOldInput() ? old('fabrics', []) : array_column($criteria->fabrics, 'name');
    $pilihan = collect(is_array($pilihan) ? $pilihan : [])->filter(fn ($item) => is_string($item))->values()->all();
    if (! $pilihan && $jenis) {
        $pilihan = [$categories[$jenis]];
    }
    $tahap = ['Bahan', 'Spesifikasi', 'Periksa'];
@endphp
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/jenis-kain-v70.css') }}">
@endpush
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/referensi-v71.css') }}">
@endpush
<script defer src="{{ asset('js/referensi-v71.js') }}"></script>
<div class="pola" data-pola-form>
    <header>
        <div>
            <a href="{{ $batal }}"><x-ikon nama="panah" class="rotate-180" /> Kebutuhan saya</a>
            @include('dashboard.judul', ['judul' => $__env->yieldContent('title'), 'denganBenang' => true])
        </div>
        <nav aria-label="Langkah kebutuhan" data-tahapan hidden>
            @foreach ($tahap as $i => $nama)
                <button type="button" data-tujuan="{{ $i }}" aria-controls="langkah-{{ $i }}"><b>{{ $i + 1 }}</b>{{ $nama }}</button>
            @endforeach
        </nav>
    </header>
    <form class="buku-pola" action="{{ $edit ? route('buyer.needs.update', $need) : route('buyer.needs.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif
        <div class="halaman-pola">
            <section id="langkah-0" data-langkah aria-labelledby="judul-bahan">
                <h2 id="judul-bahan" tabindex="-1">Apa yang kamu butuhkan?</h2>
                <x-form.field name="title" label="Nama kebutuhan" :value="$need->title" maxlength="150" required placeholder="Mis. Bahan tas selempang" />
                <div class="ukur-kain">
                    <x-form.field name="required_quantity" label="Jumlah" type="number" step="0.01" min="0.01" max="99999999" inputmode="decimal"
                        :value="$edit ? (float) $need->required_quantity : null" placeholder="0" required />
                    <fieldset>
                        <legend>Satuan <span>(wajib)</span></legend>
                        <div class="unit-kain">
                            @foreach ($units as $key => $label)
                                <label>
                                    <input type="radio" name="unit" value="{{ $key }}" required @checked($unit === $key)
                                        @error('unit') aria-invalid="true" aria-describedby="unit-error" @enderror>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('unit') <p class="galat-pola" id="unit-error">{{ $message }}</p> @enderror
                    </fieldset>
                </div>
                <fieldset data-atribut class="pilih-jenis">
                    <legend>Jenis kain</legend>
                    <div class="contoh-jenis">
                        <label>
                            <input type="radio" name="category_id" value="" @checked(!$jenis)
                                @error('category_id') aria-invalid="true" aria-describedby="jenis-error" @enderror>
                            <span><x-ikon nama="grid" />Bebas</span>
                        </label>
                        @foreach ($categories as $id => $nama)
                            <label>
                                <input type="radio" name="category_id" value="{{ $id }}" @checked($jenis === $id)>
                                <span><x-contoh-kain :kategori="$nama" :indeks="$id" />{{ $nama }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('category_id') <p id="jenis-error" class="galat-pola">{{ $message }}</p> @enderror
                    <x-form.sakelar name="category_required" label="Hanya jenis ini" :checked="$criteria->categoryRequired" konteks="Jenis kain" />
                </fieldset>
                <section id="jenis70" aria-label="Jenis kain" hidden>
                    <div class="top70">
                        <strong>Jenis kain</strong>
                        <div id="modes" role="group" aria-label="Cara memilih kain">
                            <button type="button">Bebas</button>
                            <button type="button">Satu jenis</button>
                            <button type="button">Campur kain</button>
                        </div>
                    </div>
                    <p id="help"></p>
                    <div id="choices"></div>
                    <div id="custom" hidden>
                        <label for="fabric">Nama kain lainnya</label>
                        <div>
                            <input id="fabric" maxlength="100" placeholder="Mis. Rayon">
                            <button type="button" id="add">+ Tambah</button>
                        </div>
                    </div>
                    <div id="chips"></div>
                    <div id="saved-fabrics" hidden></div>
                    <p id="err" role="alert"></p>
                    <label id="strict">
                        <span><b id="lock"></b><small id="meaning"></small></span>
                    </label>
                </section>
                @if ($errors->has('fabrics') || $errors->has('fabrics.*') || $errors->has('fabric_mode'))
                    <p class="galat-pola" aria-invalid="true">{{ $errors->first('fabrics') ?: $errors->first('fabrics.*') ?: $errors->first('fabric_mode') }}</p>
                @endif
                <div id="pilihan-awal" hidden>
                    @foreach ($pilihan as $namaKain)
                        <input type="hidden" name="fabrics[]" value="{{ $namaKain }}" @disabled($jenis !== null)>
                    @endforeach
                </div>
                <script src="{{ asset('js/jenis-kain-v70.js') }}" defer></script>
            </section>

            <section id="langkah-1" data-langkah aria-labelledby="judul-sifat">
                <h2 id="judul-sifat" tabindex="-1">Spesifikasi kain</h2>
                <p>Aktifkan <b>Wajib</b> untuk syarat yang harus dipenuhi. Isian lain menjadi preferensi.</p>
                <div id="upload71" data-photos="{{ json_encode($photos ?? []) }}">
    @foreach ($errors->get('photos.*') as $messages)
        <x-alert jenis="error">{{ $messages[0] }}</x-alert>
    @endforeach
    @error('photos') <x-alert jenis="error">{{ $message }}</x-alert> @enderror
    <div id="send71" hidden></div>
<div class="uhead"><strong>Foto referensi</strong> <small>Opsional</small><b id="counter"></b></div>
<p>Tunjukkan contoh warna, motif, atau tekstur kain yang kamu cari.</p>
<input type="file" hidden multiple accept="image/jpeg,image/png,image/webp" id="file71">
<div id="drop71"><svg viewBox="0 0 24 24" width="32" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 4H5q-2 0-2 2v12q0 2 2 2h14q2 0 2-2v-7M3 17l5-5 4 4 4-4 5 5M19 1v8M15 5h8"/><circle cx="10" cy="9" r="1"/></svg>
<div><b>Pilih atau tarik foto ke sini</b><p>JPG, PNG, WebP · Maks. 3 foto, 2 MB per foto</p></div>
<button type="button" class="solid71" id="pick71">Pilih foto</button></div>
<div id="error71" role="alert"></div><div id="thumb71"></div>
<div class="note71"><span>Foto hanya sebagai acuan. Pencocokan tetap mengikuti spesifikasi.</span></div>
</div><div class="syarat-kain">
                    @foreach (['thickness' => 'Ketebalan', 'condition' => 'Kondisi minimal', 'color' => 'Warna', 'pattern' => 'Motif', 'dimension' => 'Ukuran minimal'] as $key => $label)
                        <div data-atribut>
                            @switch($key)
                                @case('thickness')
                                    <x-form.select name="thickness" :label="$label" :options="$thicknesses" :value="$criteria->thickness?->value" placeholder="Bebas" />
                                    @break
                                @case('condition')
                                    <x-form.select name="condition" :label="$label" :options="$conditions" :value="$criteria->minCondition?->value" placeholder="Bebas" />
                                    @break
                                @case('dimension')
                                    <div class="ukuran">
                                        <x-form.field name="length" label="Panjang min." type="number" step="any" min="0.01" max="100000" inputmode="decimal" akhiran="cm" :value="$criteria->length" />
                                        <x-form.field name="width" label="Lebar min." type="number" step="any" min="0.01" max="100000" inputmode="decimal" akhiran="cm" :value="$criteria->width" />
                                    </div>
                                    @break
                                @default
                                    <x-form.field :name="$key" :label="$label" :value="$criteria->{$key}" maxlength="50" :placeholder="$key === 'color' ? 'Mis. biru' : 'Mis. garis'" />
                            @endswitch
                            <x-form.sakelar :name="$key.'_required'" :label="$key === 'dimension' ? 'Ukuran wajib' : 'Wajib'"
                                :checked="$criteria->{$key.'Required'}" :konteks="$label" />
                        </div>
                    @endforeach
                </div>
            </section>

            <section id="langkah-2" data-langkah aria-labelledby="judul-paket">
                <h2 id="judul-paket" tabindex="-1">Periksa kebutuhan</h2>
                <dl class="cek-pola" data-cek hidden></dl><div id="review71"></div>
                <fieldset class="paket-pola">
                    <legend>Kalau digabung dari beberapa penyedia</legend>
                    <x-form.checkbox name="uniform_color" label="Samakan warna kain" :checked="$criteria->uniformColor" />
                    <x-form.checkbox name="uniform_pattern" label="Samakan motif kain" :checked="$criteria->uniformPattern" />
                </fieldset>
                @if ($edit)
                    <x-form.select name="status" label="Status kebutuhan" :options="$statuses" :value="$need->status->value" required
                        hint="Kebutuhan yang ditutup tidak bisa dicocokkan." />
                @endif
            </section>
            <div class="aksi-pola">
                <a href="{{ $batal }}" data-batal><svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 3l10 10M13 3L3 13"/></svg>Batal</a>
                <button type="button" data-mundur hidden><x-ikon nama="panah" class="rotate-180" /> Kembali</button>
                <button type="button" data-lanjut hidden>Lanjut <x-ikon nama="panah" /></button>
                <button type="submit">{{ $edit ? 'Simpan perubahan' : 'Simpan kebutuhan' }} <x-ikon nama="check" /></button>
            </div>
        </div>

        <aside class="label-proyek" data-tiket hidden>
            <div id="cover71"></div><div class="alas-perca" hidden>
                <img src="{{ asset('images/dashboard/perca.webp') }}" alt="" data-gambar>
                <span>Contoh kain</span>
            </div>
            <div class="memo-kain">
                <span>Catatan proyek</span>
                <h2 data-nama></h2>
                <dl>
                    <div><dt>Jenis kain</dt><dd data-jenis></dd></div>
                    <div><dt>Jumlah</dt><dd data-jumlah></dd></div>
                    <div><dt>Syarat wajib</dt><dd data-wajib></dd></div>
                </dl>
            </div>
        </aside>
    </form>
    <dialog id="cancel70" aria-labelledby="ct70">
        <h2 id="ct70">Batalkan {{ $edit ? 'perubahan' : 'kebutuhan' }}?</h2>
        <p>Isian yang belum disimpan akan hilang.</p>
        <button type="button">Tetap isi</button>
        <button type="button">Ya, batalkan</button>
    </dialog>
</div>
