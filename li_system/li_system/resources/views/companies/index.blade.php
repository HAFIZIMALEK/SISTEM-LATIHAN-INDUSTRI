@extends('layouts.app')
@section('title', 'Syarikat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Senarai Syarikat</h4>
    <a href="{{ route('companies.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah syarikat</a>
</div>

<form method="GET" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, industri atau bandar...">
        </div>
        <div class="col-md-3">
            <select name="state" class="form-select">
                <option value="">Semua negeri</option>
                @foreach($states as $s)
                    <option value="{{ $s }}" @selected(request('state') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-secondary flex-fill"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Syarikat</th><th>Industri</th><th>Lokasi</th><th>Hubungan</th><th class="text-center">Pelajar</th><th></th></tr>
            </thead>
            <tbody>
            @forelse($companies as $c)
                <tr>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ $c->industry ?? '-' }}</td>
                    <td>{{ $c->city }}, {{ $c->state }}</td>
                    <td>{{ $c->contact_person }}<div class="small text-muted">{{ $c->contact_phone }}</div></td>
                    <td class="text-center">{{ $c->placements_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('companies.show', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('companies.edit', $c) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('companies.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Padam syarikat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tiada syarikat dijumpai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $companies->links() }}</div>
@endsection
