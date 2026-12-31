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
    {{-- Halaman A4 dikecilkan supaya muat skrin; tekan untuk besarkan --}}
    <div class="rs-view" id="rsView">
        <div class="rs-paper">
            @include('resumes._document', ['pdf' => false])
        </div>
    </div>
    <div class="text-center mt-2 mb-3" id="rsZoom" hidden>
        <button type="button" class="btn btn-sm btn-outline-secondary"><i class="bi bi-zoom-in"></i> <span>Besarkan</span></button>
    </div>
    <style>
    .rs-view{overflow:hidden;max-width:794px;margin:0 auto 1rem;box-shadow:0 8px 30px rgba(27,23,48,.18)}
    .rs-view.big{overflow:auto;max-height:80vh}
    .rs-paper{width:794px;-webkit-text-size-adjust:100%;text-size-adjust:100%}
    </style>
    <script>
    (function () {
        var view = document.getElementById('rsView'), paper = view.firstElementChild, bar = document.getElementById('rsZoom'), btn = bar.firstElementChild;
        function fit() {
            var scale = Math.min(1, view.clientWidth / 794), big = view.classList.contains('big');
            bar.hidden = scale >= .75;
            if (bar.hidden) { view.classList.remove('big'); big = false; }
            paper.style.zoom = big ? 1 : scale;
            btn.querySelector('span').textContent = big ? 'Muatkan ke skrin' : 'Besarkan';
            btn.querySelector('i').className = 'bi ' + (big ? 'bi-zoom-out' : 'bi-zoom-in');
        }
        btn.addEventListener('click', function () { view.classList.toggle('big'); fit(); });
        window.addEventListener('resize', fit);
        fit();
    })();
    </script>
    @if($resume->certificates->count())
        @include('resumes._certificates', ['resume' => $resume, 'canManage' => false, 'max' => \App\Models\ResumeCertificate::MAX_PER_RESUME])
    @endif
@else
    <div class="alert alert-light">Pelajar ini belum mengisi resume.</div>
@endif
@endsection
