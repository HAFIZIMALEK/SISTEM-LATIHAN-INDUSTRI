@extends('layouts.app')
@section('title', 'Logbook')

@section('content')
@php
    $isStaff = auth()->user()->isStaff();
    $approved = $placement->status === 'approved';
    $isOwner = ! $isStaff && $approved;
    $s = $placement->student;
    $c = $placement->company;
    $info = [
        ["Student's Name", $s->user->name],
        ['Date & Place Of Birth', implode(', ', array_filter([$s->birthDate()?->format('d/m/Y'), $s->birth_place]))],
        ['UiTM I/C No.', $s->student_no],
        ['Course', $s->programme],
        ['Year / Part', (int) ceil($s->semester / 2).' / '.$s->semester],
        ['Home Address', $s->address],
        ['Address During Practical Training', $placement->training_address],
        ['Place Of Training', $c->name.', '.$c->city.', '.$c->state],
        ['Name Of Supervisor In-Charge', $placement->supervisor_name],
        ['Duration Of Training', $placement->start_date->format('d/m/Y').' - '.$placement->end_date->format('d/m/Y')],
    ];
    $missing = blank($s->birth_place) || blank($s->address) || blank($placement->training_address);
@endphp

<div class="dash-head">
    <div>
        <h1>Practical Training Log Book</h1>
        <p>{{ $s->user->name }} &middot; {{ $c->name }} &middot; {{ $written }} daripada {{ $placement->total_weeks }} minggu telah diisi</p>
    </div>
    <div class="dash-actions">
        <a href="{{ $isStaff ? route('logbooks.books') : route('placements.show', $placement) }}" class="btn-pill ghost"><i class="bi bi-arrow-left"></i> Kembali</a>
        @if($approved)
            <a href="{{ route('placements.logbook.pdf', ['placement' => $placement, 'view' => 1]) }}" target="_blank" class="btn-pill ghost"><i class="bi bi-eye"></i> Lihat PDF</a>
            <a href="{{ route('placements.logbook.pdf', $placement) }}" download class="btn-pill {{ $isOwner ? 'ghost' : 'dark' }}"><i class="bi bi-download"></i> Muat turun PDF</a>
        @endif
        @if($isOwner)
            <a href="{{ route('placements.logbooks.create', $placement) }}" class="btn-pill dark"><i class="bi bi-plus-lg"></i> Tambah minggu</a>
        @endif
    </div>
</div>

{{-- ===== Maklumat pelajar (muka surat 3 templat) ===== --}}
<details class="glass mb-3 lb-info" @if($errors->hasAny(['birth_date', 'birth_place', 'address', 'training_address', 'logbook_remarks']) || ($isOwner && $missing)) open @endif>
    <summary>
        <span class="panel-title">Maklumat buku log</span>
        @if($isOwner && $missing)<span class="badge bg-warning">Belum lengkap</span>@endif
        <i class="bi bi-chevron-down"></i>
    </summary>
    <dl class="lb-dl">
        @foreach($info as $i => [$label, $value])
            <div><dt>{{ $i + 1 }}. {{ $label }}</dt><dd>{{ filled($value) ? $value : '-' }}</dd></div>
        @endforeach
        <div class="wide"><dt>11. Remarks (Dean / Course Tutor)</dt><dd>{!! filled($placement->logbook_remarks) ? nl2br(e($placement->logbook_remarks)) : '-' !!}</dd></div>
    </dl>

    @if($isOwner)
        <form method="POST" action="{{ route('placements.logbook.details', $placement) }}" class="row g-3 lb-form">
            @csrf @method('PUT')
            <div class="col-md-4">
                <label class="form-label" for="birth_date">Tarikh lahir</label>
                <input type="date" id="birth_date" name="birth_date" required value="{{ old('birth_date', $s->birthDate()?->format('Y-m-d')) }}" class="form-control @error('birth_date') is-invalid @enderror">
                @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label" for="birth_place">Tempat lahir</label>
                <input type="text" id="birth_place" name="birth_place" required maxlength="120" value="{{ old('birth_place', $s->birth_place) }}" placeholder="cth. Hospital Klang, Selangor" class="form-control @error('birth_place') is-invalid @enderror">
                @error('birth_place')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="address">Alamat rumah</label>
                <textarea id="address" name="address" rows="2" required maxlength="500" class="form-control @error('address') is-invalid @enderror">{{ old('address', $s->address) }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="training_address">Alamat semasa latihan industri</label>
                <textarea id="training_address" name="training_address" rows="2" required maxlength="500" class="form-control @error('training_address') is-invalid @enderror">{{ old('training_address', $placement->training_address) }}</textarea>
                @error('training_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12"><button class="btn btn-primary">Simpan maklumat</button></div>
        </form>
    @elseif($isStaff)
        <form method="POST" action="{{ route('placements.logbook.remarks', $placement) }}" class="lb-form">
            @csrf @method('PATCH')
            <label class="form-label" for="logbook_remarks">Ulasan pejabat (Dean / Course Tutor)</label>
            <textarea id="logbook_remarks" name="logbook_remarks" rows="3" maxlength="600" class="form-control mb-2 @error('logbook_remarks') is-invalid @enderror">{{ old('logbook_remarks', $placement->logbook_remarks) }}</textarea>
            @error('logbook_remarks')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
            <button class="btn btn-primary">Simpan ulasan</button>
        </form>
    @endif
</details>

{{-- ===== Jadual mingguan ===== --}}
@if($approved)<p class="small mb-2"><i class="bi bi-info-circle"></i> {{ $placement->companyHasActiveSupervisor() ? 'Aliran pengesahan: pelajar isi, SV syarikat sahkan, kemudian koordinator sahkan.' : 'Syarikat ini belum ada SV aktif, jadi koordinator boleh mengesahkan terus.' }}</p>@endif
<div class="glass lb-book">
    <div class="lb-row lb-head"><div>Date</div><div>Exact Nature Of Work Done</div><div>Supervisors Remarks</div></div>
    @forelse($logbooks as $lb)
        <article class="lb-row" id="logbook-{{ $lb->id }}">
            <div class="lb-date">
                <strong>Minggu {{ $lb->week_no }}</strong>
                <span>{{ $lb->week_start->format('d/m/Y') }}<br>hingga {{ $lb->week_end->format('d/m/Y') }}</span>
            </div>
            <div class="lb-work">
                <p>{!! nl2br(e($lb->activities)) !!}</p>
                @if($lb->learning_outcome)
                    <p class="mb-0"><strong>Pengalaman / ilmu:</strong> {!! nl2br(e($lb->learning_outcome)) !!}</p>
                @endif
                @if($lb->images->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @foreach($lb->images as $image)
                            <a href="{{ route('logbooks.image', $image) }}" target="_blank" title="Lihat gambar penuh"><img src="{{ route('logbooks.image', $image) }}" alt="Bukti aktiviti minggu {{ $lb->week_no }}" class="lb-img" loading="lazy"></a>
                        @endforeach
                    </div>
                @endif
                @if($isOwner && $lb->status === 'submitted' && ! $lb->sv_verified_at)
                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('logbooks.edit', $lb) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Kemaskini</a>
                        <form method="POST" action="{{ route('logbooks.destroy', $lb) }}" onsubmit="return confirm('Padam logbook ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Padam</button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="lb-remark">
                @if($lb->sv_verified_at || $lb->sv_comment)
                    <div class="mb-3">
                        <span class="badge bg-{{ $lb->sv_verified_at ? 'success' : 'info' }}">{{ $lb->sv_verified_at ? 'Disahkan SV' : 'Ulasan SV' }}</span>
                        <div class="small text-muted mt-1">{{ $lb->sv_name }}@if($lb->sv_verified_at) &middot; {{ $lb->svVerifiedDate() }}@endif</div>
                        @if($lb->sv_comment)<p class="mt-1 mb-0">{!! nl2br(e($lb->sv_comment)) !!}</p>@endif
                    </div>
                @endif
                <div class="small text-muted mb-1">Koordinator</div>
                <span class="badge bg-{{ $lb->status === 'verified' ? 'success' : 'secondary' }}">{{ $lb->status === 'verified' ? 'Disahkan' : ($lb->svCleared() ? 'Menunggu' : 'Menunggu SV sahkan dahulu') }}</span>
                @if($lb->comment)<p class="mt-2 mb-0">{!! nl2br(e($lb->comment)) !!}</p>@endif
                @if($isStaff && $lb->status === 'submitted' && $lb->svCleared())
                    <form method="POST" action="{{ route('logbooks.verify', $lb) }}" class="mt-2 d-grid gap-2">
                        @csrf @method('PATCH')
                        <textarea name="comment" rows="2" maxlength="1000" class="form-control form-control-sm" placeholder="Komen (pilihan)" aria-label="Komen minggu {{ $lb->week_no }}"></textarea>
                        <button class="btn btn-sm btn-success"><i class="bi bi-check2"></i> Sahkan</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="p-4 text-center text-muted">Belum ada catatan. @if($isOwner)Tekan "Tambah minggu" untuk mula mengisi.@endif</div>
    @endforelse
</div>

<div class="mt-3">{{ $logbooks->links() }}</div>

<style>
.lb-info summary{display:flex;align-items:center;gap:.6rem;cursor:pointer;list-style:none}
.lb-info summary::-webkit-details-marker{display:none}
.lb-info summary .bi{margin-left:auto;transition:transform .2s}
.lb-info[open] summary .bi{transform:rotate(180deg)}
.lb-dl{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 2rem;margin:1rem 0 0}
.lb-dl>div{border-bottom:1px solid var(--line);padding:.55rem 0}
.lb-dl .wide{grid-column:1/-1}
.lb-dl dt{font-size:.78rem;font-weight:500;color:var(--ink-3)}
.lb-dl dd{margin:0;font-weight:550;overflow-wrap:anywhere}
.lb-form{margin-top:1.1rem}
.lb-book{padding:0;overflow:hidden}
.lb-row{display:grid;grid-template-columns:168px minmax(0,1fr) 230px;border-bottom:1px solid var(--line);scroll-margin-top:5rem}
.lb-row:last-child{border-bottom:0}
.lb-row>div{padding:1rem 1.1rem;min-width:0;overflow-wrap:anywhere}
.lb-row>div+div{border-left:1px solid var(--line)}
.lb-head{font-weight:700;font-size:.82rem;text-align:center;background:var(--brand-50)}
.lb-head>div{padding:.7rem 1rem}
.lb-date strong{display:block}
.lb-date span{font-size:.8rem;white-space:nowrap;color:var(--ink-3)}
.lb-row:target{background:var(--brand-50)}
.lb-img{width:120px;height:90px;object-fit:cover;border-radius:10px;border:1px solid var(--line)}
@media (max-width:767.98px){
    .lb-dl{grid-template-columns:1fr}
    .lb-head{display:none}
    .lb-row{grid-template-columns:1fr;padding:.4rem 0}
    .lb-row>div{padding:.5rem 1.1rem}
    .lb-row>div+div{border-left:0}
}
</style>
@endsection
