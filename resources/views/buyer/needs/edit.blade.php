@extends('layouts.app')

@section('title', 'Ubah kebutuhan')

@section('content')
    <x-page-header judul="Ubah kebutuhan" :deskripsi="$need->title"
        :kembali="route('buyer.needs.show', $need)" kembali-label="Kembali ke kebutuhan" />

    <x-card class="max-w-[760px]">
        <form method="POST" action="{{ route('buyer.needs.update', $need) }}" novalidate>
            @csrf
            @method('PUT')
            @include('buyer.needs._form')
            <x-form.bagian nomor="4" judul="Status">
                <x-form.select name="status" label="Status kebutuhan" :options="$statuses" :value="$need->status->value" required
                    hint="Ditutup: kebutuhan tidak dipakai lagi dan matching tidak bisa dijalankan." />
            </x-form.bagian>
            <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-garis pt-6">
                <x-button type="submit">Simpan perubahan</x-button>
                <a href="{{ route('buyer.needs.show', $need) }}" class="inline-flex min-h-12 items-center px-3 font-semibold text-teal">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
