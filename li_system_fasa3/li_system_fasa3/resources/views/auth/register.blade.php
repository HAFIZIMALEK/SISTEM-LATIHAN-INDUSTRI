@extends('layouts.app')
@section('title', 'Daftar Pelajar')

@section('content')
<div class="auth-wrap">
    <div class="auth-side">
        <div class="brand"><span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span><span>Sistem LI<small>Latihan Industri &middot; IMS566</small></span></div>
        <div style="position:relative;z-index:1">
            <h1>Urus latihan industri anda dengan lebih mudah.</h1>
            <p class="mt-3">Permohonan penempatan, kelulusan koordinator dan logbook mingguan dalam satu sistem.</p>
            <ul class="auth-feats">
                <li><i class="bi bi-file-earmark-text"></i> Borang permohonan digital</li>
                <li><i class="bi bi-patch-check"></i> Kelulusan &amp; pengesahan pantas</li>
                <li><i class="bi bi-journal-text"></i> Logbook mingguan dalam talian</li>
            </ul>
        </div>
        <div class="small" style="color:#cdb6e3;position:relative;z-index:1">&copy; IMS566 Group Project</div>
    </div>
    <div class="auth-main" style="align-items:flex-start;padding-top:3rem;padding-bottom:3rem">
        <div class="auth-box wide">
            <div class="auth-mobile-brand"><div class="brand"><span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span><span>Sistem LI</span></div></div>
            <h2>Pendaftaran Pelajar</h2>
            <p class="text-muted mb-4">Lengkapkan maklumat di bawah untuk mencipta akaun dan memohon penempatan LI.</p>
            <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-3">
                        @php
                            $fields = [
                                ['name', 'Nama penuh', 'text', 12],
                                ['email', 'Emel', 'email', 6],
                                ['student_no', 'No. pelajar', 'text', 6],
                                ['ic_no', 'No. kad pengenalan', 'text', 6],
                                ['phone', 'No. telefon', 'text', 6],
                                ['programme_id', 'Program', 'select', 8],
                                ['semester', 'Semester', 'number', 2],
                                ['cgpa', 'CGPA', 'number', 2],
                            ];
                        @endphp
                        @foreach($fields as [$f, $label, $type, $col])
                            <div class="col-md-{{ $col }}">
                                <label class="form-label" for="{{ $f }}">{{ $label }}</label>
                                @if($type === 'select')
                                    <select id="{{ $f }}" name="{{ $f }}" class="form-select @error($f) is-invalid @enderror" required>
                                        <option value="">-- Pilih program --</option>
                                        @foreach($programmes as $prog)
                                            <option value="{{ $prog->id }}" @selected(old($f) == $prog->id)>{{ $prog->label }}</option>
                                        @endforeach
                                    </select>
                                @else
                                <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f) }}"
                                       @if($f === 'cgpa') step="0.01" min="0" max="4" @endif
                                       class="form-control @error($f) is-invalid @enderror"
                                       @if($f !== 'cgpa') required @endif>
                                @endif
                                @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endforeach
                        <div class="col-12">
                            <label class="form-label" for="address">Alamat</label>
                            <textarea id="address" name="address" rows="2"
                                      class="form-control @error('address') is-invalid @enderror">{{ old('address') }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">Kata laluan</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Sahkan kata laluan</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top d-flex justify-content-between">
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button class="btn btn-primary px-4">Daftar akaun</button>
                    </div>
                </form>
        </div>
    </div>
</div>
@endsection
