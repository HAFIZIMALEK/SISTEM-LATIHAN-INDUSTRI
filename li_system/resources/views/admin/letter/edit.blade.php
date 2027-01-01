@extends('layouts.app')
@section('title', 'Tetapan Surat')

@section('content')
@php
    $field = function ($name, $label, $type = 'text', $help = null, $required = false) use ($s) {
        $value = old($name, $s->{$name});
        return compact('name', 'label', 'type', 'help', 'required', 'value');
    };
@endphp
<div class="dash-head">
    <div><h1>Tetapan surat permohonan</h1><p>Ubah letterhead dan tandatangan. Format surat (nombor rujukan, perenggan, maklumat pelajar) kekal mengikut templat UiTM.</p></div>
    <div class="dash-actions">
        <a href="{{ route('letter-text.edit') }}" class="btn-pill ghost"><i class="bi bi-pencil-square"></i> Ubah ayat surat</a>
        <a href="{{ route('admin.letter.preview') }}" target="_blank" class="btn-pill ghost"><i class="bi bi-eye"></i> Pratonton surat (PDF)</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.letter.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-6">
            <section class="glass h-100">
                <h3 class="panel-title mb-1">Letterhead</h3>
                <p class="panel-sub">Teks di bahagian atas surat. Atau muat naik imej letterhead penuh.</p>
                <div class="row g-3">
                    @foreach([
                        $field('institution_name', 'Nama institusi', 'text', null, true),
                        $field('faculty_name', 'Fakulti / akademi'),
                        $field('phone', 'Telefon'), $field('fax', 'Faks'), $field('website', 'Laman web'),
                    ] as $f)
                        <div class="col-12 {{ in_array($f['name'], ['phone', 'fax']) ? 'col-md-6' : '' }}">
                            <label class="form-label" for="{{ $f['name'] }}">{{ $f['label'] }}</label>
                            <input type="text" id="{{ $f['name'] }}" name="{{ $f['name'] }}" value="{{ $f['value'] }}" @required($f['required']) class="form-control @error($f['name']) is-invalid @enderror">
                            @error($f['name']) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $s->address) }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @foreach([['logo', 'Logo (kecil, di sebelah teks)', $s->logo_path], ['banner', 'Imej letterhead penuh (pilihan, menggantikan teks di atas)', $s->banner_path]] as [$key, $label, $has])
                        <div class="col-12">
                            <label class="form-label" for="{{ $key }}">{{ $label }}</label>
                            @if($has)<div class="mb-2"><img src="{{ route('admin.letter.image', $key) }}?v={{ substr(md5($has), 0, 6) }}" alt="" class="letter-thumb"></div>@endif
                            <input type="file" id="{{ $key }}" name="{{ $key }}" accept="image/png,image/jpeg,image/webp" class="form-control @error($key) is-invalid @enderror">
                            @error($key) <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if($has)<div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_{{ $key }}" value="1" id="rm_{{ $key }}"><label class="form-check-label small" for="rm_{{ $key }}">Buang imej semasa</label></div>@endif
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-lg-6 d-grid gap-4 align-content-start">
            <section class="glass">
                <h3 class="panel-title mb-1">Kandungan surat</h3>
                <p class="panel-sub">Rujukan: <code>{awalan}/{tahun}/{ID}</code>. Pegawai dihubungi menggunakan koordinator yang dipilih pelajar (jika ada telefon pada profilnya), jika tidak nilai di bawah.</p>
                <div class="row g-3">
                    @foreach([$field('ref_prefix', 'Awalan no. rujukan', 'text', null, true), $field('course_code', 'Kod kursus LI', 'text', null, true), $field('contact_name', 'Pegawai dihubungi (lalai)'), $field('contact_phone', 'Telefon pegawai'), $field('contact_email', 'Emel pegawai', 'email')] as $f)
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $f['name'] }}">{{ $f['label'] }}</label>
                            <input type="{{ $f['type'] }}" id="{{ $f['name'] }}" name="{{ $f['name'] }}" value="{{ $f['value'] }}" @required($f['required']) class="form-control @error($f['name']) is-invalid @enderror">
                            @error($f['name']) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="glass">
                <h3 class="panel-title mb-1">Tandatangan</h3>
                <p class="panel-sub">Penandatangan di bawah "Yang benar,".</p>
                <div class="row g-3">
                    @foreach([$field('signatory_name', 'Nama penandatangan', 'text', null, true), $field('signatory_title', 'Jawatan'), $field('closing_note', 'Nota di bawah tandatangan'), $field('tagline', 'Slogan di kaki surat')] as $f)
                        <div class="col-12">
                            <label class="form-label" for="{{ $f['name'] }}">{{ $f['label'] }}</label>
                            <input type="text" id="{{ $f['name'] }}" name="{{ $f['name'] }}" value="{{ $f['value'] }}" @required($f['required']) class="form-control @error($f['name']) is-invalid @enderror">
                            @error($f['name']) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label" for="signature">Imej tandatangan (PNG lutsinar paling elok)</label>
                        @if($s->signature_path)<div class="mb-2"><img src="{{ route('admin.letter.image', 'signature') }}?v={{ substr(md5($s->signature_path), 0, 6) }}" alt="" class="letter-thumb"></div>@endif
                        <input type="file" id="signature" name="signature" accept="image/png,image/jpeg,image/webp" class="form-control @error('signature') is-invalid @enderror">
                        @error('signature') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if($s->signature_path)<div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_signature" value="1" id="rm_signature"><label class="form-check-label small" for="rm_signature">Buang tandatangan semasa</label></div>@endif
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary rounded-pill px-4">Simpan tetapan</button></div>
</form>
@endsection
