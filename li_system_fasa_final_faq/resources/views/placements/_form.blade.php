@php $p = $placement ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="company_id">Syarikat</label>
        <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
            <option value="">-- Pilih syarikat --</option>
            @foreach($companies as $c)
                <option value="{{ $c->id }}" @selected(old('company_id', $p?->company_id ?? request('company_id')) == $c->id)>{{ $c->name }} ({{ $c->city }})</option>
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
        <label class="form-label" for="semester_id">Semester latihan</label>
        <select id="semester_id" name="semester_id" class="form-select @error('semester_id') is-invalid @enderror" required>
            <option value="">-- Pilih semester --</option>
            @foreach($semesters as $s)
                <option value="{{ $s->id }}" @selected(old('semester_id', $p?->semester_id) == $s->id)>{{ $s->label }}</option>
            @endforeach
        </select>
        @error('semester_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Tarikh mula dan tamat latihan ditetapkan oleh admin mengikut semester.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="coordinator_id">Koordinator LI</label>
        <select id="coordinator_id" name="coordinator_id" class="form-select @error('coordinator_id') is-invalid @enderror" required>
            <option value="">-- Pilih koordinator --</option>
            @foreach($coordinators as $c)
                <option value="{{ $c->id }}" @selected(old('coordinator_id', $p?->coordinator_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('coordinator_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if($coordinators->isEmpty())
            <div class="form-text text-danger">Tiada koordinator ditetapkan untuk program anda. Sila hubungi admin.</div>
        @endif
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
