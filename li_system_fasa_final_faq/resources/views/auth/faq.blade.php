@extends('layouts.app')
@section('title', 'Soalan Lazim (FAQ)')

@section('content')
    @include('auth._page', ['mode' => 'faq'])
@endsection
