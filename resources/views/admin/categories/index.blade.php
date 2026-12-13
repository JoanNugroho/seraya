@extends('layouts.app')

@section('title', 'Kategori material')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl">Kategori material</h1>
        <x-button :href="route('admin.categories.create')">Tambah kategori</x-button>
    </div>

    @error('category')
        <p role="alert" class="mb-4 text-merah-tombol">{{ $message }}</p>
    @enderror

    <table class="w-full border-collapse text-left text-base">
        <thead>
            <tr class="border-b border-garis"><th class="py-2">Nama</th><th>Penawaran</th><th>Kebutuhan</th><th><span class="sr-only">Aksi</span></th></tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr class="border-b border-garis">
                    <td class="py-2">{{ $category->name }}</td>
                    <td>{{ $category->offers_count }}</td>
                    <td>{{ $category->needs_count }}</td>
                    <td class="flex flex-wrap gap-3 py-2">
                        <a href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                        @if ($category->offers_count + $category->needs_count === 0)
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
