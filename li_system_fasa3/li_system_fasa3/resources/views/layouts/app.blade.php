<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Pengurusan LI') - Sistem LI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('layouts._theme')
</head>
<body>
@guest
    @yield('content')
@else
@php
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name, 0, 1));
    $nav = [
        ['Dashboard', 'dashboard', 'bi-grid-1x2-fill', request()->routeIs('dashboard')],
        ['Penempatan LI', 'placements.index', 'bi-briefcase-fill', request()->routeIs('placements.*') || request()->routeIs('logbooks.*')],
        ['Syarikat', 'companies.index', 'bi-building-fill', request()->routeIs('companies.*')],
    ];
    if ($user->isStudent()) {
        $nav[] = ['Resume', 'resume.edit', 'bi-file-earmark-person-fill', request()->routeIs('resume.*')];
    }
    if ($user->isStaff()) {
        $nav[] = ['Pelajar', 'students.index', 'bi-people-fill', request()->routeIs('students.*')];
    }
    if ($user->isAdmin()) {
        $nav[] = ['Koordinator', 'admin.coordinators.index', 'bi-person-badge-fill', request()->routeIs('admin.coordinators.*')];
        $nav[] = ['Program', 'admin.programmes.index', 'bi-diagram-3-fill', request()->routeIs('admin.programmes.*')];
        $nav[] = ['Semester LI', 'admin.semesters.index', 'bi-calendar-event-fill', request()->routeIs('admin.semesters.*')];
    }
@endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-logo"><i class="bi bi-mortarboard-fill"></i></span>
            <span>Sistem LI<small>Latihan Industri &middot; IMS566</small></span>
        </a>
        <div class="nav-label">Menu</div>
        <nav>
            @foreach($nav as [$label, $route, $icon, $active])
                <a href="{{ route($route) }}" class="side-link {{ $active ? 'active' : '' }}"><i class="bi {{ $icon }}"></i> {{ $label }}</a>
            @endforeach
        </nav>
        <div class="side-user">
            <div class="avatar">{{ $initial }}</div>
            <div>
                <div class="nm" title="{{ $user->name }}">{{ $user->name }}</div>
                <div class="rl">{{ $user->roleLabel() }}</div>
            </div>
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
</body>
</html>
