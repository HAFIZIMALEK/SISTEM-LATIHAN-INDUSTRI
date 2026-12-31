@php $a = $announcement ?? null; @endphp
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="title">Tajuk</label>
        <input type="text" id="title" name="title" value="{{ old('title', $a?->title) }}" required maxlength="150" class="form-control @error('title') is-invalid @enderror" placeholder="cth. Tech Nusantara membuka 5 kekosongan LI">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="company_id">Syarikat (pilihan)</label>
        <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror">
            <option value="">-- Pengumuman umum --</option>
            @foreach($companies as $c)
                <option value="{{ $c->id }}" @selected(old('company_id', $a?->company_id) == $c->id)>{{ $c->name }} ({{ $c->city }})</option>
            @endforeach
        </select>
        @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Jika dipilih, pelajar boleh terus memohon di syarikat ini.</div>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="slots">Bil. kekosongan</label>
        <input type="number" min="1" max="500" id="slots" name="slots" value="{{ old('slots', $a?->slots) }}" class="form-control @error('slots') is-invalid @enderror">
        @error('slots') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="closing_date">Tarikh tutup</label>
        <input type="date" id="closing_date" name="closing_date" value="{{ old('closing_date', $a?->closing_date?->format('Y-m-d')) }}" class="form-control @error('closing_date') is-invalid @enderror">
        @error('closing_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="body">Butiran</label>
        <textarea id="body" name="body" rows="5" required maxlength="3000" class="form-control @error('body') is-invalid @enderror" placeholder="Skop tugas, syarat, elaun, cara memohon...">{{ old('body', $a?->body) }}</textarea>
        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="is_pinned" @checked(old('is_pinned', $a?->is_pinned))><label class="form-check-label" for="is_pinned">Sematkan di bahagian atas</label></div>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary rounded-pill px-4">Terbitkan</button>
    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
</div>
