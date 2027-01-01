@extends('layouts.app')
@section('title', 'Emel Syarikat')

@section('content')
<h4 class="mb-3">Emel surat LI kepada syarikat</h4>

<form method="POST" action="{{ route('placements.email.send', $placement) }}" class="card">
    @csrf
    <div class="card-body">
        <dl class="row mb-3">
            <dt class="col-sm-2">Kepada</dt><dd class="col-sm-10">{{ $placement->company->contact_person }} &lt;{{ $placement->company->contact_email }}&gt;</dd>
            <dt class="col-sm-2">CC</dt>
            <dd class="col-sm-10">@if($placement->coordinator){{ $placement->coordinator->name }} &lt;{{ $placement->coordinator->email }}&gt;@else Tiada koordinator dipilih @endif</dd>
            <dt class="col-sm-2">Lampiran</dt><dd class="col-sm-10"><i class="bi bi-paperclip"></i> Surat LI (PDF) dengan pautan e-resume</dd>
        </dl>

        <div class="mb-3">
            <label class="form-label" for="subject">Subjek</label>
            <input type="text" id="subject" name="subject" maxlength="150" required value="{{ old('subject', $subject) }}" class="form-control @error('subject') is-invalid @enderror">
            @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="body">Mesej</label>
            <textarea id="body" name="body" rows="12" maxlength="5000" required class="form-control @error('body') is-invalid @enderror">{{ old('body', $body) }}</textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-primary"><i class="bi bi-send"></i> Hantar emel</button>
        <a href="{{ route('placements.show', $placement) }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection
