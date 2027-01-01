@extends('layouts.app')
@section('title', 'Daftar Pelajar')

@section('content')
    @include('auth._page', ['mode' => 'register'])
@endsection
