@extends('layouts.app')
@section('title', $student->user->name)

@section('content')
<div class="card mb-3">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4 class="mb-0">{{ $student->user->name }}</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('students.resume', $student) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-person"></i> Lihat resume</a>
                <form method="POST" action="{{ route('students.invite', $student) }}">
                    @csrf
                    <button class="btn btn-outline-primary btn-sm"><i class="bi bi-envelope"></i> Emel pautan kata laluan</button>
                </form>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">No. pelajar</dt><dd class="col-sm-9">{{ $student->student_no }}</dd>
            <dt class="col-sm-3">No. KP</dt><dd class="col-sm-9">{{ $student->ic_no }}</dd>
            <dt class="col-sm-3">Program</dt><dd class="col-sm-9">{{ $student->programme }} (Semester {{ $student->semester }})</dd>
            <dt class="col-sm-3">CGPA</dt><dd class="col-sm-9">{{ $student->cgpa ?? '-' }}</dd>
            <dt class="col-sm-3">Emel</dt><dd class="col-sm-9">{{ $student->user->email }}</dd>
            <dt class="col-sm-3">Telefon</dt><dd class="col-sm-9">{{ $student->phone }}</dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $student->address ?? '-' }}</dd>
        </dl>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Permohonan penempatan</strong></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Syarikat</th><th>Jawatan</th><th>Tempoh</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($student->placements as $p)
                <tr>
                    <td>{{ $p->company->name }}</td>
                    <td>{{ $p->job_title }}</td>
                    <td>{{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                    <td class="text-end"><a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary">Lihat</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Tiada permohonan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
