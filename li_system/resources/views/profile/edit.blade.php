@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="dash-head">
    <div><h1>Profil saya</h1><p>Kemaskini maklumat peribadi dan gambar profil anda.</p></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="glass">
            @csrf @method('PUT')
            <h3 class="panel-title mb-3">Maklumat peribadi</h3>

            <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
                <div class="profile-pfp" id="pfpBox">
                    @if($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="Gambar profil" id="pfpImg">
                    @else
                        <span id="pfpInitial">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <label class="btn btn-sm btn-outline-primary rounded-pill px-3 mb-1" for="avatar"><i class="bi bi-camera me-1"></i> Tukar gambar</label>
                    <input type="file" id="avatar" name="avatar" accept="image/png,image/jpeg,image/webp" class="d-none">
                    @if($user->avatar_path)
                        <div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="rmAvatar"><label class="form-check-label small" for="rmAvatar">Buang gambar semasa</label></div>
                    @endif
                    <div class="form-text">JPG, PNG atau WebP, maksimum 2MB. Gambar dipangkas kepada segi empat sama.</div>
                    @error('avatar') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Nama penuh</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Emel (untuk log masuk)</label>
                    <input type="email" id="email" value="{{ $user->email }}" disabled class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">No. telefon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone ?? $user->student?->phone) }}" maxlength="{{ $user->student ? 20 : 30 }}" @required($user->isStudent() && $user->student) class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @if($user->isStudent() && $user->student)
                    <div class="col-md-6">
                        <label class="form-label">No. pelajar</label>
                        <input type="text" value="{{ $user->student->student_no }}" disabled class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Alamat</label>
                        <textarea id="address" name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->student->address) }}</textarea>
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endif
                <div class="col-12">
                    <label class="form-label" for="bio">Tentang saya</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="500" class="form-control @error('bio') is-invalid @enderror" placeholder="Ringkasan ringkas tentang diri anda">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mt-3"><button class="btn btn-primary rounded-pill px-4">Simpan profil</button></div>
        </form>
    </div>

    <div class="col-lg-4">
        <form method="POST" action="{{ route('profile.password') }}" class="glass">
            @csrf @method('PUT')
            <h3 class="panel-title mb-3">Tukar kata laluan</h3>
            <div class="mb-3">
                <label class="form-label" for="current_password">Kata laluan semasa</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="form-control @error('current_password') is-invalid @enderror">
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata laluan baharu</label>
                <input type="password" id="password" name="password" required autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Sekurang-kurangnya 8 aksara.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Sahkan kata laluan</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="form-control">
            </div>
            <button class="btn btn-outline-primary rounded-pill px-4">Tukar kata laluan</button>
        </form>
        @if($user->isStudent())
            <div class="glass mt-3">
                <h3 class="panel-title mb-1">E-Resume &amp; sijil</h3>
                <p class="panel-sub">Lengkapkan resume, lampirkan sijil dan muat turun PDF.</p>
                <a href="{{ route('resume.edit') }}" class="btn-pill ghost"><i class="bi bi-file-earmark-person"></i> Buka resume</a>
            </div>
        @endif
    </div>
</div>

<script>
document.getElementById('avatar')?.addEventListener('change', function () {
    var f = this.files[0]; if (!f) return;
    var box = document.getElementById('pfpBox'), url = URL.createObjectURL(f);
    box.innerHTML = '<img src="' + url + '" alt="Pratonton">';
});
</script>
@endsection
