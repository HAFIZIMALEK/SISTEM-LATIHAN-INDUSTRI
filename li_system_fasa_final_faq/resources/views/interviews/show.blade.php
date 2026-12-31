@extends('layouts.app')
@section('title', 'Temu bual SV')
@section('content')
@php
    use App\Models\Interview;
    $p = $interview->placement; $sv = $interview->supervisor;
    $scheduleErrors = $errors->hasAny(['date', 'time', 'mode', 'location', 'agenda']);
@endphp
<div class="dash-head">
    <div><h1>{{ $p->student->user->name }}</h1><p>Temu bual dengan {{ $sv->name }}, {{ $p->company->name }}</p></div>
    <div class="dash-actions">
        <a href="{{ route('interviews.index') }}" class="btn-pill ghost"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="{{ route('placements.logbooks.index', $p) }}" class="btn-pill ghost"><i class="bi bi-journal-text"></i> Logbook pelajar</a>
    </div>
</div>

<div class="card mb-3"><div class="card-body">
    <span class="badge bg-{{ $interview->statusColor() }} mb-2">{{ $interview->statusLabel() }}</span>
    @if($interview->sv_note)<div class="alert alert-danger"><strong>Mesej SV:</strong> {!! nl2br(e($interview->sv_note)) !!}</div>@endif
    <dl class="row mb-0">
        <dt class="col-sm-3">Masa</dt><dd class="col-sm-9">{{ $interview->whenLabel() }}</dd>
        <dt class="col-sm-3">Cara</dt><dd class="col-sm-9"><i class="bi {{ $interview->modeIcon() }}"></i> {{ $interview->modeLabel() }}</dd>
        <dt class="col-sm-3">{{ ['online' => 'Pautan', 'phone' => 'Telefon', 'onsite' => 'Tempat'][$interview->mode] }}</dt>
        <dd class="col-sm-9 text-break">@if($interview->mode === 'online')<a href="{{ $interview->location }}" target="_blank" rel="noopener noreferrer">{{ $interview->location }}</a>@else{{ $interview->location }}@endif</dd>
        <dt class="col-sm-3">Perkara dibincang</dt><dd class="col-sm-9">{!! filled($interview->agenda) ? nl2br(e($interview->agenda)) : '-' !!}</dd>
        <dt class="col-sm-3">Hubungi SV</dt><dd class="col-sm-9">{{ $sv->email }}</dd>
        <dt class="col-sm-3">Koordinator pelajar</dt><dd class="col-sm-9">@if($p->coordinator){{ $p->coordinator->name }} ({{ $p->coordinator->email }})@else Belum ditetapkan @endif</dd>
        <dt class="col-sm-3">Ditetapkan oleh</dt><dd class="col-sm-9">{{ $interview->interviewer?->name ?? '-' }}</dd>
    </dl>
    @if($interview->isOpen())
        <details class="mt-3" @if($scheduleErrors || $interview->status === 'reschedule') open @endif>
            <summary class="btn btn-outline-primary btn-sm">Ubah masa atau cara</summary>
            <form method="POST" action="{{ route('interviews.update', $interview) }}" class="row g-3 mt-1" style="max-width:760px">
                @csrf @method('PUT')
                @include('interviews._schedule')
                <div class="col-12"><button class="btn btn-primary">Simpan & maklumkan SV</button></div>
            </form>
        </details>
        <form method="POST" action="{{ route('interviews.cancel', $interview) }}" class="mt-3" onsubmit="return confirm('Batalkan temu bual ini? SV akan dimaklumkan melalui emel.')">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Batalkan temu bual</button></form>
    @endif
</div></div>

@if($interview->status !== 'cancelled')
<form method="POST" action="{{ route('interviews.record', $interview) }}" class="card">
    @csrf @method('PATCH')
    <div class="card-header"><strong>Rekod temu bual</strong> <span class="text-muted small ms-2">Untuk kakitangan sahaja. SV dan pelajar tidak nampak bahagian ini.</span></div>
    <div class="card-body">
        <fieldset class="mb-4">
            <legend class="h6 mb-0">Penilaian SV terhadap pelajar</legend>
            <div class="form-text mb-2">1 = sangat lemah, 5 = cemerlang</div>
            @foreach(Interview::RATINGS as $key => $label)
                @php $val = (int) old("ratings.$key", $interview->ratings[$key] ?? 0); @endphp
                <div class="iv-rate" role="radiogroup" aria-label="{{ $label }}">
                    <span>{{ $label }}@error("ratings.$key")<small class="text-danger d-block">{{ $message }}</small>@enderror</span>
                    <span class="iv-opts">@for($n = 1; $n <= 5; $n++)<input type="radio" class="btn-check" name="ratings[{{ $key }}]" id="r_{{ $key }}_{{ $n }}" value="{{ $n }}" @checked($val === $n)><label class="btn btn-outline-primary" for="r_{{ $key }}_{{ $n }}">{{ $n }}</label>@endfor</span>
                </div>
            @endforeach
        </fieldset>
        @foreach(Interview::QUESTIONS as $key => $question)
            <div class="mb-3">
                <label class="form-label" for="a_{{ $key }}">{{ $loop->iteration }}. {{ $question }}</label>
                <textarea id="a_{{ $key }}" name="answers[{{ $key }}]" rows="2" maxlength="2000" class="form-control @error("answers.$key") is-invalid @enderror">{{ old("answers.$key", $interview->answers[$key] ?? '') }}</textarea>
                @error("answers.$key")<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
        <div class="mb-3">
            <label class="form-label" for="summary">Rumusan dan tindakan susulan</label>
            <textarea id="summary" name="summary" rows="3" maxlength="2000" class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $interview->summary) }}</textarea>
            @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if($interview->status === 'done')
                <button name="action" value="finish" class="btn btn-primary">Simpan perubahan</button>
            @else
                <button name="action" value="finish" class="btn btn-success"><i class="bi bi-check2"></i> Simpan & tandakan selesai</button>
                <button name="action" value="draft" class="btn btn-outline-secondary">Simpan draf</button>
            @endif
        </div>
    </div>
</form>
@endif
<style>
details>summary{list-style:none}details>summary::-webkit-details-marker{display:none}
.iv-rate{display:flex;justify-content:space-between;align-items:center;gap:.6rem 1rem;flex-wrap:wrap;padding:.5rem 0;border-bottom:1px solid var(--line)}
.iv-opts{display:flex;gap:.35rem}.iv-opts .btn{width:44px;padding-inline:0}
</style>
@endsection
