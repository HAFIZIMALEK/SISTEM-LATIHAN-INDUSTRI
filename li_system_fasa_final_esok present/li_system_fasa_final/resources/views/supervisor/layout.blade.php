{{-- Susun atur portal SV: tanpa menu sistem, kerana SV tiada akaun --}}
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#1e478e">
    <title>@yield('title') - Portal SV</title>
    <script>
    (function () {
        var t = 'light';
        try { if (localStorage.getItem('li-theme') === 'dark') t = 'dark'; } catch (e) {}
        document.documentElement.setAttribute('data-bs-theme', t);
    })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="64x64" href="/icons/favicon-64.png">
    @include('layouts._theme')
    @include('layouts._dark')
    <style>
    .sv-bar{background:linear-gradient(125deg,#2657aa,#163770);color:#fff}
    .sv-bar>div{max-width:1160px;margin:auto;padding:.75rem 1.25rem;display:flex;align-items:center;gap:.8rem}
    .sv-bar img{height:36px;background:#fff;border-radius:10px;padding:3px}
    .sv-bar a{color:#fff;display:flex;align-items:center;gap:.7rem;font-weight:700}
    .sv-bar .who{margin-left:auto;text-align:right;line-height:1.25;min-width:0;overflow-wrap:anywhere}
    .sv-bar .who small{display:block;color:#cedcf3}
    .sv-bar button{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);color:#fff;width:40px;height:40px;border-radius:12px;flex:none}
    .sv-bar button:hover{background:rgba(255,255,255,.26)}
    .sv-page{max-width:1160px;margin:auto;padding:1.6rem 1.25rem}
    .sv-flash{position:sticky;top:.75rem;z-index:30}
    .sv-photo{width:48px;height:48px;border-radius:50%;overflow:hidden;flex:none;display:grid;place-items:center;background:#2657aa;color:#fff;font-weight:700;font-size:1.1rem}
    .sv-photo img{width:100%;height:100%;object-fit:cover}
    .sv-groups{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1.3rem 2rem}
    .sv-groups .wide{grid-column:1/-1;border-top:1px solid var(--line);padding-top:1.1rem}
    .sv-groups h3,.sv-res h3{font-size:.95rem;font-weight:700;margin:0 0 .7rem}
    .sv-groups h3 .bi,.sv-res h3 .bi{color:var(--ink-3);margin-right:.25rem}
    .sv-groups dl{margin:0;display:grid;gap:.6rem}
    .sv-groups dt{font-size:.78rem;font-weight:500;color:var(--ink-3)}
    .sv-groups dd{margin:0;font-weight:550;overflow-wrap:anywhere}
    @media (max-width:767.98px){.sv-groups{grid-template-columns:1fr}.sv-groups section+section:not(.wide){border-top:1px solid var(--line);padding-top:1.1rem}}
    @media (max-width:575.98px){.sv-bar .t{display:none}}
    </style>
</head>
<body>
@isset($supervisor)
<header class="sv-bar"><div>
    <a href="{{ route('sv.index') }}" aria-label="Portal SV"><img src="/images/logo-uitm.png" alt="Logo UiTM"><span class="t">Portal SV</span></a>
    <div class="who">{{ $supervisor->name }}<small>{{ $supervisor->company->name }}</small></div>
    <button type="button" id="svTheme" title="Tukar mod gelap / cerah" aria-label="Tukar mod gelap / cerah"><i class="bi bi-circle-half"></i></button>
    <form method="POST" action="{{ route('sv.leave') }}">@csrf<button title="Keluar" aria-label="Keluar"><i class="bi bi-box-arrow-right"></i></button></form>
</div></header>
@endisset
<main class="sv-page">
    @if(session('success'))<div class="alert alert-success sv-flash" role="status"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger sv-flash" role="alert">{{ session('error') }}</div>@endif
    @yield('content')
</main>
<script>
document.querySelectorAll('[data-w]').forEach(function (el) { el.style.width = el.dataset.w + '%'; });
var b = document.getElementById('svTheme');
if (b) b.addEventListener('click', function () {
    var h = document.documentElement, t = h.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    h.setAttribute('data-bs-theme', t);
    try { localStorage.setItem('li-theme', t); } catch (e) {}
});
</script>
</body>
</html>
