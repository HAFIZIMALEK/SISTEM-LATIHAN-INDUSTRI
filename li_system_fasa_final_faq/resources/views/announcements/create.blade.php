@extends('layouts.app')
@section('title', 'Pengumuman Baharu')
@section('content')
<div class="dash-head"><div><h1>Pengumuman baharu</h1><p>Promosikan syarikat yang membuka kekosongan latihan industri.</p></div></div>
<form method="POST" action="{{ route('announcements.store') }}" class="glass">@csrf @include('announcements._form')</form>
@endsection
