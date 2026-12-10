@extends('layouts.app')
@section('title', 'Kemaskini Semester')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Kemaskini Semester</h5>
        <form method="POST" action="{{ route('admin.semesters.update', $semester) }}">
            @csrf @method('PUT')
            @include('admin.semesters._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('admin.semesters.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
