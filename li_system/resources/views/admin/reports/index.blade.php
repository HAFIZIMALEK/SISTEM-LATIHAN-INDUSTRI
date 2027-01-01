@extends('layouts.app')
@section('title', 'Laporan & Statistik')

@section('content')
@php
    $palette = ['#17a673', '#6c98e5', '#e08a3c', '#7c5cf0', '#2657aa', '#5b46c9', '#c9a227', '#3b82c4'];
    $placementRate = $summary['Kadar penempatan (%)'];
    $logTotal = $summary['Logbook dihantar'];
    $logVerified = $summary['Logbook disahkan'];
    $logPct = $logTotal ? round($logVerified / $logTotal * 100) : 0;
    $totalStatus = array_sum($status);
    $C = 2 * M_PI * 70;
    $segments = [['Diluluskan', $status['approved'], '#17a673'], ['Menunggu', $status['pending'], '#e6a117'], ['Ditolak', $status['rejected'], '#c0304a']];
    $cum = 0;
    $maxMonth = max(1, collect($monthly)->max('value'));
    $maxTop = max(1, collect($topCompanies)->max('total'));
@endphp

<div class="dash-head">
    <div><h1>Laporan &amp; statistik</h1><p>Ringkasan keseluruhan latihan industri &middot; dikemas kini {{ now()->format('d/m/Y H:i') }}</p></div>
    <div class="dash-actions d-print-none">
        <button type="button" class="btn-pill ghost" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        <a href="{{ route('admin.reports.csv') }}" class="btn-pill dark"><i class="bi bi-download"></i> Muat turun CSV</a>
    </div>
</div>

<div class="kpis">
    <div class="kpi accent">
        <div class="ic"><i class="bi bi-bullseye"></i></div>
        <div class="v" data-count="{{ $placementRate }}" data-dec="1" data-suffix="%">{{ $placementRate }}%</div>
        <div class="l">Kadar penempatan</div>
    </div>
    <div class="kpi"><div class="ic"><i class="bi bi-people-fill"></i></div><div class="v" data-count="{{ $summary['Jumlah pelajar'] }}">{{ $summary['Jumlah pelajar'] }}</div><div class="l">Jumlah pelajar</div></div>
    <div class="kpi"><div class="ic"><i class="bi bi-check2-circle"></i></div><div class="v" data-count="{{ $summary['Pelajar diluluskan (ditempatkan)'] }}">{{ $summary['Pelajar diluluskan (ditempatkan)'] }}</div><div class="l">Pelajar ditempatkan</div></div>
    <div class="kpi"><div class="ic"><i class="bi bi-building"></i></div><div class="v" data-count="{{ $summary['Syarikat'] }}">{{ $summary['Syarikat'] }}</div><div class="l">Syarikat</div></div>
</div>

<div class="panels">
    <section class="glass">
        <h3 class="panel-title">Permohonan 12 bulan terakhir</h3>
        <p class="panel-sub">Bilangan permohonan penempatan baharu setiap bulan</p>
        <div class="cols">
            @foreach($monthly as $m)
                <div class="col-bar" title="{{ $m['label'] }}: {{ $m['value'] }}">
                    <span class="n">{{ $m['value'] ?: '' }}</span>
                    <span class="b" style="height:0" data-h="{{ round($m['value'] / $maxMonth * 100) }}"></span>
                    <span class="m">{{ $m['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
    <section class="glass">
        <h3 class="panel-title">Status permohonan</h3>
        <p class="panel-sub">Semua permohonan dalam sistem</p>
        <div class="donut-wrap">
            <div class="donut">
                <svg viewBox="0 0 180 180" aria-hidden="true">
                    <circle cx="90" cy="90" r="70" stroke="rgba(30,71,142,.08)"/>
                    @if($totalStatus > 0)
                        @foreach($segments as [$name, $n, $color])
                            @php $len = $n / $totalStatus * $C; @endphp
                            @if($n > 0)
                                <circle class="seg" cx="90" cy="90" r="70" stroke="{{ $color }}"
                                        style="stroke-dasharray:0 {{ round($C, 2) }};stroke-dashoffset:{{ round(-$cum, 2) }}"
                                        data-dash="{{ round(max($len - 2, 0), 2) }} {{ round($C - max($len - 2, 0), 2) }}"/>
                            @endif
                            @php $cum += $len; @endphp
                        @endforeach
                    @endif
                </svg>
                <div class="mid"><b data-count="{{ $totalStatus }}">{{ $totalStatus }}</b><span>permohonan</span></div>
            </div>
            <div class="legend">
                @foreach($segments as [$name, $n, $color])<div><i style="background:{{ $color }}"></i>{{ $name }}<b>{{ $n }}</b></div>@endforeach
            </div>
        </div>
    </section>
</div>

<div class="panels">
    <section class="glass">
        <h3 class="panel-title">Statistik mengikut program</h3>
        <p class="panel-sub">Status permohonan terkini setiap pelajar</p>
        <div class="hbars">
            @forelse($byProgramme as $i => $r)
                @php $t = max(1, $r['students']); @endphp
                <div>
                    <div class="d-flex justify-content-between small mb-1"><strong>{{ $r['label'] }}</strong><span class="text-muted">{{ $r['students'] }} pelajar</span></div>
                    <div class="stack" title="Diluluskan {{ $r['approved'] }} · Menunggu {{ $r['pending'] }} · Ditolak {{ $r['rejected'] }} · Belum memohon {{ $r['none'] }}">
                        <span style="background:#17a673" data-w="{{ $r['approved'] / $t * 100 }}"></span>
                        <span style="background:#e6a117" data-w="{{ $r['pending'] / $t * 100 }}"></span>
                        <span style="background:#c0304a" data-w="{{ $r['rejected'] / $t * 100 }}"></span>
                    </div>
                    <div class="small text-muted mt-1">{{ $r['approved'] }} lulus &middot; {{ $r['pending'] }} menunggu &middot; {{ $r['rejected'] }} ditolak &middot; {{ $r['none'] }} belum memohon</div>
                </div>
            @empty
                <div class="text-muted small text-center py-3">Tiada program.</div>
            @endforelse
        </div>
    </section>
    <section class="glass">
        <h3 class="panel-title">Kemajuan logbook</h3>
        <p class="panel-sub">Logbook yang telah disahkan</p>
        <div class="d-flex align-items-end gap-2 mb-2"><span class="stat-value" data-count="{{ $logPct }}" data-suffix="%">{{ $logPct }}%</span><span class="text-muted small mb-1">{{ $logVerified }} / {{ $logTotal }} disahkan</span></div>
        <div class="tr"><span class="fl d-block" style="background:#17a673" data-w="{{ $logPct }}"></span></div>
        <hr>
        <div class="d-flex justify-content-between small"><span class="text-muted">Pelajar diluluskan tanpa logbook</span><strong class="{{ $approvedWithoutLogbook ? 'text-danger' : '' }}">{{ $approvedWithoutLogbook }}</strong></div>
        <div class="d-flex justify-content-between small mt-2"><span class="text-muted">Permohonan menunggu semakan</span><strong>{{ $summary['Permohonan menunggu'] }}</strong></div>
        <div class="d-flex justify-content-between small mt-2"><span class="text-muted">Permohonan ditolak</span><strong>{{ $summary['Permohonan ditolak'] }}</strong></div>
    </section>
</div>

<div class="panels">
    <section class="glass">
        <h3 class="panel-title">Syarikat paling popular</h3>
        <p class="panel-sub">Jumlah permohonan (dan yang diluluskan)</p>
        <div class="hbars">
            @forelse($topCompanies as $i => $c)
                <div class="hbar">
                    <span class="lg" style="background:{{ $palette[$i % count($palette)] }}">{{ mb_strtoupper(mb_substr($c['name'], 0, 2)) }}</span>
                    <span class="nm" title="{{ $c['name'] }}">{{ $c['name'] }}</span>
                    <span class="tr"><span class="fl d-block" style="background:{{ $palette[$i % count($palette)] }}" data-w="{{ round($c['total'] / $maxTop * 100) }}"></span></span>
                    <span class="n" title="{{ $c['approved'] }} diluluskan">{{ $c['total'] }}</span>
                </div>
            @empty
                <div class="text-muted small text-center py-3">Belum ada permohonan.</div>
            @endforelse
        </div>
    </section>
    <section class="glass">
        <h3 class="panel-title">Beban kerja koordinator</h3>
        <p class="panel-sub">Permohonan yang dipilih setiap koordinator</p>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead><tr><th>Koordinator</th><th class="text-center">Menunggu</th><th class="text-center">Lulus</th></tr></thead>
            <tbody>
            @forelse($coordinators as $c)
                <tr><td>{{ $c['name'] }}</td><td class="text-center">{{ $c['pending'] }}</td><td class="text-center">{{ $c['approved'] }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Tiada koordinator.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
</div>

<section class="glass mb-3">
    <h3 class="panel-title">Statistik mengikut semester / batch</h3>
    <p class="panel-sub">Bilangan permohonan bagi setiap batch intern</p>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Semester</th><th class="text-center">Jumlah</th><th class="text-center">Diluluskan</th><th class="text-center">Menunggu</th><th class="text-center">Ditolak</th></tr></thead>
        <tbody>
        @forelse($bySemester as $s)
            <tr><td>{{ $s['name'] }}</td><td class="text-center">{{ $s['total'] }}</td><td class="text-center">{{ $s['approved'] }}</td><td class="text-center">{{ $s['pending'] }}</td><td class="text-center">{{ $s['rejected'] }}</td></tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Tiada semester.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>

<script>
requestAnimationFrame(function () { requestAnimationFrame(function () {
    document.querySelectorAll('[data-h]').forEach(function (el) { el.style.height = el.dataset.h + '%'; });
}); });
</script>
@endsection
