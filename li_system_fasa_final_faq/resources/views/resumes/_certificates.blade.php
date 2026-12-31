{{-- Sijil disulitkan. $resume, $canManage (pemilik), $max --}}
<div class="card mb-4" id="sijil">
    <div class="card-header"><strong><i class="bi bi-patch-check-fill me-2"></i>Sijil <span class="text-muted fw-normal small">&middot; disulitkan, maks {{ $max }}</span></strong></div>
    <div class="card-body">
        @forelse($resume->certificates as $cert)
            <div class="d-flex justify-content-between align-items-center border rounded-3 p-2 px-3 mb-2">
                <div>
                    <i class="bi bi-lock-fill text-muted me-1"></i><strong>{{ $cert->title }}</strong>
                    <div class="small text-muted">{{ $cert->issuer ?: '-' }}@if($cert->issued_year) &middot; {{ $cert->issued_year }}@endif &middot; {{ $cert->original_name }} ({{ number_format($cert->size / 1024, 0) }} KB)</div>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('certificates.show', $cert) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                    @if($canManage)
                        <form method="POST" action="{{ route('certificates.destroy', $cert) }}" onsubmit="return confirm('Padam sijil ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Padam"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-muted small mb-2">Belum ada sijil dimuat naik.</div>
        @endforelse

        @if($canManage)
            @if(! $resume->exists)
                <div class="alert alert-light small mb-0">Simpan resume anda dahulu untuk memuat naik sijil.</div>
            @elseif($resume->certificates->count() < $max)
                <form method="POST" action="{{ route('certificates.store') }}" enctype="multipart/form-data" class="row g-2 mt-2">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label" for="cert_title">Nama sijil</label>
                        <input type="text" id="cert_title" name="title" maxlength="150" value="{{ old('title') }}" required class="form-control @error('title') is-invalid @enderror">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="cert_issuer">Pengeluar</label>
                        <input type="text" id="cert_issuer" name="issuer" maxlength="150" value="{{ old('issuer') }}" class="form-control @error('issuer') is-invalid @enderror">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="cert_year">Tahun</label>
                        <input type="number" id="cert_year" name="issued_year" min="1950" max="2100" value="{{ old('issued_year') }}" class="form-control @error('issued_year') is-invalid @enderror">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="cert_file">Fail (PDF/JPG/PNG, maks 3MB)</label>
                        <input type="file" id="cert_file" name="file" accept=".pdf,.jpg,.jpeg,.png" required class="form-control @error('file') is-invalid @enderror">
                        @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12 text-end"><button class="btn btn-outline-primary"><i class="bi bi-upload"></i> Muat naik sijil</button></div>
                </form>
            @endif
        @endif
    </div>
</div>
