@extends('layouts.app')
@section('title', 'Tambah Koordinator')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Tambah Koordinator LI</h5>
        <form method="POST" action="{{ route('admin.coordinators.store') }}">
            @csrf
            <div class="row g-3">
                @foreach([['name', 'Nama', 'text', 6], ['email', 'Emel', 'email', 6], ['password', 'Kata laluan', 'password', 6], ['password_confirmation', 'Sahkan kata laluan', 'password', 6]] as [$f, $label, $type, $col])
                    <div class="col-md-{{ $col }}">
                        <label class="form-label" for="{{ $f }}">{{ $label }}</label>
                        <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" @if($type !== 'password') value="{{ old($f) }}" @endif
                               class="form-control @error($f) is-invalid @enderror" required>
                        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('admin.coordinators.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
