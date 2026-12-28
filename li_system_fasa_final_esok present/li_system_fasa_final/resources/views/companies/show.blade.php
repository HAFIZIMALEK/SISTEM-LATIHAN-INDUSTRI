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

@if(auth()->user()->isStaff())
    @include('companies._supervisors')
@endif

@can('contact', $company)
<div class="card mt-3">
    <div class="card-header"><strong><i class="bi bi-envelope-paper me-2"></i>Hantar emel kepada PIC</strong>
        <span class="text-muted small ms-2">{{ $company->contact_person }} &lt;{{ $company->contact_email }}&gt;</span></div>
    <div class="card-body">
        @if(blank($company->contact_email))
            <div class="text-muted">Syarikat ini tiada emel PIC. @if(auth()->user()->isStaff())<a href="{{ route('companies.edit', $company) }}">Tambah emel</a>@endif</div>
        @else
        <form method="POST" action="{{ route('companies.message', $company) }}">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="subject">Subjek</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150" class="form-control @error('subject') is-invalid @enderror">
                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="body">Mesej</label>
                <textarea id="body" name="body" rows="5" required maxlength="5000" class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Balasan PIC akan dihantar terus ke emel anda ({{ auth()->user()->email }}).</div>
            </div>
            @if(auth()->user()->isStudent() && auth()->user()->student?->resume)
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="attach_resume" value="1" id="attach_resume" @checked(old('attach_resume'))><label class="form-check-label" for="attach_resume">Lampirkan e-resume saya (PDF)</label></div>
            @endif
            <button class="btn btn-primary rounded-pill px-4"><i class="bi bi-send me-1"></i> Hantar emel</button>
        </form>
        @endif
    </div>
</div>
@endcan

@if(auth()->user()->isStaff() && $messages->isNotEmpty())
<div class="card mt-3">
    <div class="card-header"><strong>Emel dihantar</strong></div>
    <div class="table-responsive"><table class="table mb-0 align-middle">
        <thead><tr><th>Tarikh</th><th>Penghantar</th><th>Subjek</th></tr></thead>
        <tbody>@foreach($messages as $m)
            <tr><td class="text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td><td>{{ $m->sender->name }}</td><td>{{ $m->subject }}@if($m->attached_resume) <i class="bi bi-paperclip text-muted" title="Resume dilampirkan"></i>@endif</td></tr>
        @endforeach</tbody>
    </table></div>
</div>
@endif
@endsection
