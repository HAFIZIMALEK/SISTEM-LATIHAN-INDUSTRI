@extends('layouts.app')
@section('title', 'Import akaun pelajar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Import akaun pelajar</h4>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

@if($r = session('result'))
    <div class="alert alert-{{ $r['created'] ? 'success' : 'warning' }}">
        <strong>{{ $r['created'] }} akaun dicipta.</strong>
        @if($r['errors']) {{ count($r['errors']) }} baris dilangkau. @endif
        @if($r['unsent']) {{ $r['unsent'] }} emel gagal dihantar: pastikan Mailpit berjalan, kemudian hantar semula daripada halaman pelajar. @elseif($r['created']) Setiap pelajar telah diemel pautan kata laluan. @endif
    </div>
    @if($r['errors'])
    <div class="card mb-3">
        <div class="card-header"><strong>Baris yang dilangkau</strong></div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Baris</th><th>Nama</th><th>Masalah</th></tr></thead>
                <tbody>@foreach($r['errors'] as $e)<tr><td>{{ $e['line'] }}</td><td>{{ $e['name'] }}</td><td>{{ $e['message'] }}</td></tr>@endforeach</tbody>
            </table>
        </div>
    </div>
    @endif
@endif

<div class="card mb-3">
    <div class="card-body">
        <ol>
            <li>Muat turun templat dan buka dalam Excel.</li>
            <li>Isi seorang pelajar pada setiap baris (maksimum {{ \App\Support\StudentImport::MAX_ROWS }}). Kod program yang boleh digunakan: <strong>{{ $programmes->pluck('code')->implode(', ') ?: 'tiada' }}</strong>.</li>
            <li>Simpan sebagai <strong>CSV</strong>, kemudian muat naik di sini.</li>
        </ol>
        <a href="{{ route('students.import.template') }}" class="btn btn-outline-primary mb-3"><i class="bi bi-download"></i> Muat turun templat</a>
        <form method="POST" action="{{ route('students.import.store') }}" enctype="multipart/form-data" class="row g-2"
              onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='Sedang memproses...'">
            @csrf
            <div class="col-md-9">
                <input type="file" name="file" accept=".csv,.txt" class="form-control @error('file') is-invalid @enderror" aria-label="Fail CSV" required>
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3"><button class="btn btn-primary w-100"><i class="bi bi-upload"></i> Import</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Contoh isi fail</strong></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr>@foreach(\App\Support\StudentImport::COLUMNS as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
            <tbody><tr><td>Ahmad Faiz bin Ali</td><td>ahmad@contoh.test</td><td>2023123456</td><td>030101101234</td><td>{{ $programmes->first()?->code ?? 'CS110' }}</td><td>4</td><td>0123456789</td></tr></tbody>
        </table>
    </div>
</div>
@endsection
