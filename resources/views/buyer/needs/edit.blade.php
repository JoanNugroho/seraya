@extends('layouts.app')

@section('title', 'Ubah kebutuhan')

@section('content')
    @include('buyer.needs._form')
    <x-hapus-data jenis="kebutuhan" :data="$need" />
@endsection
