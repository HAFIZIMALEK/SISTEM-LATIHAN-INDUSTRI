<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Pengurusan LI') - Sistem LI</title>
    <script>
    // Mod gelap: ditetapkan sebelum CSS dimuatkan supaya halaman tidak berkelip putih
    window.liTheme = {
        get: function () { try { return localStorage.getItem('li-theme') === 'dark' ? 'dark' : 'light'; } catch (e) { return this.now || 'light'; } },
        apply: function (t) {
            this.now = t;
            document.documentElement.setAttribute('data-bs-theme', t);
            var m = document.querySelector('meta[name="theme-color"]'); if (m) m.content = t === 'dark' ? '#0b1424' : '#1e478e';
            document.querySelectorAll('[data-theme-toggle]').forEach(function (b) { b.setAttribute('aria-checked', t === 'dark'); });
        }
    };
    liTheme.apply(liTheme.get());
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <meta name="theme-color" content="#1e478e">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="64x64" href="/icons/favicon-64.png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Sistem LI">
    @include('layouts._theme')
    @include('layouts._dark')
    @include('layouts._headings')
</head>
<body>
@guest
    @yield('content')
@else
@php
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name, 0, 1));
    $pendingCount = $user->isStaff() ? \App\Models\Placement::visibleTo($user)->where('status', 'pending')->count() : 0;
    $newAnnouncements = $user->isStudent() ? $user->newAnnouncementsCount() : 0;
    // [label, route, icon, active, pill]
    $groups = [
        'Utama' => [
            ['Dashboard', 'dashboard', 'bi-grid-1x2-fill', request()->routeIs('dashboard'), 0],
            ['Penempatan LI', 'placements.index', 'bi-briefcase-fill', request()->routeIs('placements.*') && ! request()->routeIs('placements.logbook*'), $pendingCount],
            ['Logbook', 'logbooks.books', 'bi-journal-text', request()->routeIs('logbooks.*', 'placements.logbook*'), $user->isStaff() ? \App\Models\Logbook::readyForCoordinator()->whereHas('placement', fn ($q) => $q->visibleTo($user))->count() : 0],
            ['Syarikat', 'companies.index', 'bi-building-fill', request()->routeIs('companies.*'), 0],
            ['Pengumuman', 'announcements.index', 'bi-megaphone-fill', request()->routeIs('announcements.*'), $newAnnouncements],
        ],
    ];
   if ($user->isStudent()) {
    $groups['Profil'] = [
        ['Profil Saya', 'profile.edit', 'bi-person-circle', request()->routeIs('profile.*'), 0],
        ['Resume', 'resume.edit', 'bi-file-earmark-person-fill', request()->routeIs('resume.*'), 0],
    ];
}
    if ($user->isStaff()) {
        $groups['Pengurusan'] = [
            ['Pelajar', 'students.index', 'bi-people-fill', request()->routeIs('students.*') && ! request()->routeIs('students.import*'), 0],
            ['Import akaun pelajar', 'students.import', 'bi-upload', request()->routeIs('students.import*'), 0],
            ['Akses SV', 'supervisor-access.index', 'bi-person-check-fill', request()->routeIs('supervisor-access.*'), \App\Models\Placement::visibleTo($user)->supervisable()->hasActiveSupervisor(false)->count()],
            ['Temu bual SV', 'interviews.index', 'bi-chat-dots-fill', request()->routeIs('interviews.*'), \App\Models\Interview::visibleTo($user)->where('status', 'reschedule')->count()],
            ['Ayat surat', 'letter-text.edit', 'bi-pencil-square', request()->routeIs('letter-text.*'), 0],
        ];
    }
    if ($user->isAdmin()) {
        $groups['Admin'] = [
            ['Laporan', 'admin.reports.index', 'bi-bar-chart-line-fill', request()->routeIs('admin.reports.*'), 0],
            ['Tetapan surat', 'admin.letter.edit', 'bi-envelope-paper-fill', request()->routeIs('admin.letter.*'), 0],
            ['Koordinator', 'admin.coordinators.index', 'bi-person-badge-fill', request()->routeIs('admin.coordinators.*'), 0],
            ['Program', 'admin.programmes.index', 'bi-diagram-3-fill', request()->routeIs('admin.programmes.*'), 0],
            ['Semester LI', 'admin.semesters.index', 'bi-calendar-event-fill', request()->routeIs('admin.semesters.*'), 0],
        ];
    }
@endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <button class="side-collapse" type="button" id="sideCollapse" aria-label="Kecilkan menu"><i class="bi bi-chevron-left"></i></button>
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-logo"><img src="/images/logo-uitm.png" alt="Logo UiTM"></span>
            <span>Sistem LI<small>Latihan Industri &middot; IMS566</small></span>
        </a>
        <div class="side-tools">
            <button type="button" class="theme-side" role="switch" aria-checked="false" aria-label="Mod gelap" title="Mod gelap" data-theme-toggle><i class="bi theme-ico"></i></button>
            <label class="side-search">
                <i class="bi bi-search"></i>
                <input type="search" id="navSearch" placeholder="Cari menu..." autocomplete="off">
                <kbd>/</kbd>
            </label>
        </div>
        <div class="nav-scroll">
            <nav id="navList">
                @foreach($groups as $title => $links)
                    <div class="nav-label">{{ $title }}</div>
                    @foreach($links as [$label, $route, $icon, $active, $pill])
                        <a href="{{ route($route) }}" class="side-link {{ $active ? 'active' : '' }}" title="{{ $label }}" data-label="{{ strtolower($label) }}">
                            <i class="bi {{ $icon }}"></i><span class="t">{{ $label }}</span>
                            @if($pill > 0)<span class="pill">{{ $pill }}</span>@endif
                        </a>
                    @endforeach
                @endforeach
            </nav>
        </div>
        <button type="button" class="side-link d-none" id="installBtn" title="Pasang aplikasi"><i class="bi bi-download"></i><span class="t">Pasang aplikasi</span></button>
        <div class="side-user">
            <a href="{{ route('profile.edit') }}" class="avatar {{ $user->avatarUrl() ? 'has-img' : '' }}" title="Profil saya">
                @if($user->avatarUrl())<img src="{{ $user->avatarUrl() }}" alt="">@else{{ $initial }}@endif
            </a>
            <a href="{{ route('profile.edit') }}" class="who">
                <div class="nm" title="{{ $user->name }}">{{ $user->name }}</div>
                <div class="rl">{{ $user->roleLabel() }}</div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" title="Log keluar"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </aside>
    <div class="scrim" onclick="document.body.classList.remove('nav-open')"></div>

    <div class="content-area">
        <header class="topbar">
            <button class="burger" type="button" aria-label="Menu" onclick="document.body.classList.toggle('nav-open')"><i class="bi bi-list"></i></button>
            <button type="button" class="theme-round" role="switch" aria-checked="false" aria-label="Mod gelap" title="Mod gelap" data-theme-toggle><i class="bi theme-ico"></i></button>
            <strong>@yield('title', 'Sistem LI')</strong>
        </header>

        <main class="page">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">IMS566 Group Project &middot; Sistem Pengurusan Latihan Industri (LI)</footer>
    </div>
</div>
@endguest

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Butang mod gelap / cerah (pilihan disimpan dalam pelayar)
(function () {
    liTheme.apply(liTheme.now);
    document.addEventListener('click', function (e) {
        if (!e.target.closest('[data-theme-toggle]')) return;
        var next = liTheme.now === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('li-theme', next); } catch (err) {}
        var smooth = document.startViewTransition && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (smooth) document.startViewTransition(function () { liTheme.apply(next); }); else liTheme.apply(next);
    });
    // Selaraskan tab lain dan halaman yang dipulangkan oleh butang "Back"
    window.addEventListener('storage', function (e) { if (e.key === 'li-theme') liTheme.apply(liTheme.get()); });
    window.addEventListener('pageshow', function (e) { if (e.persisted) liTheme.apply(liTheme.get()); });
    // Cetakan sentiasa dalam mod cerah
    var before = null;
    window.addEventListener('beforeprint', function () { before = liTheme.now; liTheme.apply('light'); });
    window.addEventListener('afterprint', function () { if (before) liTheme.apply(before); before = null; });
})();
// PWA: daftar service worker & butang pasang
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () { navigator.serviceWorker.register('/sw.js').catch(function () {}); });
}
var deferredInstall = null;
window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault(); deferredInstall = e;
    var b = document.getElementById('installBtn'); if (b) b.classList.remove('d-none');
});
document.addEventListener('click', function (e) {
    if (!e.target.closest('#installBtn') || !deferredInstall) return;
    deferredInstall.prompt(); deferredInstall = null; document.getElementById('installBtn').classList.add('d-none');
});
</script>
@auth
<script>
(function () {
    var body = document.body;
    // Sidebar boleh dikecilkan (disimpan dalam pelayar)
    if (localStorage.getItem('li-nav-collapsed') === '1') body.classList.add('nav-collapsed');
    var btn = document.getElementById('sideCollapse');
    if (btn) btn.addEventListener('click', function () {
        body.classList.toggle('nav-collapsed');
        localStorage.setItem('li-nav-collapsed', body.classList.contains('nav-collapsed') ? '1' : '0');
    });
    // Carian menu + pintasan "/"
    var search = document.getElementById('navSearch');
    if (search) {
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            document.querySelectorAll('#navList .side-link').forEach(function (a) {
                a.classList.toggle('hide', q !== '' && a.dataset.label.indexOf(q) === -1);
            });
        });
        search.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { var first = document.querySelector('#navList .side-link:not(.hide)'); if (first) first.click(); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === '/' && !/input|textarea|select/i.test(document.activeElement.tagName)) { e.preventDefault(); search.focus(); }
        });
    }
    // Peralihan halaman: kabur keluar sebelum navigasi
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[href]');
        if (reduce || !a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank' || a.hasAttribute('download')) return;
        var u = new URL(a.href, location.href);
        if (u.origin !== location.origin || (u.pathname === location.pathname && u.search === location.search) || u.hash) return;
        e.preventDefault(); body.classList.add('leaving');
        // Beri masa kapsul menu meluncur sebelum pindah halaman
        setTimeout(function () { location.href = a.href; }, a.closest('#navList') ? 380 : 200);
    });
    window.addEventListener('pageshow', function () { body.classList.remove('leaving'); });
    // Kapsul putih yang meluncur ke menu dipilih
    var nav = document.getElementById('navList');
    if (nav) {
        var pill = document.createElement('span');
        pill.className = 'nav-pill';
        nav.prepend(pill);
        nav.classList.add('has-pill');
        var placePill = function () {
            var a = nav.querySelector('.side-link.active:not(.hide)');
            pill.style.opacity = a ? '1' : '0';
            if (!a) return;
            pill.style.transform = 'translateY(' + a.offsetTop + 'px)';
            pill.style.height = a.offsetHeight + 'px';
        };
        var initial = nav.querySelector('.side-link.active');
        placePill();
        requestAnimationFrame(function () { pill.classList.add('ready'); });
        new ResizeObserver(placePill).observe(nav);
        if (document.fonts) document.fonts.ready.then(placePill);
        if (search) search.addEventListener('input', placePill);
        var select = function (link) {
            nav.querySelectorAll('.side-link').forEach(function (a) { a.classList.toggle('active', a === link); });
            placePill();
        };
        nav.addEventListener('click', function (e) {
            var link = e.target.closest('.side-link');
            if (link && !e.metaKey && !e.ctrlKey && !e.shiftKey) select(link);
        });
        // Butang "Back" pelayar: pulangkan kapsul ke menu halaman ini
        window.addEventListener('pageshow', function (e) { if (e.persisted) select(initial); });
        // Menu muncul satu demi satu, sekali sahaja selepas log masuk
        if (!sessionStorage.getItem('li-nav-shown')) {
            sessionStorage.setItem('li-nav-shown', '1');
            nav.querySelectorAll('.side-link, .nav-label').forEach(function (el, i) { el.style.animationDelay = (i * 45) + 'ms'; el.classList.add('nav-in'); });
        }
    }
    // Nombor mengira naik
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var end = parseFloat(el.dataset.count), dec = parseInt(el.dataset.dec || '0', 10), pre = el.dataset.prefix || '', suf = el.dataset.suffix || '';
        if (reduce || end === 0) { el.textContent = pre + end.toFixed(dec) + suf; return; }
        var t0 = null;
        (function step(t) {
            t0 = t0 || t; var p = Math.min((t - t0) / 1200, 1), v = end * (1 - Math.pow(1 - p, 3));
            el.textContent = pre + v.toFixed(dec) + suf; if (p < 1) requestAnimationFrame(step);
        })(performance.now());
    });
    // Bar, cincin dan donut dianimasikan selepas dimuat
    requestAnimationFrame(function () { requestAnimationFrame(function () {
        document.querySelectorAll('[data-w]').forEach(function (el) { el.style.width = el.dataset.w + '%'; });
        document.querySelectorAll('[data-offset]').forEach(function (el) { el.style.strokeDashoffset = el.dataset.offset; });
        document.querySelectorAll('[data-dash]').forEach(function (el) { el.style.strokeDasharray = el.dataset.dash; });
    }); });
    // Salam ikut masa pelayar
    var g = document.getElementById('greet');
    if (g) { var h = new Date().getHours(); g.textContent = h < 12 ? 'Selamat pagi' : (h < 15 ? 'Selamat tengah hari' : (h < 19 ? 'Selamat petang' : 'Selamat malam')); }
})();
</script>
@endauth
</body>
</html>
