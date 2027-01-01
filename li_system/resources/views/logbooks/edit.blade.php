@extends('layouts.app')
@section('title', 'Kemaskini Logbook')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Kemaskini Logbook Minggu {{ $logbook->week_no }}</h5>
        <form method="POST"
        action="{{ route('logbooks.update', $logbook) }}"
        enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('logbooks._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('placements.logbooks.index', $placement) }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Kemaskini</button>
            </div>
        </form>
    </div>
</div>
@endsection
