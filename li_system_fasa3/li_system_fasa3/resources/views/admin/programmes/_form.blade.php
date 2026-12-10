@php
    $p = $programme ?? null;
    $selected = collect(old('coordinator_ids', $p ? $p->coordinators->pluck('id')->all() : []))->map(fn ($v) => (int) $v)->all();
@endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="code">Kod program</label>
        <input type="text" id="code" name="code" value="{{ old('code', $p?->code) }}" required placeholder="cth: CS110"
               class="form-control @error('code') is-invalid @enderror">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label" for="name">Nama program</label>
        <input type="text" id="name" name="name" value="{{ old('name', $p?->name) }}" required
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Koordinator yang menyelia program ini</label>
        @forelse($coordinators as $c)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="coordinator_ids[]" id="coord{{ $c->id }}" value="{{ $c->id }}"
                       @checked(in_array($c->id, $selected, true))>
                <label class="form-check-label" for="coord{{ $c->id }}">{{ $c->name }} <span class="text-muted">({{ $c->email }})</span></label>
            </div>
        @empty
            <div class="text-muted small">Belum ada akaun koordinator. <a href="{{ route('admin.coordinators.create') }}">Tambah koordinator</a> dahulu.</div>
        @endforelse
        @error('coordinator_ids.*') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>
