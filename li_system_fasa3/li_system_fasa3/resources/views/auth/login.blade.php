@extends('layouts.app')
@section('title', 'Log Masuk')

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
    <div class="auth-main">
        <div class="auth-box">
            <div class="auth-mobile-brand"><div class="brand"><span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span><span>Sistem LI</span></div></div>
            <h2>Selamat kembali</h2>
            <p class="text-muted mb-4">Log masuk ke akaun Sistem Pengurusan Latihan Industri anda.</p>

            @if(session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Emel</label>
                    <div class="input-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.com"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Kata laluan</label>
                    <div class="input-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata laluan"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary w-100 py-2">Log Masuk <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
            <hr class="my-4">
            <p class="small text-center text-muted mb-0">Pelajar baharu? <a href="{{ route('register') }}" class="fw-semibold">Daftar akaun</a></p>
        </div>
    </div>
</div>
@endsection
