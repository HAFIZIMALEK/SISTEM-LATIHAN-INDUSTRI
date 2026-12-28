@extends('layouts.app')
@section('title', 'Butiran Permohonan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Butiran Permohonan LI
        <span class="badge bg-{{ $placement->status_badge }} fs-6">{{ ucfirst($placement->status) }}</span></h4>
    <div class="d-flex gap-2">
        <a href="{{ route('placements.index') }}" class="btn btn-outline-secondary">Kembali</a>
        {{-- Pelajar guna butang di bahagian "Langkah seterusnya"; butang atas untuk kakitangan (dan permohonan ditolak) --}}
        @if(auth()->user()->isStaff() || $placement->status === 'rejected')
        <a href="{{ route('placements.pdf', $placement) }}" download class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Surat LI (PDF)</a>
        @endif
        @if(! auth()->user()->isStaff() && $placement->status === 'pending')
            <a href="{{ route('placements.edit', $placement) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Kemaskini</a>
        @endif
        @if($placement->status === 'approved')
            @if(auth()->user()->isStaff())<a href="{{ route('interviews.create', ['placement' => $placement->id]) }}" class="btn btn-primary"><i class="bi bi-chat-dots"></i> Temu bual SV</a>@endif
            <a href="{{ route('placements.logbooks.index', $placement) }}" class="btn btn-success"><i class="bi bi-journal-text"></i> Logbook</a>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><strong>Maklumat pelajar</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $placement->student->user->name }}</dd>
                    <dt class="col-sm-4">No. pelajar</dt><dd class="col-sm-8">{{ $placement->student->student_no }}</dd>
                    <dt class="col-sm-4">Program</dt><dd class="col-sm-8">{{ $placement->student->programme }}</dd>
                    <dt class="col-sm-4">Telefon</dt><dd class="col-sm-8">{{ $placement->student->phone }}</dd>
                    <dt class="col-sm-4">Emel</dt><dd class="col-sm-8">{{ $placement->student->user->email }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><strong>Maklumat syarikat</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Syarikat</dt><dd class="col-sm-8">{{ $placement->company->name }}</dd>
                    <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8">{{ $placement->company->address }}, {{ $placement->company->city }}, {{ $placement->company->state }}</dd>
                    <dt class="col-sm-4">Pegawai</dt><dd class="col-sm-8">{{ $placement->company->contact_person }}</dd>
                    <dt class="col-sm-4">Telefon</dt><dd class="col-sm-8">{{ $placement->company->contact_phone }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card">
            <div class="card-header"><strong>Butiran penempatan</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Jabatan</dt><dd class="col-sm-9">{{ $placement->department ?? '-' }}</dd>
                    <dt class="col-sm-3">Jawatan</dt><dd class="col-sm-9">{{ $placement->job_title }}</dd>
                    <dt class="col-sm-3">Skop tugas</dt><dd class="col-sm-9">{!! nl2br(e($placement->job_scope)) !!}</dd>
                    <dt class="col-sm-3">Semester</dt><dd class="col-sm-9">{{ $placement->semester?->name ?? '-' }}</dd>
                    <dt class="col-sm-3">Koordinator</dt><dd class="col-sm-9">{{ $placement->coordinator?->name ?? '-' }}</dd>
                    <dt class="col-sm-3">Tempoh</dt>
                    <dd class="col-sm-9">{{ $placement->start_date->format('d/m/Y') }} - {{ $placement->end_date->format('d/m/Y') }} ({{ $placement->total_weeks }} minggu)</dd>
                    <dt class="col-sm-3">Elaun</dt><dd class="col-sm-9">{{ $placement->allowance !== null ? 'RM '.number_format($placement->allowance, 2) : '-' }}</dd>
                    <dt class="col-sm-3">Penyelia industri</dt>
                    <dd class="col-sm-9">{{ $placement->supervisor_name }} &middot; {{ $placement->supervisor_email }} &middot; {{ $placement->supervisor_phone }}</dd>
                    <dt class="col-sm-3">Catatan koordinator</dt><dd class="col-sm-9">{{ $placement->remarks ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    @if(! auth()->user()->isStaff() && $placement->status !== 'rejected')
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header"><strong>Langkah seterusnya: hantar permohonan kepada syarikat</strong></div>
            <div class="card-body">
                <ol class="mb-3">
                    <li>Semak butiran permohonan di atas.</li>
                    <li>Muat turun <strong>Surat LI (PDF)</strong>.</li>
                    <li>Emel surat tersebut kepada syarikat. {{ $placement->coordinator ? $placement->coordinator->name.' akan di-CC.' : '' }}</li>
                </ol>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <a href="{{ route('placements.pdf', $placement) }}" download id="letterBtn" class="btn btn-outline-danger">
                        <i class="bi bi-download"></i> Muat turun Surat LI (PDF)
                    </a>
                    <a id="emailBtn" style="--bs-btn-disabled-bg:#8f8187;--bs-btn-disabled-border-color:#8f8187" data-href="{{ route('placements.email', $placement) }}"
                       @if($placement->letter_downloaded_at) href="{{ route('placements.email', $placement) }}" @else aria-disabled="true" @endif
                       class="btn btn-primary {{ $placement->letter_downloaded_at ? '' : 'disabled' }}">
                        <i class="bi bi-envelope"></i> Emel syarikat
                    </a>
                </div>
                <div class="small text-muted mt-2" id="emailHint">
                    @if($placement->emailed_at)
                        <i class="bi bi-check-circle"></i> Emel telah dihantar pada {{ $placement->emailed_at->timezone('Asia/Kuala_Lumpur')->format('d/m/Y H:i') }}.
                    @elseif(! $placement->letter_downloaded_at)
                        Butang emel akan dibuka selepas anda memuat turun surat.
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
    // Buka butang emel sebaik sahaja pelajar menekan mana-mana butang muat turun surat
    document.addEventListener('click', function (e) {
        if (!e.target.closest('a[href="{{ route('placements.pdf', $placement) }}"]')) return;
        var btn = document.getElementById('emailBtn');
        btn.href = btn.dataset.href;
        btn.classList.remove('disabled');
        btn.removeAttribute('aria-disabled');
    });
    </script>
    @endif

    @if(auth()->user()->isStaff())
    <div class="col-12">
        <div class="card border-primary">
            <div class="card-header"><strong>Semakan koordinator</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('placements.review', $placement) }}" class="row g-3">
                    @csrf @method('PATCH')
                    <div class="col-md-3">
                        <label class="form-label" for="status">Status</label>
                        <select name="status" id="status" class="form-select">
                            @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $v => $l)
                                <option value="{{ $v }}" @selected($placement->status === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="remarks">Catatan</label>
                        <input type="text" name="remarks" id="remarks" value="{{ old('remarks', $placement->remarks) }}" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @if($placement->isSupervisable())
    <div class="col-12" id="akses-sv">
        <div class="card">
            <div class="card-header"><strong>Akses portal SV</strong></div>
            <div class="card-body">
                @error('sv_email')<div class="alert alert-danger">{{ $message }}</div>@enderror
                @include('supervisor-access._status', ['p' => $placement])
            </div>
        </div>
    </div>
    @endif
    @endif
</div>

<div class="card mt-3">
    <div class="card-body d-flex align-items-center gap-3 flex-wrap">
        <img src="{{ \App\Support\Qr::dataUri(route('placements.verify', $placement->verify_token), 5) }}" width="110" height="110" alt="Kod QR pengesahan">
        <div>
            <strong><i class="bi bi-qr-code me-1"></i> Kod QR pengesahan surat</strong>
            <div class="small text-muted">Kod ini turut dicetak pada surat PDF. Sesiapa yang mengimbasnya boleh mengesahkan keaslian surat.</div>
            <a href="{{ route('placements.verify', $placement->verify_token) }}" target="_blank" class="small">Buka halaman pengesahan</a>
        </div>
    </div>
</div>
@endsection
