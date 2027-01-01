@extends('layouts.app')
@section('title', 'Syarikat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Senarai Syarikat</h4>
    <a href="{{ route('companies.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah syarikat</a>
</div>

<form method="GET" class="card card-body mb-3">
    @if(is_string(request('sort')))<input type="hidden" name="sort" value="{{ request('sort') }}"><input type="hidden" name="dir" value="{{ request('dir') === 'desc' ? 'desc' : 'asc' }}">@endif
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

<div class="d-md-none d-flex gap-3 flex-wrap mb-2 small">
    <strong>Susun:</strong>
    @include('partials.sort', ['key' => 'nama', 'label' => 'Nama'])
    @include('partials.sort', ['key' => 'industri', 'label' => 'Industri'])
    @include('partials.sort', ['key' => 'lokasi', 'label' => 'Lokasi'])
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 co-list">
            <thead>
                <tr><th @if(request('sort') === 'nama') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'nama', 'label' => 'Syarikat'])</th><th @if(request('sort') === 'industri') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'industri', 'label' => 'Industri'])</th><th @if(request('sort') === 'lokasi') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'lokasi', 'label' => 'Lokasi'])</th><th>Hubungan</th><th class="text-center" @if(request('sort') === 'pelajar') aria-sort="{{ request('dir') === 'desc' ? 'descending' : 'ascending' }}" @endif>@include('partials.sort', ['key' => 'pelajar', 'label' => 'Pelajar'])</th><th></th></tr>
            </thead>
            <tbody>
            @forelse($companies as $c)
                <tr>
                    <td class="co-name"><a class="co-link" href="{{ route('companies.show', $c) }}">{{ $c->name }}</a></td>
                    <td class="co-info">{{ $c->industry ?? '-' }}</td>
                    <td class="co-info">{{ $c->city === $c->state ? $c->city : $c->city.', '.$c->state }}</td>
                    <td class="co-extra">{{ $c->contact_person }}<div class="small text-muted">{{ $c->contact_phone }}</div></td>
                    <td class="text-center co-extra">{{ $c->placements_count }}</td>
                    <td class="text-end text-nowrap co-act">
                        <a href="{{ route('companies.show', $c) }}" class="btn btn-sm btn-outline-primary co-view" title="Lihat" aria-label="Lihat {{ $c->name }}"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->isStaff())
                            <a href="{{ route('companies.edit', $c) }}" class="btn btn-sm btn-outline-secondary" title="Kemaskini" aria-label="Kemaskini {{ $c->name }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('companies.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Padam syarikat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Padam" aria-label="Padam {{ $c->name }}"><i class="bi bi-trash"></i></button>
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

<style>
.co-name a{color:inherit;font-weight:700}
/* Telefon: senarai padat dua baris. Tekan baris untuk buka maklumat syarikat. */
@media (max-width:767.98px){
    .co-list,.co-list tbody{display:block}
    .co-list thead,.co-list .co-extra,.co-list .co-act .co-view{display:none}
    .co-list tbody tr{display:block;position:relative;padding:.8rem 2.6rem .8rem 1rem;border-bottom:1px solid var(--line)}
    .co-list tbody tr:last-child{border-bottom:0}
    .co-list td{border:0;padding:0;background:none;box-shadow:none}
    .co-list .co-name{display:block;margin-bottom:.15rem}
    .co-list .co-name a::after{content:'';position:absolute;inset:0}
    .co-list .co-info{display:inline-block;max-width:100%;font-size:.86rem;color:var(--ink-3);overflow-wrap:anywhere}
    .co-list .co-info:has(+ .co-info)::after{content:'\00B7';margin:0 .4rem}
    .co-list .co-act{position:absolute;right:1rem;top:50%;transform:translateY(-50%);display:flex;gap:.5rem;z-index:1}
    .co-list td[colspan]{display:block;padding:1.5rem 0}
    @if(auth()->user()->isStaff())
    .co-list tbody tr{padding-right:7.2rem}
    .co-list .co-act .btn:not(.co-view){width:42px;height:42px;display:grid;place-items:center;padding:0}
    @else
    .co-list tbody tr:has(.co-name)::after{content:'\F285';font-family:bootstrap-icons;position:absolute;right:1rem;top:50%;transform:translateY(-50%);color:var(--ink-3);font-size:.85rem}
    @endif
}
</style>
@endsection
