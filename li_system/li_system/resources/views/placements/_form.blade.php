@php $p = $placement ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="company_id">Syarikat</label>
        <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
            <option value="">-- Pilih syarikat --</option>
            @foreach($companies as $c)
                <option value="{{ $c->id }}" @selected(old('company_id', $p?->company_id) == $c->id)>{{ $c->name }} ({{ $c->city }})</option>
            @endforeach
        </select>
        @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Syarikat tiada dalam senarai? <a href="{{ route('companies.create') }}" target="_blank">Tambah syarikat baharu</a>, kemudian muat semula halaman ini.</div>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="department">Jabatan</label>
        <input type="text" id="department" name="department" value="{{ old('department', $p?->department) }}"
               class="form-control @error('department') is-invalid @enderror">
        @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="job_title">Jawatan / Tajuk latihan</label>
        <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $p?->job_title) }}" required
               class="form-control @error('job_title') is-invalid @enderror">
        @error('job_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="allowance">Elaun bulanan (RM)</label>
        <input type="number" step="0.01" min="0" id="allowance" name="allowance" value="{{ old('allowance', $p?->allowance) }}"
               class="form-control @error('allowance') is-invalid @enderror">
        @error('allowance') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="job_scope">Skop tugas</label>
        <textarea id="job_scope" name="job_scope" rows="3" required
                  class="form-control @error('job_scope') is-invalid @enderror">{{ old('job_scope', $p?->job_scope) }}</textarea>
        @error('job_scope') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="start_date">Tarikh mula</label>
        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $p?->start_date?->format('Y-m-d')) }}" required
               class="form-control @error('start_date') is-invalid @enderror">
        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="end_date">Tarikh tamat</label>
        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $p?->end_date?->format('Y-m-d')) }}" required
               class="form-control @error('end_date') is-invalid @enderror">
        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12"><hr class="my-1"><strong>Penyelia industri</strong></div>
    <div class="col-md-4">
        <label class="form-label" for="supervisor_name">Nama</label>
        <input type="text" id="supervisor_name" name="supervisor_name" value="{{ old('supervisor_name', $p?->supervisor_name) }}" required
               class="form-control @error('supervisor_name') is-invalid @enderror">
        @error('supervisor_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="supervisor_email">Emel</label>
        <input type="email" id="supervisor_email" name="supervisor_email" value="{{ old('supervisor_email', $p?->supervisor_email) }}" required
               class="form-control @error('supervisor_email') is-invalid @enderror">
        @error('supervisor_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="supervisor_phone">Telefon</label>
        <input type="text" id="supervisor_phone" name="supervisor_phone" value="{{ old('supervisor_phone', $p?->supervisor_phone) }}" required
               class="form-control @error('supervisor_phone') is-invalid @enderror">
        @error('supervisor_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
