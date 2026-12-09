@extends('layouts.app')
@section('title', 'Kemaskini Permohonan')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Kemaskini Permohonan Penempatan LI</h5>
        <form method="POST" action="{{ route('placements.update', $placement) }}">
            @csrf
            @method('PUT')
            @include('placements._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('placements.show', $placement) }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Kemaskini</button>
            </div>
        </form>
    </div>
</div>
@endsection
