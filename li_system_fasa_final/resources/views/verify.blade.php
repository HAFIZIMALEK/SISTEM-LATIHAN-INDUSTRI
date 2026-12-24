<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#1e478e">
    <title>Pengesahan Surat LI - Sistem LI</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:1.25rem;font-family:system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;background:radial-gradient(800px 500px at 90% -10%,#d2def2,transparent 60%),#f1f4f9;color:#14171d}
        .box{width:100%;max-width:460px;background:#fff;border-radius:26px;padding:2rem;box-shadow:0 18px 50px rgba(22,55,112,.14);text-align:center}
        .logo{height:84px;width:auto;display:block;margin:0 auto 1.1rem}
        .ico{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;margin:0 auto 1rem;font-size:1.4rem;color:#fff}
        .ok{background:#17a673}.bad{background:#c0304a}
        h1{font-size:1.35rem;margin:.2rem 0 .4rem}p.s{color:#8f8187;font-size:.85rem;margin:0 0 1.2rem}
        dl{text-align:left;margin:0;border-top:1px solid #dfe4ed}dt{font-size:.72rem;color:#8f8187;text-transform:uppercase;letter-spacing:.06em;margin-top:.8rem}dd{margin:.15rem 0 0;font-weight:600}
        .st{display:inline-block;border-radius:999px;padding:.15rem .7rem;font-size:.78rem;font-weight:700}
        .approved{background:#e3f6ee;color:#12805c}.pending{background:#fdf0d8;color:#a15c07}.rejected{background:#fde7ea;color:#b42336}
        small{display:block;margin-top:1.4rem;color:#8f8187}
    </style>
</head>
<body>
<div class="box">
    <img class="logo" src="/images/logo-uitm.png" alt="Logo UiTM">
@if($placement)
    <div class="ico ok">&#10003;</div>
    <h1>Surat sah</h1>
    <p class="s">Dokumen ini dikeluarkan oleh Sistem Pengurusan Latihan Industri.</p>
    <dl>
        <dt>Pelajar</dt><dd>{{ $placement->student->user->name }}</dd>
        <dt>No. pelajar</dt><dd>{{ $placement->student->student_no }}</dd>
        <dt>Syarikat</dt><dd>{{ $placement->company->name }}</dd>
        <dt>Tempoh</dt><dd>{{ $placement->start_date->format('d/m/Y') }} - {{ $placement->end_date->format('d/m/Y') }}</dd>
        <dt>Status semasa</dt><dd><span class="st {{ $placement->status }}">{{ strtoupper($placement->status) }}</span></dd>
        <dt>ID permohonan</dt><dd>#{{ $placement->id }}</dd>
    </dl>
    <small>Disemak pada {{ now()->format('d/m/Y H:i') }}</small>
@else
    <div class="ico bad">&#10007;</div>
    <h1>Surat tidak dijumpai</h1>
    <p class="s">Kod pengesahan ini tidak sah atau telah dipadam. Sila hubungi Koordinator LI.</p>
@endif
</div>
</body>
</html>
