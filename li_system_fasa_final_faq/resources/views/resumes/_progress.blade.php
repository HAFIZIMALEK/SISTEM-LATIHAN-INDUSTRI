{{-- Meter kemajuan resume. $progress = ResumeProgress::for(...) --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong><i class="bi bi-speedometer2 me-2"></i>Kemajuan resume</strong>
            <span class="badge bg-{{ $progress['complete'] ? 'success' : 'warning text-dark' }}">{{ $progress['percent'] }}%</span>
        </div>
        <div class="progress mb-3" role="progressbar" aria-valuenow="{{ $progress['percent'] }}" aria-valuemin="0" aria-valuemax="100" style="height:10px">
            <div class="progress-bar bg-{{ $progress['complete'] ? 'success' : 'warning' }}" style="width: {{ $progress['percent'] }}%"></div>
        </div>
        <div class="row g-1 small">
            @foreach($progress['items'] as $item)
                <div class="col-md-6">
                    <i class="bi {{ $item['done'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} me-1"></i>{{ $item['label'] }}
                </div>
            @endforeach
        </div>
        <div class="small mt-2 {{ $progress['complete'] ? 'text-success' : 'text-muted' }}">
            {{ $progress['complete'] ? 'Resume lengkap. Anda boleh membuat permohonan penempatan LI.' : 'Butang permohonan aktif selepas resume mencapai 100%.' }}
        </div>
    </div>
</div>
