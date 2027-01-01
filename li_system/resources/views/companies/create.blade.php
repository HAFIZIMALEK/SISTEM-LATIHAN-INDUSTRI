@extends('layouts.app')
@section('title', 'Tambah Syarikat')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Tambah Syarikat</h5>
        <form method="POST" action="{{ route('companies.store') }}">
            @csrf
            @include('companies._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
