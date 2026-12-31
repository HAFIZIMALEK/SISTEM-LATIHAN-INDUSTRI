@php $s = $semester ?? null; @endphp
<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label" for="name">Nama semester</label>
        <input type="text" id="name" name="name" value="{{ old('name', $s?->name) }}" required placeholder="cth: Mac - Ogos 2027"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="start_date">Tarikh mula latihan</label>
        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $s?->start_date?->format('Y-m-d')) }}" required
               class="form-control @error('start_date') is-invalid @enderror">
        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="end_date">Tarikh tamat latihan</label>
        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $s?->end_date?->format('Y-m-d')) }}" required
               class="form-control @error('end_date') is-invalid @enderror">
        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $s?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Dibuka untuk pilihan pelajar</label>
        </div>
    </div>
</div>
