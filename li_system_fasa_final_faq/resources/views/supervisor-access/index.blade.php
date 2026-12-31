@extends('layouts.app')
@section('title', 'Akses SV')
@section('content')
<div class="dash-head">
    <div><h1>Akses SV</h1><p>Cari pelajar dan beri SV syarikatnya akses ke portal.</p></div>
</div>
@error('sv_email')<div class="alert alert-danger">{{ $message }}</div>@enderror

<form method="GET" class="card card-body mb-3">
    @if($filter)<input type="hidden" name="status" value="{{ $filter }}">@endif
    <div class="row g-2">
        <div class="col-md-9"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama pelajar, no. pelajar, syarikat atau SV..." aria-label="Cari"></div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-secondary flex-fill"><i class="bi bi-search"></i> Cari</button><a href="{{ route('supervisor-access.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </div>
</form>
<nav class="d-flex flex-wrap gap-2 mb-2" aria-label="Tapis">
    @foreach(['' => 'Semua', 'tiada' => 'Belum ada SV aktif ('.$missing.')', 'ada' => 'Ada SV aktif'] as $key => $label)
        <a href="{{ route('supervisor-access.index', array_filter(['status' => $key, 'q' => request('q')])) }}" class="btn btn-sm {{ (string) $filter === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
    @endforeach
</nav>
<p class="small mb-3"><i class="bi bi-info-circle"></i> Akses diberi mengikut syarikat: SV nampak semua pelajar yang diluluskan di syarikatnya.</p>

<div class="rec">
@forelse($placements as $p)
    <div class="glass sva-row">
        <div class="min-w-0">
            <a href="{{ route('placements.show', $p) }}"><strong>{{ $p->student->user->name }}</strong></a>
            <div class="small text-muted">{{ $p->student->student_no }}</div>
            <div class="small text-muted">{{ $p->company->name }}</div>
        </div>
        @include('supervisor-access._status')
    </div>
@empty
    <div class="alert alert-light">{{ request()->filled('q') || $filter ? 'Tiada pelajar dijumpai.' : 'Belum ada pelajar yang diluluskan. Pelajar muncul di sini selepas permohonan mereka diluluskan.' }}</div>
@endforelse
</div>
<div class="mt-3">{{ $placements->links() }}</div>
<style>
.sva-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2.4fr);gap:1.4rem;align-items:center;padding:1rem 1.3rem}
@media (max-width:991.98px){.sva-row{grid-template-columns:1fr;gap:.8rem}}
</style>
@endsection
