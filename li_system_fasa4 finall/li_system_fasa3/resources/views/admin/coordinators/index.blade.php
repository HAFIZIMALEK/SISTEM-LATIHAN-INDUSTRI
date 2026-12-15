@extends('layouts.app')
@section('title', 'Koordinator LI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Akaun Koordinator LI</h4>
    <a href="{{ route('admin.coordinators.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah koordinator</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama</th><th>Emel</th><th>Dicipta</th></tr></thead>
            <tbody>
            @forelse($coordinators as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->created_at?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada koordinator.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $coordinators->links() }}</div>
@endsection
