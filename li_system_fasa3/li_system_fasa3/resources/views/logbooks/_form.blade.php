@php $l = $logbook ?? null; @endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="week_no">Minggu ke-</label>
        <input type="number" min="1" max="{{ $placement->total_weeks }}" id="week_no" name="week_no"
               value="{{ old('week_no', $l?->week_no ?? $nextWeek ?? 1) }}" required
               class="form-control @error('week_no') is-invalid @enderror">
        @error('week_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Maksimum {{ $placement->total_weeks }} minggu.</div>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="week_start">Tarikh mula minggu</label>
        <input type="date" id="week_start" name="week_start" value="{{ old('week_start', $l?->week_start?->format('Y-m-d')) }}" required
               class="form-control @error('week_start') is-invalid @enderror">
        @error('week_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="week_end">Tarikh akhir minggu</label>
        <input type="date" id="week_end" name="week_end" value="{{ old('week_end', $l?->week_end?->format('Y-m-d')) }}" required
               class="form-control @error('week_end') is-invalid @enderror">
        @error('week_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="activities">Aktiviti / tugasan minggu ini</label>
        <textarea id="activities" name="activities" rows="5" required
                  class="form-control @error('activities') is-invalid @enderror">{{ old('activities', $l?->activities) }}</textarea>
        @error('activities') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="learning_outcome">Pengalaman / ilmu yang diperoleh</label>
        <textarea id="learning_outcome" name="learning_outcome" rows="3"
                  class="form-control @error('learning_outcome') is-invalid @enderror">{{ old('learning_outcome', $l?->learning_outcome) }}</textarea>
        @error('learning_outcome') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
