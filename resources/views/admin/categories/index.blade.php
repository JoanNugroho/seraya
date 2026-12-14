@extends('layouts.app')

@section('title', 'Kategori material')

@section('content')
    <x-page-header judul="Kategori material" deskripsi="Kategori dipakai penyedia saat menulis penawaran dan pengrajin saat menulis kebutuhan. Kategori yang masih dipakai tidak bisa dihapus.">
        <x-slot:aksi><x-button :href="route('admin.categories.create')">Tambah kategori</x-button></x-slot:aksi>
    </x-page-header>

    @error('category')
        <x-alert jenis="error" class="mb-6">{{ $message }}</x-alert>
    @enderror

    @if ($categories->isEmpty())
        <x-empty-state :aksi-href="route('admin.categories.create')" aksi-label="Tambah kategori">
            Belum ada kategori. Tambahkan kategori pertama supaya penyedia bisa menulis penawaran.
        </x-empty-state>
    @else
        <x-card class="p-0! sm:p-0!">
            <table class="tabel-responsif">
                <caption class="sr-only">Daftar kategori material</caption>
                <thead>
                    <tr>
                        <th scope="col">Kategori</th>
                        <th scope="col">Penawaran</th>
                        <th scope="col">Kebutuhan</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        @php $dipakai = $category->offers_count + $category->needs_count > 0; @endphp
                        <tr>
                            <th scope="row" data-label="Kategori">
                                <span>
                                    <span class="block font-semibold text-tinta">{{ $category->name }}</span>
                                    @if ($category->description)
                                        <span class="mt-0.5 block max-w-[52ch] text-[15px] font-normal text-abu">{{ $category->description }}</span>
                                    @endif
                                </span>
                            </th>
                            <td data-label="Penawaran" class="font-sans tabular-nums">{{ $category->offers_count }}</td>
                            <td data-label="Kebutuhan" class="font-sans tabular-nums">{{ $category->needs_count }}</td>
                            <td>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 sm:-my-3 sm:justify-end">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex min-h-12 items-center font-semibold text-teal">
                                        Ubah<span class="sr-only"> {{ $category->name }}</span>
                                    </a>
                                    @if ($dipakai)
                                        <span class="text-[15px] text-abu">Masih dipakai</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                            data-konfirmasi="Hapus kategori {{ $category->name }}? Kategori ini belum dipakai penawaran maupun kebutuhan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-12 items-center font-semibold text-merah-tombol hover:underline">
                                                Hapus<span class="sr-only"> {{ $category->name }}</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-card>
    @endif
@endsection
