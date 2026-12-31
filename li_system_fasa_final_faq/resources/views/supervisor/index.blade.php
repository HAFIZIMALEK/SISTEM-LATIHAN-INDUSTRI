@extends('supervisor.layout')
@section('title', 'Pelajar LI')
@section('content')
<div class="dash-head">
    <div><h1>Pelajar latihan industri</h1><p>Pelajar yang telah diluluskan di {{ $supervisor->company->name }}</p></div>
</div>

<div class="sv-sum glass mb-3">
    <div><b>{{ $placements->count() }}</b><span>Pelajar</span></div>
    <div><b>{{ $placements->sum('waiting_count') }}</b><span>Logbook menunggu pengesahan SV</span></div>
    <div><b>{{ $placements->sum('verified_count') }}</b><span>Logbook disahkan SV</span></div>
</div>

@if($interviews->isNotEmpty())
    @include('supervisor._interviews')
@endif

<div class="rec">
@forelse($placements as $p)
    @php
        $pct = min(100, (int) round($p->logbooks_count / max(1, $p->total_weeks) * 100));
        $phase = match (true) { today()->lt($p->start_date) => ['Belum mula', 'secondary'], today()->gt($p->end_date) => ['Tamat', 'secondary'], default => ['Sedang LI', 'success'] };
    @endphp
    <article class="glass sv-card">
        <div class="sv-item">
            @include('supervisor._photo', ['student' => $p->student])
            <div class="min-w-0">
                <strong>{{ $p->student->user->name }}</strong> <span class="badge bg-{{ $phase[1] }} ms-1">{{ $phase[0] }}</span>
                <div class="small text-muted">{{ $p->student->student_no }} &middot; {{ $p->job_title }}</div>
            </div>
            <div>
                <div class="d-flex justify-content-between small mb-1"><span>{{ $p->logbooks_count }} / {{ $p->total_weeks }} minggu diisi</span>@if($p->waiting_count)<span class="sv-wait">{{ $p->waiting_count }} menunggu</span>@endif</div>
                <div class="stack"><span style="background:#17a673" data-w="{{ $pct }}"></span></div>
            </div>
            <a href="{{ route('sv.show', $p->id) }}" class="btn btn-primary" aria-label="Buka logbook {{ $p->student->user->name }}"><i class="bi bi-journal-text"></i> Logbook</a>
        </div>
        <details class="sv-more">
            <summary>Maklumat pelajar <i class="bi bi-chevron-down"></i></summary>
            <div class="pt-3">
                @include('supervisor._info')
                <a href="{{ route('sv.show', [$p->id, 'tab' => 'maklumat']) }}" class="btn btn-outline-secondary btn-sm mt-3"><i class="bi bi-file-earmark-person"></i> Lihat resume pelajar</a>
            </div>
        </details>
    </article>
@empty
    <div class="alert alert-light">Belum ada pelajar yang diluluskan di syarikat ini. Pelajar akan muncul di sini selepas permohonan mereka diluluskan oleh koordinator.</div>
@endforelse
</div>
<style>
.sv-sum{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
.sv-sum b{display:block;font-size:1.7rem;line-height:1.15;font-variant-numeric:tabular-nums}
.sv-sum span{font-size:.82rem;color:var(--ink-3)}
.sv-card{padding:0;overflow:hidden}
.sv-item{display:grid;grid-template-columns:auto minmax(0,1.4fr) minmax(0,1fr) auto;gap:1.1rem;align-items:center;padding:1rem 1.3rem}
.sv-wait{color:var(--warn);font-weight:600}
.sv-more{border-top:1px solid var(--line);padding:0 1.3rem}
.sv-more[open]{padding-bottom:1.2rem}
.sv-more summary{list-style:none;cursor:pointer;padding:.7rem 0;font-weight:600;font-size:.85rem;color:var(--ink-2)}
.sv-more summary::-webkit-details-marker{display:none}
.sv-more summary .bi{display:inline-block;transition:transform .2s;font-size:.75rem;margin-left:.2rem}
.sv-more[open] summary .bi{transform:rotate(180deg)}
@media (max-width:767.98px){.sv-item{grid-template-columns:auto minmax(0,1fr)}.sv-item>:nth-child(n+3){grid-column:1/-1}}
</style>
@endsection
