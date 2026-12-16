@extends('layouts.app')

@section('title', 'Kategori material')

@section('content')
    <x-page-header judul="Kategori material" deskripsi="Lihat pemakaian setiap jenis kain di penawaran dan kebutuhan.">
        <x-slot:aksi><x-aksi-kain :href="route('admin.categories.create')"><span aria-hidden="true">＋</span> Tambah kategori</x-aksi-kain></x-slot:aksi>
    </x-page-header>

    @error('category')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    @if ($categories->isEmpty())
        <x-empty-state kain :aksi-href="route('admin.categories.create')" aksi-label="Tambah kategori">
            Belum ada kategori. Tambahkan kategori pertama supaya penyedia bisa menulis penawaran.
        </x-empty-state>
    @else
        <ul class="rak jenis">
            @foreach ($categories as $category)
                @php
                    $dipakai = $category->offers_count + $category->needs_count > 0;
                    $ubah = route('admin.categories.edit', $category);
                @endphp
                <li>
                    <a class="kartu" href="{{ $ubah }}" data-panel-kartu="jenis-{{ $category->id }}">
                        <div class="carik"><span class="nomor-contoh" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><x-contoh-kain :kategori="$category->name" :indeks="$category->id" /></div>
                        <div class="isi-kartu">
                            <h2>{{ $category->name }} <x-ikon nama="panah" /></h2>
                            <div class="bawah-kartu">
                                <span><b>{{ $category->offers_count }}</b> penawaran</span>
                                <span><b>{{ $category->needs_count }}</b> kebutuhan</span>
                            </div>
                        </div>
                    </a>
                    <x-panel-kartu :id="'jenis-'.$category->id" :judul="$category->name" label="Kategori material">
                        <x-slot:visual>
                            <div class="foto-kain">
                                <x-contoh-kain :kategori="$category->name" :indeks="$category->id" />
                                <span class="db-example">Contoh</span>
                            </div>
                        </x-slot:visual>
                        @if ($category->description)
                            <p>{{ $category->description }}</p>
                        @endif
                        <div class="panel-angka">
                            <div>Penawaran<b>{{ $category->offers_count }}</b></div>
                            <div>Kebutuhan<b>{{ $category->needs_count }}</b></div>
                        </div>
                        @if ($dipakai)
                            <p>Masih dipakai. Kategori ini belum bisa dihapus.</p>
                        @else
                            <p>Belum ada penawaran atau kebutuhan yang memakai kategori ini.</p>
                            <button type="submit" form="hapus-{{ $category->id }}" class="min-h-12 cursor-pointer font-semibold text-merah-tombol hover:underline">Hapus kategori</button>
                        @endif
                        <x-slot:aksi>
                            <x-button :href="route('marketplace.index', ['category_id' => $category->id])" variant="kedua">Lihat katalog</x-button>
                            <x-button :href="$ubah">Ubah kategori <x-ikon nama="panah" /></x-button>
                        </x-slot:aksi>
                    </x-panel-kartu>
                    @unless ($dipakai)
                        <form id="hapus-{{ $category->id }}" method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              data-konfirmasi="Hapus kategori {{ $category->name }}? Kategori ini belum dipakai penawaran maupun kebutuhan.">
                            @csrf
                            @method('DELETE')
                            <noscript><button type="submit">Hapus {{ $category->name }}</button></noscript>
                        </form>
                    @endunless
                </li>
            @endforeach
        </ul>
    @endif
@endsection
