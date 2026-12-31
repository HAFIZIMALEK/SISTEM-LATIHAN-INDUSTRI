@extends('layouts.app')
@section('title', 'Kemaskini Syarikat')

@section('content')
<div class="card">
    <div class="card-body p-4">
        <h5 class="mb-3">Kemaskini Syarikat</h5>
        <form method="POST" action="{{ route('companies.update', $company) }}">
            @csrf
            @method('PUT')
            @include('companies._form')
            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('companies.show', $company) }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Kemaskini</button>
            </div>
        </form>
    </div>
</div>
@endsection
