@extends('layouts.app')

@section('title', 'Ubah kebutuhan')

@section('content')
    <h1 class="mb-6 text-3xl">Ubah kebutuhan</h1>

    <form method="POST" action="{{ route('buyer.needs.update', $need) }}" novalidate class="max-w-xl">
        @csrf
        @method('PUT')
        @include('buyer.needs._form')
        <x-form.select name="status" label="Status" :options="$statuses" :value="$need->status->value" required />
        <x-button type="submit">Simpan perubahan</x-button>
    </form>
@endsection
