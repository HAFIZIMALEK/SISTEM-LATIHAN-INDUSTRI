@extends('layouts.app')
@section('title', 'Program')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Program Pengajian</h4>
    <a href="{{ route('admin.programmes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah program</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kod</th><th>Nama</th><th>Koordinator</th><th class="text-center">Pelajar</th><th></th></tr></thead>
            <tbody>
            @forelse($programmes as $p)
                <tr>
                    <td>{{ $p->code }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->coordinators->pluck('name')->join(', ') ?: '-' }}</td>
                    <td class="text-center">{{ $p->students_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.programmes.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.programmes.destroy', $p) }}" class="d-inline"
                              onsubmit="return confirm('Padam program ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada program.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $programmes->links() }}</div>
@endsection
