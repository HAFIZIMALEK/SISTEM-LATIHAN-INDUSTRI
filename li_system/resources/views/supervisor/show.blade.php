@extends('supervisor.layout')
@section('title', $placement->student->user->name)
@section('content')
@php $s = $placement->student; $waiting = $logbooks->whereNull('sv_verified_at')->count(); @endphp
<div class="dash-head align-items-center">
    <div class="d-flex align-items-center gap-3 min-w-0">
        @include('supervisor._photo', ['student' => $s])
        <div class="min-w-0"><h1>{{ $s->user->name }}</h1><p>{{ $s->student_no }} &middot; {{ $placement->job_title }}</p></div>
    </div>
    <a href="{{ route('sv.index') }}" class="btn-pill ghost"><i class="bi bi-arrow-left"></i> Semua pelajar</a>
</div>

<nav class="sv-tabs mb-3" aria-label="Bahagian">
    <a href="{{ route('sv.show', $placement->id) }}" @if($tab === 'logbook') class="on" aria-current="page" @endif>Logbook @if($waiting)<b aria-label="{{ $waiting }} menunggu pengesahan">{{ $waiting }}</b>@endif</a>
    <a href="{{ route('sv.show', [$placement->id, 'tab' => 'maklumat']) }}" @if($tab === 'maklumat') class="on" aria-current="page" @endif>Maklumat pelajar</a>
</nav>

@if($tab === 'maklumat')
    <div class="glass mb-3">@include('supervisor._info', ['p' => $placement])</div>
    @include('supervisor._resume', ['resume' => $s->resume])
@else
<p class="mb-3">Pengesahan adalah muktamad: logbook dan ulasan minggu itu tidak boleh diubah lagi. Jika ada yang perlu dibetulkan, simpan ulasan sahaja dahulu.</p>

@forelse($logbooks as $lb)
    @php $bag = $errors->getBag('logbook'.$lb->id); @endphp
    <article class="glass sv-log mb-3" id="logbook-{{ $lb->id }}">
        <div class="min-w-0">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <strong class="fs-5">Minggu {{ $lb->week_no }}</strong>
                <span class="small text-muted">{{ $lb->week_start->format('d/m/Y') }} - {{ $lb->week_end->format('d/m/Y') }}</span>
            </div>
            <p>{!! nl2br(e($lb->activities)) !!}</p>
            @if($lb->learning_outcome)<p><strong>Pengalaman / ilmu:</strong> {!! nl2br(e($lb->learning_outcome)) !!}</p>@endif
            @if($lb->images->isNotEmpty())
                <div class="d-flex flex-wrap gap-2">
                    @foreach($lb->images as $image)
                        <a href="{{ route('sv.image', $image) }}" target="_blank" title="Lihat gambar penuh"><img src="{{ route('sv.image', $image) }}" alt="Bukti aktiviti minggu {{ $lb->week_no }}" class="sv-img" loading="lazy"></a>
                    @endforeach
                </div>
            @endif
        </div>
        @if($lb->sv_verified_at)
        <div>
            <span class="badge bg-success">Disahkan {{ $lb->svVerifiedDate() }}</span>
            <div class="small text-muted mt-1">oleh {{ $lb->sv_name }}</div>
            <div class="small text-muted">{{ $lb->status === 'verified' ? 'Koordinator telah mengesahkan' : 'Menunggu pengesahan koordinator' }}</div>
            @if($lb->sv_comment)<p class="mt-2 mb-0">{!! nl2br(e($lb->sv_comment)) !!}</p>@endif
        </div>
        @else
        <form method="POST" action="{{ route('sv.review', [$placement->id, $lb->id]) }}">
            @csrf @method('PATCH')
            <span class="badge bg-warning">Menunggu pengesahan</span>
            @if($lb->status === 'verified')<div class="small text-muted mt-1">Koordinator telah mengesahkan minggu ini, jadi pelajar tidak boleh mengubahnya lagi.</div>@endif
            <label class="form-label d-block mt-3" for="c{{ $lb->id }}">Ulasan penyelia</label>
            <textarea id="c{{ $lb->id }}" name="sv_comment" rows="3" maxlength="1000" class="form-control mb-2 @if($bag->has('sv_comment')) is-invalid @endif">{{ $bag->any() ? old('sv_comment') : $lb->sv_comment }}</textarea>
            @if($bag->has('sv_comment'))<div class="invalid-feedback d-block mb-2">{{ $bag->first('sv_comment') }}</div>@endif
            <div class="d-flex flex-wrap gap-2">
                <button name="action" value="verify" class="btn btn-success"><i class="bi bi-check2"></i> Sahkan</button>
                <button name="action" value="comment" class="btn btn-outline-secondary">Simpan ulasan</button>
            </div>
        </form>
        @endif
    </article>
@empty
    <div class="alert alert-light">Pelajar ini belum mengisi logbook.</div>
@endforelse
@endif
<style>
.sv-log{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:1.6rem;scroll-margin-top:5.5rem;overflow-wrap:anywhere}
.sv-img{width:120px;height:90px;object-fit:cover;border-radius:10px;border:1px solid var(--line)}
@media (max-width:767.98px){.sv-log{grid-template-columns:1fr;gap:1rem}}
.sv-tabs{display:inline-flex;gap:.25rem;padding:.3rem;border-radius:14px;background:var(--glass);border:1px solid var(--line)}
.sv-tabs a{padding:.5rem 1.1rem;border-radius:10px;font-weight:600;color:var(--ink-2)}
.sv-tabs a.on{background:#1e478e;color:#fff}
.sv-tabs b{display:inline-block;min-width:20px;padding:0 .35rem;border-radius:99px;background:var(--warn-bg);color:var(--warn);font-size:.74rem;line-height:20px;text-align:center;margin-left:.25rem}
.sv-res{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:1rem;align-items:start}
.sv-res section+section{margin-top:1.3rem;padding-top:1.3rem;border-top:1px solid var(--line)}
.sv-entry{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:0 1rem;overflow-wrap:anywhere}
.sv-entry+.sv-entry{margin-top:.8rem}
.sv-entry span{color:var(--ink-3);font-size:.82rem}
.sv-entry p{grid-column:1/-1;margin:.1rem 0 0;color:var(--ink-2)}
.sv-tags{display:flex;flex-wrap:wrap;gap:.4rem}
.sv-tags span{border:1px solid var(--line);border-radius:8px;padding:.2rem .6rem;font-size:.84rem}
@media (max-width:767.98px){.sv-res{grid-template-columns:1fr}}
</style>
@endsection
