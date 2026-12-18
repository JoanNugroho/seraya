@extends('layouts.app')

@section('title', 'Ubah rencana produksi')

@section('content')
    @include('production._form')
    <x-hapus-data jenis="rencana" :data="$plan" />
@endsection
