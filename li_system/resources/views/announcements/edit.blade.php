@extends('layouts.app')
@section('title', 'Kemaskini Pengumuman')
@section('content')
<div class="dash-head"><div><h1>Kemaskini pengumuman</h1></div></div>
<form method="POST" action="{{ route('announcements.update', $announcement) }}" class="glass">@csrf @method('PUT') @include('announcements._form')</form>
@endsection
