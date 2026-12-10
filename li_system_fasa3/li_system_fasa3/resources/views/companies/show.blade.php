@extends('layouts.app')
@section('title', $company->name)

@section('content')
<div class="card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h4 class="mb-0">{{ $company->name }}</h4>
                <span class="text-muted">{{ $company->industry ?? 'Industri tidak dinyatakan' }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                @if(auth()->user()->isStaff())
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary btn-sm">Kemaskini</a>
                @endif
            </div>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $company->address }}, {{ $company->city }}, {{ $company->state }}</dd>
            <dt class="col-sm-3">Pegawai</dt><dd class="col-sm-9">{{ $company->contact_person }}</dd>
            <dt class="col-sm-3">Emel</dt><dd class="col-sm-9">{{ $company->contact_email }}</dd>
            <dt class="col-sm-3">Telefon</dt><dd class="col-sm-9">{{ $company->contact_phone }}</dd>
            <dt class="col-sm-3">Jumlah permohonan</dt><dd class="col-sm-9">{{ $company->placements_count }}</dd>
        </dl>
    </div>
</div>
@endsection
