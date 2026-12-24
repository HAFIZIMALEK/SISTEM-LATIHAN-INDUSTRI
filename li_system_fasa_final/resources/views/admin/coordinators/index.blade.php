
@extends('layouts.app')
@section('title', 'Koordinator LI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Akaun Koordinator LI</h4>

    <a href="{{ route('admin.coordinators.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah koordinator
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Emel</th>
                    <th>Dicipta</th>
                    <th class="text-center">Tindakan</th>
                </tr>
            </thead>

            <tbody>
            @forelse($coordinators as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->created_at?->format('d/m/Y') }}</td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">

                            {{-- Edit button --}}
                            <a href="{{ route('admin.coordinators.edit', $c) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Edit coordinator">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            {{-- Delete button --}}
                            <form action="{{ route('admin.coordinators.destroy', $c) }}"
                                  method="POST"
                                  onsubmit="return confirm('Adakah anda pasti mahu memadam akaun koordinator {{ $c->name }}? Tindakan ini tidak boleh dibatalkan.');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete coordinator">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada koordinator.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $coordinators->links() }}
</div>
@endsection
