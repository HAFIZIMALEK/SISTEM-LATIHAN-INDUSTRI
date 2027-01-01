<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tetapkan kata laluan - Sistem LI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;display:grid;place-items:center;padding:1.25rem;background:linear-gradient(rgba(8,28,70,.55),rgba(20,60,130,.45)),url('/images/latar.jpg') center/cover fixed}
        .box{width:100%;max-width:420px;background:rgba(255,255,255,.86);-webkit-backdrop-filter:blur(20px);backdrop-filter:blur(20px);border-radius:24px;padding:2rem}
        .btn-primary{--bs-btn-bg:#1e478e;--bs-btn-border-color:#1e478e;--bs-btn-hover-bg:#163770;--bs-btn-hover-border-color:#163770}
    </style>
</head>
<body>
<div class="box">
    <h1 class="h4">Tetapkan kata laluan</h1>
    <p class="text-muted small">Untuk akaun <strong>{{ $email }}</strong>.</p>
    @if($errors->any())<div class="alert alert-danger small">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('password.invite.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">
        <label class="form-label" for="password">Kata laluan baharu (sekurang-kurangnya 8 aksara)</label>
        <input type="password" id="password" name="password" class="form-control mb-3" minlength="8" required autocomplete="new-password">
        <label class="form-label" for="password_confirmation">Sahkan kata laluan</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control mb-3" required autocomplete="new-password">
        <button class="btn btn-primary w-100">Simpan kata laluan</button>
    </form>
</div>
</body>
</html>
