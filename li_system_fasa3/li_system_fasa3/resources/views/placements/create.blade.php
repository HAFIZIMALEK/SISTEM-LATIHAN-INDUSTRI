@extends('layouts.app')
@section('title', 'Permohonan Penempatan LI')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Borang Permohonan Penempatan LI</h5>
        <form method="POST" action="{{ route('placements.store') }}">
            @csrf
            @include('placements._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('placements.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary"><i class="bi bi-send"></i> Hantar permohonan</button>
            </div>
        </form>
    </div>
</div>
@endsection
