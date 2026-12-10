@extends('layouts.app')
@section('title', 'Resume')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">{{ $admin ? 'Resume: '.$student->user->name : 'Resume Saya' }}</h4>
        @if($resume)<span class="text-muted">Dikemas kini {{ $resume->updated_at->diffForHumans() }}</span>@endif
    </div>
    <div class="d-flex gap-2">
        @if($admin)
            <a href="{{ route('students.show', $student) }}" class="btn btn-outline-secondary">Kembali</a>
            @if($resume)<a href="{{ route('students.resume.pdf', $student) }}" class="btn btn-primary"><i class="bi bi-file-earmark-pdf"></i> Muat turun PDF</a>@endif
        @else
            <a href="{{ route('resume.edit') }}" class="btn btn-outline-secondary"><i class="bi bi-pencil"></i> Kemaskini</a>
            <a href="{{ route('resume.pdf') }}" class="btn btn-primary"><i class="bi bi-file-earmark-pdf"></i> Muat turun PDF</a>
        @endif
    </div>
</div>

@if($resume && ! $admin)
    @include('resumes._progress', ['progress' => \App\Support\ResumeProgress::for($resume)])
@endif

@if($resume)
    <div style="overflow-x:auto;padding-bottom:1rem">
        <div style="width:794px;margin:0 auto;box-shadow:0 8px 30px rgba(27,23,48,.18)">
            @include('resumes._document', ['pdf' => false])
        </div>
    </div>
    @if($resume->certificates->count())
        @include('resumes._certificates', ['resume' => $resume, 'canManage' => false, 'max' => \App\Models\ResumeCertificate::MAX_PER_RESUME])
    @endif
@else
    <div class="alert alert-light">Pelajar ini belum mengisi resume.</div>
@endif
@endsection
