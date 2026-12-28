@extends('layouts.app')
@section('title', 'Semester LI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Semester Latihan Industri</h4>
    <a href="{{ route('admin.semesters.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah semester</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Semester</th><th>Tarikh latihan</th><th class="text-center">Minggu</th><th class="text-center">Status</th><th class="text-center">Permohonan</th><th></th></tr></thead>
            <tbody>
            @forelse($semesters as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->start_date->format('d/m/Y') }} - {{ $s->end_date->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $s->total_weeks }}</td>
                    <td class="text-center"><span class="badge bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Dibuka' : 'Ditutup' }}</span></td>
                    <td class="text-center">{{ $s->placements_count }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.semesters.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.semesters.destroy', $s) }}" class="d-inline"
                              onsubmit="return confirm('Padam semester ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada semester. Tambah satu supaya pelajar boleh membuat permohonan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $semesters->links() }}</div>
@endsection
