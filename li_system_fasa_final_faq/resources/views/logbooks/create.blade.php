@extends('layouts.app')
@section('title', 'Tambah Logbook')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-1">Tambah Logbook Mingguan</h5>
        <p class="text-muted">{{ $placement->company->name }} &middot; {{ $placement->job_title }}</p>
        <form method="POST"
        action="{{ route('placements.logbooks.store', $placement) }}"
        enctype="multipart/form-data">
            @csrf
            @include('logbooks._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('placements.logbooks.index', $placement) }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
