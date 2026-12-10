@extends('layouts.app')
@section('title', 'Resume Saya')

@section('content')
@php
    $c = $resume->contact;
    $sections = [
        'educations' => ['title' => 'Education (Pendidikan)', 'icon' => 'bi-mortarboard-fill', 'add' => 'Tambah pendidikan', 'fields' => [
            ['name' => 'institution', 'label' => 'Institusi', 'col' => 5, 'ph' => 'cth: Universiti Teknologi MARA'],
            ['name' => 'qualification', 'label' => 'Kelayakan / bidang', 'col' => 4, 'ph' => 'cth: Diploma in Information Management'],
            ['name' => 'start_year', 'label' => 'Mula', 'col' => 1, 'type' => 'number', 'ph' => '2023'],
            ['name' => 'end_year', 'label' => 'Tamat', 'col' => 1, 'type' => 'number', 'ph' => 'Kosong = kini'],
        ]],
        'experiences' => ['title' => 'Experience (Pengalaman)', 'icon' => 'bi-briefcase-fill', 'add' => 'Tambah pengalaman', 'fields' => [
            ['name' => 'position', 'label' => 'Jawatan', 'col' => 4, 'ph' => 'cth: Marketing Manager'],
            ['name' => 'company', 'label' => 'Syarikat', 'col' => 4, 'ph' => 'cth: Tech Nusantara'],
            ['name' => 'start_year', 'label' => 'Mula', 'col' => 1, 'type' => 'number', 'ph' => '2022'],
            ['name' => 'end_year', 'label' => 'Tamat', 'col' => 1, 'type' => 'number', 'ph' => 'Kosong = kini'],
            ['name' => 'description', 'label' => 'Penerangan ringkas', 'col' => 12, 'type' => 'textarea', 'max' => 300],
        ]],
        'projects' => ['title' => 'Projects (Projek)', 'icon' => 'bi-kanban-fill', 'add' => 'Tambah projek', 'fields' => [
            ['name' => 'title', 'label' => 'Tajuk projek', 'col' => 7, 'ph' => 'cth: Sistem Inventori Kedai Buku'],
            ['name' => 'year', 'label' => 'Tahun', 'col' => 2, 'type' => 'number', 'ph' => '2025'],
            ['name' => 'description', 'label' => 'Penerangan ringkas', 'col' => 12, 'type' => 'textarea', 'max' => 300],
        ]],
        'skills' => ['title' => 'Skills (Kemahiran)', 'icon' => 'bi-stars', 'add' => 'Tambah kemahiran', 'fields' => [
            ['name' => 'name', 'label' => 'Kemahiran', 'col' => 8, 'ph' => 'cth: Communication'],
        ]],
        'languages' => ['title' => 'Language (Bahasa)', 'icon' => 'bi-translate', 'add' => 'Tambah bahasa', 'fields' => [
            ['name' => 'name', 'label' => 'Bahasa', 'col' => 5, 'ph' => 'cth: English'],
            ['name' => 'level', 'label' => 'Tahap (pilihan)', 'col' => 4, 'ph' => 'cth: Fluent'],
        ]],
        'references' => ['title' => 'References (Rujukan)', 'icon' => 'bi-person-lines-fill', 'add' => 'Tambah rujukan', 'fields' => [
            ['name' => 'name', 'label' => 'Nama', 'col' => 4],
            ['name' => 'position', 'label' => 'Jawatan', 'col' => 4],
            ['name' => 'company', 'label' => 'Syarikat / institusi', 'col' => 4],
            ['name' => 'phone', 'label' => 'Telefon', 'col' => 4],
            ['name' => 'email', 'label' => 'Emel', 'type' => 'email', 'col' => 4],
        ]],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Resume Saya</h4>
        <span class="text-muted">Isi maklumat di bawah. Resume dijana automatik mengikut templat.</span>
    </div>
    @if($resume->exists)
        <div class="d-flex gap-2">
            <a href="{{ route('resume.preview') }}" class="btn btn-outline-secondary"><i class="bi bi-eye"></i> Pratonton</a>
            <a href="{{ route('resume.pdf') }}" class="btn btn-outline-primary"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
        </div>
    @endif
</div>

@include('resumes._progress', ['progress' => $progress])

@if($errors->any())
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Sila semak ruangan bertanda merah di bawah.</div>
@endif

<form method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')

    {{-- Profil --}}
    <div class="card mb-3">
        <div class="card-header"><strong><i class="bi bi-person-fill me-2"></i>Profil</strong></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3 text-center">
                    @if($resume->hasPhoto())
                        <img src="{{ $resume->photoDataUri() }}" alt="Gambar" class="rounded-circle mb-2" style="width:110px;height:110px;object-fit:cover;border:3px solid var(--brand-100)">
                        <div class="form-check d-inline-block text-start">
                            <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="remove_photo">
                            <label class="form-check-label small" for="remove_photo">Buang gambar</label>
                        </div>
                    @else
                        <div class="rounded-circle mx-auto mb-2 d-grid" style="width:110px;height:110px;background:var(--brand-50);color:var(--brand-500);place-items:center;font-size:2.4rem"><i class="bi bi-person"></i></div>
                    @endif
                </div>
                <div class="col-md-9">
                    <label class="form-label" for="photo">Gambar profil</label>
                    <input type="file" id="photo" name="photo" accept="image/png,image/jpeg" class="form-control @error('photo') is-invalid @enderror">
                    @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">JPG/PNG, maksimum 2MB. Akan dipotong menjadi petak/bulat.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" value="{{ $student->user->name }}" disabled>
                    <div class="form-text">Diambil daripada akaun anda.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="headline">Jawatan / tajuk resume</label>
                    <input type="text" id="headline" name="headline" maxlength="100" value="{{ old('headline', $resume->headline) }}" placeholder="cth: Sales Representative"
                           class="form-control @error('headline') is-invalid @enderror">
                    @error('headline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="about">About Me</label>
                    <textarea id="about" name="about" rows="4" maxlength="800" class="form-control @error('about') is-invalid @enderror"
                              placeholder="Perkenalkan diri anda dalam beberapa ayat.">{{ old('about', $resume->about) }}</textarea>
                    @error('about') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Contact --}}
    <div class="card mb-3">
        <div class="card-header"><strong><i class="bi bi-telephone-fill me-2"></i>Contact (Hubungan)</strong></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="phone">Telefon</label>
                    <input type="text" id="phone" name="phone" maxlength="20" value="{{ old('phone', $c?->phone ?? $student->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="email">Emel</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $c?->email ?? $student->user->email) }}" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="address">Alamat</label>
                    <input type="text" id="address" name="address" maxlength="255" value="{{ old('address', $c?->address ?? $student->address) }}" class="form-control @error('address') is-invalid @enderror">
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Bahagian berbilang rekod --}}
    @foreach($sections as $key => $sec)
        @php
            // old() ada selepas gagal validasi; jika tidak guna data pangkalan data
            $rows = old($key, $resume->exists ? $resume->{$key}->map->only(collect($sec['fields'])->pluck('name')->all())->all() : []);
            $rows = is_array($rows) ? array_values($rows) : [];
            $max = $limits[$key];
        @endphp
        <div class="card mb-3" data-section="{{ $key }}" data-max="{{ $max }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="bi {{ $sec['icon'] }} me-2"></i>{{ $sec['title'] }} <span class="text-muted fw-normal small">&middot; maks {{ $max }}</span></strong>
                <button type="button" class="btn btn-sm btn-outline-primary" data-add><i class="bi bi-plus-lg"></i> {{ $sec['add'] }}</button>
            </div>
            <div class="card-body">
                @error($key) <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                <div data-rows>
                    @foreach($rows as $i => $row)
                        @include('resumes._row', ['section' => $key, 'index' => $i, 'fields' => $sec['fields'], 'values' => $row])
                    @endforeach
                </div>
                <div class="text-muted small" data-empty @if(count($rows)) hidden @endif>Belum ada rekod. Klik "{{ $sec['add'] }}".</div>
                <template data-template>
                    @include('resumes._row', ['section' => $key, 'index' => '__i__', 'fields' => $sec['fields'], 'values' => []])
                </template>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Batal</a>
        <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan resume</button>
    </div>
</form>

@include('resumes._certificates', ['resume' => $resume, 'canManage' => true, 'max' => \App\Models\ResumeCertificate::MAX_PER_RESUME])

<script>
document.querySelectorAll('[data-section]').forEach(function (sec) {
    var rows = sec.querySelector('[data-rows]'), empty = sec.querySelector('[data-empty]');
    var tpl = sec.querySelector('[data-template]'), addBtn = sec.querySelector('[data-add]');
    var max = parseInt(sec.dataset.max, 10), counter = rows.children.length + 100;

    function refresh() {
        var n = rows.children.length;
        empty.hidden = n > 0;
        addBtn.disabled = n >= max;
    }
    addBtn.addEventListener('click', function () {
        if (rows.children.length >= max) return;
        var html = tpl.innerHTML.replace(/__i__/g, counter++);
        rows.insertAdjacentHTML('beforeend', html);
        var first = rows.lastElementChild.querySelector('input,textarea');
        if (first) first.focus();
        refresh();
    });
    rows.addEventListener('click', function (e) {
        var b = e.target.closest('[data-remove]');
        if (b) { b.closest('[data-row]').remove(); refresh(); }
    });
    refresh();
});
</script>
@endsection
