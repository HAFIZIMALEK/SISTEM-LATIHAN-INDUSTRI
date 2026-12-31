<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h2 { margin: 0 0 2px 0; color: #4b1d6b; }
        .meta { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4b1d6b; color: #fff; text-align: left; padding: 5px; }
        td { border-bottom: 1px solid #ddd; padding: 5px; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f7f4fa; }
        table.hd { margin-bottom: 8px; }
        table.hd td { border: 0; padding: 0; background: none; vertical-align: middle; }
        td.lg { width: 48px; }
        td.lg img { height: 46px; }
    </style>
</head>
<body>
    <table class="hd"><tr>
        @if($logo = \App\Support\LetterPdf::defaultLogo())<td class="lg"><img src="{{ $logo }}" alt=""></td>@endif
        <td>
    <h2>Senarai Penempatan Latihan Industri (LI)</h2>
    <div class="meta">
        Dijana pada {{ $generatedAt->format('d/m/Y H:i') }}
        @if(!empty($filters['status'])) &middot; Status: {{ ucfirst($filters['status']) }} @endif
        @if(!empty($filters['q'])) &middot; Carian: "{{ $filters['q'] }}" @endif
        &middot; Jumlah: {{ $placements->count() }}
    </div>
        </td>
    </tr></table>

    <table>
        <thead>
            <tr>
                <th>#</th><th>Pelajar</th><th>No. Pelajar</th><th>Syarikat</th><th>Jawatan</th>
                <th>Penyelia</th><th>Tempoh</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($placements as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->student->user->name }}</td>
                <td>{{ $p->student->student_no }}</td>
                <td>{{ $p->company->name }}</td>
                <td>{{ $p->job_title }}</td>
                <td>{{ $p->supervisor_name }}</td>
                <td>{{ $p->start_date->format('d/m/Y') }} - {{ $p->end_date->format('d/m/Y') }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center">Tiada rekod.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
