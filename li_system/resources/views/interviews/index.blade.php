@extends('layouts.app')
@section('title', 'Temu bual SV')
@section('content')
<div class="dash-head">
    <div><h1>Temu bual SV</h1><p>Perbualan koordinator dengan penyelia syarikat tentang perkembangan pelajar.</p></div>
    <a href="{{ route('interviews.create') }}" class="btn-pill dark"><i class="bi bi-plus-lg"></i> Tetapkan temu bual</a>
</div>
<nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Tapis status">
    @foreach([null => 'Semua'] + array_map(fn ($s) => $s[0], \App\Models\Interview::STATUSES) as $key => $label)
        <a href="{{ route('interviews.index', $key ? ['status' => $key] : []) }}" class="btn btn-sm {{ (string) $status === (string) $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
    @endforeach
</nav>
<div class="rec">
@forelse($interviews as $i)
    <div class="glass iv-item">
        <div class="iv-date"><b>{{ $i->scheduled_at->format('d') }}</b><span>{{ $i->scheduled_at->locale('ms')->translatedFormat('M Y') }}</span></div>
        <div class="min-w-0">
            <strong>{{ $i->placement->student->user->name }}</strong>
            <div class="small text-muted">SV: {{ $i->supervisor->name }} &middot; {{ $i->placement->company->name }}</div>
            @if(auth()->user()->isAdmin())<div class="small text-muted">Koordinator: {{ $i->placement->coordinator?->name ?? 'Belum ditetapkan' }}</div>@endif
            <div class="small text-muted"><i class="bi {{ $i->modeIcon() }}"></i> {{ $i->scheduled_at->format('g:i A') }}, {{ $i->modeLabel() }}</div>
        </div>
        <div><span class="badge bg-{{ $i->statusColor() }}">{{ $i->statusLabel() }}</span>
            @if($i->status === 'done' && $i->averageRating())<div class="small text-muted mt-1">Purata {{ number_format($i->averageRating(), 1) }} / 5</div>@endif</div>
        <a href="{{ route('interviews.show', $i) }}" class="btn btn-primary btn-sm" aria-label="Buka temu bual {{ $i->placement->student->user->name }}">Buka</a>
    </div>
@empty
    <div class="alert alert-light">{{ $status ? 'Tiada temu bual dengan status ini.' : 'Belum ada temu bual. Tekan "Tetapkan temu bual" untuk menjemput SV.' }}</div>
@endforelse
</div>
<div class="mt-3">{{ $interviews->links() }}</div>
<style>
.iv-item{display:grid;grid-template-columns:64px minmax(0,1fr) 190px auto;gap:1.2rem;align-items:center;padding:1rem 1.3rem}
.iv-date{text-align:center;line-height:1.1}.iv-date b{display:block;font-size:1.6rem}.iv-date span{font-size:.74rem;color:var(--ink-3)}
@media (max-width:767.98px){.iv-item{grid-template-columns:56px minmax(0,1fr);gap:.8rem}.iv-item>:nth-child(n+3){grid-column:2;justify-self:start}}
</style>
@endsection
