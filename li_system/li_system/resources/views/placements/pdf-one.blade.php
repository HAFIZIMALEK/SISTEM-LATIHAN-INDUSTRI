<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { text-align: center; margin: 0; color: #4b1d6b; }
        .sub { text-align: center; color: #666; margin-bottom: 18px; }
        h4 { background: #4b1d6b; color: #fff; padding: 5px 8px; margin: 16px 0 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 8px; border-bottom: 1px solid #e3e3e3; vertical-align: top; }
        td.l { width: 30%; font-weight: bold; }
        .sign { margin-top: 50px; width: 100%; }
        .sign td { border: 0; text-align: center; padding-top: 40px; }
    </style>
</head>
<body>
    <h2>BORANG PERMOHONAN PENEMPATAN LATIHAN INDUSTRI</h2>
    <div class="sub">Status: <strong>{{ strtoupper($placement->status) }}</strong> &middot; ID Permohonan #{{ $placement->id }}</div>

    <h4>A. Maklumat Pelajar</h4>
    <table>
        <tr><td class="l">Nama</td><td>{{ $placement->student->user->name }}</td></tr>
        <tr><td class="l">No. Pelajar</td><td>{{ $placement->student->student_no }}</td></tr>
        <tr><td class="l">No. Kad Pengenalan</td><td>{{ $placement->student->ic_no }}</td></tr>
        <tr><td class="l">Program / Semester</td><td>{{ $placement->student->programme }} / {{ $placement->student->semester }}</td></tr>
        <tr><td class="l">Telefon</td><td>{{ $placement->student->phone }}</td></tr>
    </table>

    <h4>B. Maklumat Syarikat</h4>
    <table>
        <tr><td class="l">Nama Syarikat</td><td>{{ $placement->company->name }}</td></tr>
        <tr><td class="l">Alamat</td><td>{{ $placement->company->address }}, {{ $placement->company->city }}, {{ $placement->company->state }}</td></tr>
        <tr><td class="l">Pegawai Dihubungi</td><td>{{ $placement->company->contact_person }} ({{ $placement->company->contact_phone }})</td></tr>
    </table>

    <h4>C. Butiran Penempatan</h4>
    <table>
        <tr><td class="l">Jabatan</td><td>{{ $placement->department ?? '-' }}</td></tr>
        <tr><td class="l">Jawatan</td><td>{{ $placement->job_title }}</td></tr>
        <tr><td class="l">Skop Tugas</td><td>{!! nl2br(e($placement->job_scope)) !!}</td></tr>
        <tr><td class="l">Tempoh</td><td>{{ $placement->start_date->format('d/m/Y') }} hingga {{ $placement->end_date->format('d/m/Y') }} ({{ $placement->total_weeks }} minggu)</td></tr>
        <tr><td class="l">Elaun</td><td>{{ $placement->allowance !== null ? 'RM '.number_format($placement->allowance, 2) : '-' }}</td></tr>
        <tr><td class="l">Penyelia Industri</td><td>{{ $placement->supervisor_name }} ({{ $placement->supervisor_email }}, {{ $placement->supervisor_phone }})</td></tr>
        <tr><td class="l">Catatan Koordinator</td><td>{{ $placement->remarks ?? '-' }}</td></tr>
    </table>

    <table class="sign">
        <tr><td>_____________________<br>Tandatangan Pelajar</td><td>_____________________<br>Koordinator LI</td></tr>
    </table>
</body>
</html>
