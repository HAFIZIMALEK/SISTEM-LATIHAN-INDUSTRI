@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@if(auth()->user()->isStaff())
    <div class="hero mb-4">
        <div>
            <h4>Dashboard Koordinator</h4>
            <p>Ringkasan permohonan, syarikat dan logbook yang memerlukan perhatian anda.</p>
        </div>
        <a href="{{ route('placements.index', ['status' => 'pending']) }}" class="btn btn-light-on-brand"><i class="bi bi-hourglass-split me-1"></i> Semak permohonan</a>
    </div>

    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['Pelajar', $stats['students'], 'bi-people-fill', 'primary'],
                ['Syarikat', $stats['companies'], 'bi-building', 'info'],
                ['Menunggu semakan', $stats['pending'], 'bi-hourglass-split', 'warning'],
                ['Diluluskan', $stats['approved'], 'bi-check-circle-fill', 'success'],
                ['Ditolak', $stats['rejected'], 'bi-x-circle-fill', 'danger'],
                ['Logbook belum disahkan', $stats['logbooks_to_verify'], 'bi-journal-text', 'secondary'],
            ];
        @endphp
        @foreach($cards as [$label, $value, $icon, $color])
            <div class="col-6 col-lg-4">
                <div class="card stat-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="stat-label">{{ $label }}</div>
                            <div class="stat-value">{{ $value }}</div>
                        </div>
                        <div class="stat-icon {{ $color }}"><i class="bi {{ $icon }}"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Permohonan terkini</strong>
            <a href="{{ route('placements.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Pelajar</th><th>Syarikat</th><th>Jawatan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($recent as $p)
                    <tr>
                        <td>{{ $p->student->user->name }}<div class="small text-muted">{{ $p->student->student_no }}</div></td>
                        <td>{{ $p->company->name }}</td>
                        <td>{{ $p->job_title }}</td>
                        <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary">Lihat</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tiada permohonan lagi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="hero mb-4">
        <div>
            <h4>Selamat datang, {{ auth()->user()->name }}</h4>
            @if($student)
                <p>{{ $student->student_no }} &middot; {{ $student->programme }} &middot; Semester {{ $student->semester }}</p>
            @endif
        </div>
        @can('create', \App\Models\Placement::class)
            <a href="{{ route('placements.create') }}" class="btn btn-light-on-brand"><i class="bi bi-plus-lg me-1"></i> Permohonan baharu</a>
        @else
            <a href="{{ route('resume.edit') }}" class="btn btn-light-on-brand" title="Lengkapkan resume (100%) untuk membuat permohonan"><i class="bi bi-lock-fill me-1"></i> Lengkapkan resume</a>
        @endcan
    </div>

    @if($student && ! $student->hasCompleteResume())
        @include('resumes._progress', ['progress' => $student->resumeProgress()])
    @endif

    <h5 class="mb-3">Permohonan LI saya</h5>

    @forelse($placements as $p)
        <div class="card mb-3">
            <div class="card-body app-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="co-ico"><i class="bi bi-building"></i></div>
                    <div>
                        <strong>{{ $p->company->name }}</strong>
                        <div class="small text-muted">{{ $p->job_title }} &middot; {{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span>
                    <a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                    @if($p->status === 'approved')
                        <a href="{{ route('placements.logbooks.index', $p) }}" class="btn btn-sm btn-outline-secondary">Logbook</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light">Anda belum membuat sebarang permohonan penempatan LI.</div>
    @endforelse
@endif
@endsection
