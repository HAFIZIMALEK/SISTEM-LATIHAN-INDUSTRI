@extends('layouts.app')
@section('title', 'Penempatan LI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">{{ auth()->user()->isStaff() ? 'Semua Permohonan Penempatan LI' : 'Permohonan LI Saya' }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('placements.export', request()->query()) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Eksport PDF</a>
        @unless(auth()->user()->isStaff())
            @can('create', \App\Models\Placement::class)
                <a href="{{ route('placements.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Permohonan baharu</a>
            @else
                <a href="{{ route('resume.edit') }}" class="btn btn-secondary disabled-look" title="Lengkapkan resume (100%) untuk membuat permohonan"><i class="bi bi-lock-fill"></i> Permohonan baharu</a>
            @endcan
        @endunless
    </div>
</div>

<form method="GET" class="card card-body mb-3">
    @if(is_string(request('sort')))<input type="hidden" name="sort" value="{{ request('sort') }}"><input type="hidden" name="dir" value="{{ request('dir') === 'desc' ? 'desc' : 'asc' }}">@endif
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="{{ auth()->user()->isStaff() ? 'Cari pelajar, no. pelajar, syarikat atau jawatan...' : 'Cari syarikat atau jawatan...' }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $v => $l)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-secondary flex-fill"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('placements.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    @if(auth()->user()->isStaff()) <th @if(request('sort') === 'pelajar') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'pelajar', 'label' => 'Pelajar'])</th> @endif
                    <th @if(request('sort') === 'syarikat') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'syarikat', 'label' => 'Syarikat'])</th><th @if(request('sort') === 'jawatan') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'jawatan', 'label' => 'Jawatan'])</th><th @if(request('sort') === 'tempoh') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'tempoh', 'label' => 'Tempoh'])</th>@if(auth()->user()->isAdmin())<th>Koordinator</th>@endif<th @if(request('sort') === 'status') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'status', 'label' => 'Status'])</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($placements as $p)
                <tr>
                    @if(auth()->user()->isStaff())
                        <td>{{ $p->student->user->name }}<div class="small text-muted">{{ $p->student->student_no }}</div></td>
                    @endif
                    <td>{{ $p->company->name }}</td>
                    <td>{{ $p->job_title }}</td>
                    <td class="text-nowrap">{{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</td>
                    @if(auth()->user()->isAdmin())<td>{{ $p->coordinator?->name ?? 'Belum ditetapkan' }}</td>@endif
                    <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                        @if(! auth()->user()->isStaff() && $p->status === 'pending')
                            <a href="{{ route('placements.edit', $p) }}" class="btn btn-sm btn-outline-secondary" title="Kemaskini"><i class="bi bi-pencil"></i></a>
                        @endif
                        @if(auth()->user()->isStaff() || $p->status === 'pending')
                            <form method="POST" action="{{ route('placements.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Padam permohonan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Padam"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tiada permohonan dijumpai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $placements->links() }}</div>
@endsection
