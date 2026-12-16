@extends('layouts.app')

@section('title', 'Ubah rencana produksi')

@section('content')
    <x-page-header judul="Ubah rencana produksi" :kembali="route('buyer.plans.show', $plan)" kembali-label="Kembali ke rencana" />
    @include('production._form')
@endsection
