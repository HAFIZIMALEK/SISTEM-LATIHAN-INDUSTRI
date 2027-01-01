@extends('layouts.app')
@section('title', 'Pelajar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Senarai Pelajar</h4>
    <a href="{{ route('students.import') }}" class="btn btn-primary"><i class="bi bi-upload"></i> Import akaun pelajar</a>
</div>

<form method="GET" class="card card-body mb-3">
    @if(is_string(request('sort')))<input type="hidden" name="sort" value="{{ request('sort') }}"><input type="hidden" name="dir" value="{{ request('dir') === 'desc' ? 'desc' : 'asc' }}">@endif
    <div class="row g-2">
        <div class="col-md-9">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, no. pelajar atau program...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-secondary flex-fill"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th @if(request('sort') === 'nama') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'nama', 'label' => 'Nama'])</th><th @if(request('sort') === 'no') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'no', 'label' => 'No. pelajar'])</th><th @if(request('sort') === 'program') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'program', 'label' => 'Program'])</th><th @if(request('sort') === 'sem') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'sem', 'label' => 'Sem'])</th>@if(auth()->user()->isAdmin())<th>Koordinator</th>@endif<th class="text-center" @if(request('sort') === 'permohonan') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'permohonan', 'label' => 'Permohonan'])</th><th></th></tr></thead>
            <tbody>
            @forelse($students as $s)
                <tr>
                    <td>{{ $s->user->name }}<div class="small text-muted">{{ $s->user->email }}</div></td>
                    <td>{{ $s->student_no }}</td>
                    <td>{{ $s->programme }}</td>
                    <td>{{ $s->semester }}</td>
                    @if(auth()->user()->isAdmin())<td>{{ $s->currentCoordinator()?->name ?? 'Belum ditetapkan' }}</td>@endif
                    <td class="text-center">{{ $s->placements_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <form method="POST" action="{{ route('students.destroy', $s) }}" class="d-inline"
                              onsubmit="return confirm('Padam pelajar ini beserta semua permohonan & logbook?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tiada pelajar dijumpai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $students->links() }}</div>
@endsection
