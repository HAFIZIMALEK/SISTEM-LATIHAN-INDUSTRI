@extends('layouts.app')
@section('title', 'Logbook')

@section('content')
@php
    $isStaff = auth()->user()->isStaff();
    $isOwner = ! $isStaff && $placement->status === 'approved';
@endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Logbook Mingguan</h4>
        <span class="text-muted">{{ $placement->student->user->name }} &middot; {{ $placement->company->name }} &middot; {{ $placement->total_weeks }} minggu</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('placements.show', $placement) }}" class="btn btn-outline-secondary">Kembali</a>
        @if($isOwner)
            <a href="{{ route('placements.logbooks.create', $placement) }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah minggu</a>
        @endif
    </div>
</div>

@forelse($logbooks as $lb)
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>Minggu {{ $lb->week_no }}</strong>
                <span class="text-muted small ms-2">{{ $lb->week_start->format('d/m/Y') }} - {{ $lb->week_end->format('d/m/Y') }}</span>
            </div>
            <span class="badge bg-{{ $lb->status === 'verified' ? 'success' : 'secondary' }}">{{ $lb->status === 'verified' ? 'Disahkan' : 'Dihantar' }}</span>
        </div>
        <div class="card-body">
            <p class="mb-1 fw-semibold">Aktiviti</p>
            <p>{!! nl2br(e($lb->activities)) !!}</p>
            @if($lb->learning_outcome)
                <p class="mb-1 fw-semibold">Pengalaman / ilmu</p>
                <p>{!! nl2br(e($lb->learning_outcome)) !!}</p>
            @endif
            @if($lb->comment)
                <div class="alert alert-info py-2 mb-2"><strong>Komen:</strong> {{ $lb->comment }}</div>
            @endif

            @if($isOwner && $lb->status === 'submitted')
                <a href="{{ route('logbooks.edit', $lb) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Kemaskini</a>
                <form method="POST" action="{{ route('logbooks.destroy', $lb) }}" class="d-inline" onsubmit="return confirm('Padam logbook ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Padam</button>
                </form>
            @endif

            @if($isStaff && $lb->status === 'submitted')
                <form method="POST" action="{{ route('logbooks.verify', $lb) }}" class="row g-2 mt-1">
                    @csrf @method('PATCH')
                    <div class="col-md-9"><input type="text" name="comment" class="form-control form-control-sm" placeholder="Komen (pilihan)"></div>
                    <div class="col-md-3"><button class="btn btn-sm btn-success w-100"><i class="bi bi-check2"></i> Sahkan</button></div>
                </form>
            @endif
        </div>
    </div>
@empty
    <div class="alert alert-light">Belum ada logbook dihantar.</div>
@endforelse

{{ $logbooks->links() }}
@endsection
