@extends('layouts.app')
@section('title', 'Log Masuk')

@section('content')
    @include('auth._page', ['mode' => 'login'])
@endsection
