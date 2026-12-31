@extends('layouts.app')
@section('title', 'Logbook')

@section('content')
@php $isStaff = auth()->user()->isStaff(); @endphp
<div class="dash-head">
    <div><h1>Logbook</h1><p>{{ $isStaff ? 'Buku log latihan industri pelajar yang telah diluluskan.' : 'Buku log latihan industri anda.' }}</p></div>
</div>

@if($isStaff)
<form method="GET" class="card card-body mb-3">
    @if(request()->boolean('ready'))<input type="hidden" name="ready" value="1">@endif
    <div class="row g-2">
        <div class="col-md-9"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, no. pelajar atau syarikat..." aria-label="Cari logbook"></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-secondary flex-fill"><i class="bi bi-search"></i> Cari</button><a href="{{ route('logbooks.books') }}" class="btn btn-outline-secondary">Reset</a></div>
    </div>
</form>
<nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Tapis">
    @foreach(['Semua' => false, 'Sedia untuk disahkan' => true] as $label => $ready)
        <a href="{{ route('logbooks.books', array_filter(['q' => request('q'), 'ready' => $ready ? 1 : null])) }}" class="btn btn-sm {{ request()->boolean('ready') === $ready ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
    @endforeach
</nav>
@endif

<div class="rec">
@forelse($placements as $p)
    @php $pct = min(100, (int) round($p->logbooks_count / max(1, $p->total_weeks) * 100)); @endphp
    <div class="glass lb-item">
        <div class="lb-who">
            <strong>{{ $p->student->user->name }}</strong>
            <div class="small text-muted">{{ $p->student->student_no }} &middot; {{ $p->company->name }}</div>
        </div>
        <div class="lb-prog">
            <div class="d-flex justify-content-between small mb-1"><span>{{ $p->logbooks_count }} / {{ $p->total_weeks }} minggu</span><span class="text-muted">{{ $p->verified_count }} disahkan</span></div>
            <div class="stack"><span style="background:#17a673" data-w="{{ $pct }}"></span></div>
        </div>
        <div class="d-grid gap-1" style="justify-items:start">
            @if($p->ready_count)<span class="badge bg-warning">{{ $p->ready_count }} {{ $isStaff ? 'sedia untuk anda sahkan' : 'menunggu koordinator' }}</span>@endif
            @if($p->waiting_sv_count)<span class="badge bg-secondary">{{ $p->waiting_sv_count }} menunggu SV</span>@endif
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('placements.logbooks.index', $p) }}" class="btn btn-sm btn-primary"><i class="bi bi-journal-text"></i> Buka</a>
            <a href="{{ route('placements.logbook.pdf', ['placement' => $p, 'view' => 1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i> Lihat PDF</a>
            <a href="{{ route('placements.logbook.pdf', $p) }}" download class="btn btn-sm btn-outline-danger" title="Muat turun buku log" aria-label="Muat turun buku log {{ $p->student->user->name }}"><i class="bi bi-download"></i></a>
        </div>
    </div>
@empty
    <div class="alert alert-light">{{ $isStaff ? (request()->boolean('ready') ? 'Tiada logbook yang menunggu pengesahan anda.' : 'Tiada buku log ditemui.') : 'Buku log dibuka selepas permohonan penempatan anda diluluskan.' }}</div>
@endforelse
</div>
<div class="mt-3">{{ $placements->links() }}</div>

<style>
.lb-item{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr) auto auto;gap:1.2rem;align-items:center;padding:1rem 1.2rem}
@media (max-width:991.98px){.lb-item{grid-template-columns:1fr;gap:.7rem}}
</style>
@endsection
