@extends('layouts.app')
@section('title', 'Analitik')
@section('content')
    @include('analytics._halaman', ['untukPenyedia' => false])
@endsection
