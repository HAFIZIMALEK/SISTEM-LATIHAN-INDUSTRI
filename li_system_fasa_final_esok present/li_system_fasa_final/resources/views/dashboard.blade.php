@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $user = auth()->user();
    $firstName = explode(' ', trim($user->name))[0];
    $palette = ['#17a673', '#6c98e5', '#e08a3c', '#7c5cf0', '#2657aa', '#5b46c9', '#c9a227'];

    // Laluan SVG untuk graf mini (8 titik)
    $spark = function (array $v): string {
        $max = max($v) ?: 1;
        $pts = [];
        foreach ($v as $i => $n) {
            $pts[] = round($i / (count($v) - 1) * 96, 1).','.round(30 - ($n / $max) * 26, 1);
        }
        return 'M'.implode(' L', $pts);
    };
@endphp

@if($user->isStaff())
    {{-- ===================== STAF: ADMIN / KOORDINATOR ===================== --}}
    <div class="dash-head">
        <div>
            <h1><span id="greet">Selamat datang</span>, {{ $firstName }}</h1>
            <p>{{ $stats['pending'] }} permohonan menunggu semakan &middot; {{ $stats['logbooks_to_verify'] }} logbook sedia untuk disahkan</p>
        </div>
        <div class="dash-actions">
            <a href="{{ route('placements.index') }}" class="btn-pill ghost"><i class="bi bi-clock-history"></i> Semua permohonan</a>
            <a href="{{ route('companies.index') }}" class="btn-pill dark"><i class="bi bi-plus-lg"></i> Syarikat</a>
        </div>
    </div>

    <div class="dash-grid">
        <section class="hero">
            <div>
                <span class="chip"><i></i> {{ $activeSemester ? $activeSemester->name : 'Tiada semester aktif' }}</span>
                <h2>Minggu <em>sibuk</em> untuk<br>penempatan LI</h2>
                <p>{{ $approvalRate }}% permohonan telah diluluskan dan {{ $stats['pending'] }} masih menunggu semakan anda.</p>
                <div class="hero-stats">
                    <div><b data-count="{{ $stats['approved'] }}">{{ $stats['approved'] }}</b><span>Diluluskan</span></div>
                    <div><b data-count="{{ $stats['pending'] }}">{{ $stats['pending'] }}</b><span>Menunggu</span></div>
                    <div><b data-count="{{ $stats['rejected'] }}">{{ $stats['rejected'] }}</b><span>Ditolak</span></div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('placements.index', ['status' => 'pending']) }}" class="btn-pill light"><i class="bi bi-hourglass-split"></i> Semak permohonan</a>
                    <a href="{{ route('students.index') }}" class="btn-pill outline"><i class="bi bi-people"></i> Pelajar</a>
                </div>
            </div>
            @include('dashboard._ring', [
                'percent' => $approvalRate,
                'label' => 'diluluskan',
                'avatars' => $recent->map(fn ($p) => mb_strtoupper(mb_substr($p->student->user->name, 0, 1)))->unique()->values()->all(),
            ])
        </section>
        @include('dashboard._calendar', ['events' => $events])
    </div>

    <div class="kpis">
        @php
            $kpis = [
                ['Pelajar', $stats['students'], 'bi-people-fill', $trends['students'], 'Baharu', false],
                ['Syarikat', $stats['companies'], 'bi-building', $trends['companies'], 'Baharu', false],
                ['Menunggu semakan', $stats['pending'], 'bi-hourglass-split', $trends['pending'], 'Baharu', true],
                ['Logbook sedia disahkan', $stats['logbooks_to_verify'], 'bi-journal-text', $trends['logbooks'], 'Baharu', false],
            ];
        @endphp
        @foreach($kpis as $i => [$label, $value, $icon, $trend, $dl, $accent])
            <div class="kpi {{ $accent ? 'accent' : '' }}">
                <span class="delta {{ $accent ? '' : ($value > 0 && end($trend) > 0 ? '' : 'warn') }}">+{{ end($trend) }} minggu ini</span>
                <div class="ic"><i class="bi {{ $icon }}"></i></div>
                <div class="v" data-count="{{ $value }}">{{ $value }}</div>
                <div class="l">{{ $label }}</div>
                <svg class="spark" viewBox="0 0 96 34" aria-hidden="true"><path d="{{ $spark($trend) }}" pathLength="1" style="--len:1"/></svg>
            </div>
        @endforeach
    </div>

    <div class="panels">
        <section class="glass">
            <h3 class="panel-title">Permohonan mengikut syarikat</h3>
            <p class="panel-sub">Syarikat paling banyak menerima permohonan LI</p>
            @php $maxTotal = max(1, $topCompanies->max('total')); @endphp
            <div class="hbars">
                @forelse($topCompanies as $i => $c)
                    <div class="hbar">
                        <span class="lg" style="background:{{ $palette[$i % count($palette)] }}">{{ mb_strtoupper(mb_substr($c['name'], 0, 2)) }}</span>
                        <span class="nm" title="{{ $c['name'] }}">{{ $c['name'] }}</span>
                        <span class="tr"><span class="fl d-block" style="background:{{ $palette[$i % count($palette)] }}" data-w="{{ round($c['total'] / $maxTotal * 100) }}"></span></span>
                        <span class="n">{{ $c['total'] }}</span>
                    </div>
                @empty
                    <div class="text-muted small py-3 text-center">Belum ada permohonan.</div>
                @endforelse
            </div>
        </section>

        <section class="glass">
            <h3 class="panel-title">Status permohonan</h3>
            <p class="panel-sub">Keseluruhan permohonan yang boleh anda lihat</p>
            @php
                $total = $stats['approved'] + $stats['pending'] + $stats['rejected'];
                $C = 2 * M_PI * 70;
                $segments = [['Diluluskan', $stats['approved'], '#17a673'], ['Menunggu', $stats['pending'], '#e6a117'], ['Ditolak', $stats['rejected'], '#c0304a']];
                $cum = 0;
            @endphp
            <div class="donut-wrap">
                <div class="donut">
                    <svg viewBox="0 0 180 180" aria-hidden="true">
                        <circle cx="90" cy="90" r="70" stroke="rgba(30,71,142,.08)"/>
                        @if($total > 0)
                            @foreach($segments as [$name, $n, $color])
                                @php $len = $n / $total * $C; @endphp
                                @if($n > 0)
                                    <circle class="seg" cx="90" cy="90" r="70" stroke="{{ $color }}" stroke-linecap="butt"
                                            style="stroke-dasharray:0 {{ round($C, 2) }};stroke-dashoffset:{{ round(-$cum, 2) }}"
                                            data-dash="{{ round(max($len - 2, 0), 2) }} {{ round($C - max($len - 2, 0), 2) }}"/>
                                @endif
                                @php $cum += $len; @endphp
                            @endforeach
                        @endif
                    </svg>
                    <div class="mid"><b data-count="{{ $total }}">{{ $total }}</b><span>permohonan</span></div>
                </div>
                <div class="legend">
                    @foreach($segments as [$name, $n, $color])
                        <div><i style="background:{{ $color }}"></i>{{ $name }}<b>{{ $n }}</b></div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <section class="glass">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="panel-title">Permohonan terkini</h3>
            <a href="{{ route('placements.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="rec">
            @forelse($recent as $p)
                <div class="rec-row">
                    <span class="avatar" style="background:{{ $palette[$loop->index % count($palette)] }}">{{ mb_strtoupper(mb_substr($p->student->user->name, 0, 1)) }}</span>
                    <div><div class="nm">{{ $p->student->user->name }}</div><small>{{ $p->student->student_no }}</small></div>
                    <div><div class="nm">{{ $p->company->name }}</div><small>{{ $p->job_title }}</small></div>
                    <span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span>
                    <a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat</a>
                </div>
            @empty
                <div class="text-muted text-center py-4">Tiada permohonan lagi.</div>
            @endforelse
        </div>
    </section>
@else
    {{-- ===================== PELAJAR ===================== --}}
    @php $pct = $progress['percent'] ?? 0; @endphp
    <div class="dash-head">
        <div>
            <h1><span id="greet">Selamat datang</span>, {{ $firstName }}</h1>
            <p>
                @if($student){{ $student->student_no }} &middot; {{ $student->programme }} &middot; Semester {{ $student->semester }}@else Profil pelajar belum lengkap @endif
            </p>
        </div>
        <div class="dash-actions">
            @include('dashboard._notifications')
            @if($student)<a href="{{ route('resume.edit') }}" class="btn-pill ghost"><i class="bi bi-file-earmark-person"></i> Resume</a>@endif
            <a href="{{ route('companies.index') }}" class="btn-pill dark"><i class="bi bi-building"></i> Cari syarikat</a>
        </div>
    </div>

    @include('dashboard._slider', ['slides' => $slides])

    <div class="dash-grid">
        <section class="hero solo" style="margin:0">
            <div>
                <span class="chip"><i></i> {{ $activeSemester ? $activeSemester->name : 'Latihan Industri' }}</span>
                <h2>Sedia untuk <em>latihan industri</em>?</h2>
                <p>{{ $placements->count() }} permohonan penempatan &middot; {{ $placements->where('status', 'approved')->count() }} diluluskan.</p>
                <div class="d-flex gap-2 flex-wrap">
                    @can('create', \App\Models\Placement::class)
                        <a href="{{ route('placements.create') }}" class="btn-pill light"><i class="bi bi-plus-lg"></i> Permohonan baharu</a>
                    @else
                        <a href="{{ route('resume.edit') }}" class="btn-pill light" title="Lengkapkan resume (100%) untuk membuat permohonan"><i class="bi bi-lock-fill"></i> Lengkapkan resume</a>
                    @endcan
                </div>
            </div>
            @include('dashboard._ring', ['percent' => $pct, 'label' => 'resume'])
        </section>
        @include('dashboard._calendar', ['events' => $events])
    </div>

    <div class="mt-3">
    @if($student && ! $student->hasCompleteResume())
        @include('resumes._progress', ['progress' => $student->resumeProgress()])
    @endif
    </div>

    @if(isset($announcements) && $announcements->isNotEmpty())
        <section class="glass mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h3 class="panel-title"><i class="bi bi-megaphone me-1"></i> Syarikat membuka kekosongan LI</h3>
                <a href="{{ route('announcements.index') }}" class="small fw-semibold">Lihat semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="rec">
                @foreach($announcements as $a)
                    <a href="{{ route('announcements.index') }}" class="rec-row text-reset" style="grid-template-columns:auto 1fr auto">
                        <span class="co-ico"><i class="bi {{ $a->company ? 'bi-building' : 'bi-megaphone' }}"></i></span>
                        <div><div class="nm">{{ $a->title }}</div><small>{{ $a->company?->name }}@if($a->closing_date) &middot; tutup {{ $a->closing_date->format('d/m/Y') }}@endif</small></div>
                        @if($a->slots)<span class="badge bg-primary">{{ $a->slots }} slot</span>@endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <h3 class="panel-title mb-3">Permohonan LI saya</h3>

    @forelse($placements as $p)
        <div class="glass mb-3">
            <div class="app-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="co-ico"><i class="bi bi-building"></i></div>
                    <div>
                        <strong>{{ $p->company->name }}</strong>
                        <div class="small text-muted">{{ $p->job_title }} &middot; {{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span>
                    <a href="{{ route('placements.show', $p) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat</a>
                    @if($p->status === 'approved')
                        <a href="{{ route('placements.logbooks.index', $p) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Logbook</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-light">Anda belum membuat sebarang permohonan penempatan LI.</div>
    @endforelse
@endif
@endsection
