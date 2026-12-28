{{-- Akses portal SV (kakitangan sahaja) --}}
<div class="card mt-3" id="sv">
    <div class="card-header"><strong><i class="bi bi-person-check me-2"></i>Akses portal SV syarikat</strong></div>
    <div class="card-body">
        <p>SV yang diberi akses boleh melihat <strong>semua pelajar yang diluluskan di {{ $company->name }}</strong> dan mengesahkan logbook mereka. Pastikan emel itu benar-benar milik SV, kerana ia diisi oleh pelajar.</p>

        @foreach($supervisors as $sv)
            <div class="border-top py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong>{{ $sv->name }}</strong>
                        <span class="badge bg-{{ $sv->isActive() ? 'success' : 'secondary' }} ms-1">{{ $sv->isActive() ? 'Aktif hingga '.$sv->expires_at->format('d/m/Y') : 'Tidak aktif' }}</span>
                        <div class="small text-muted">{{ $sv->email }} &middot; {{ $sv->last_access_at ? 'Terakhir masuk '.$sv->last_access_at->timezone('Asia/Kuala_Lumpur')->format('d/m/Y H:i') : 'Belum pernah masuk' }}</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('companies.supervisors.send', [$company, $sv]) }}">@csrf<button class="btn btn-sm btn-primary"><i class="bi bi-send"></i> {{ $sv->isActive() ? 'Hantar semula' : 'Aktifkan & hantar' }}</button></form>
                        @if($sv->isActive())
                            <form method="POST" action="{{ route('companies.supervisors.revoke', [$company, $sv]) }}" onsubmit="return confirm('Batalkan akses SV ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Batalkan</button></form>
                        @else
                            <form method="POST" action="{{ route('companies.supervisors.destroy', [$company, $sv]) }}" onsubmit="return confirm('Buang SV ini daripada senarai?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" aria-label="Buang {{ $sv->name }}"><i class="bi bi-trash"></i> Buang</button></form>
                        @endif
                    </div>
                </div>
                @if($sv->isActive())
                    <div class="input-group input-group-sm mt-2">
                        <input type="text" readonly class="form-control" value="{{ $sv->link() }}" aria-label="Pautan portal {{ $sv->name }}" onfocus="this.select()">
                        <button type="button" class="btn btn-outline-secondary" onclick="var b=this,i=b.previousElementSibling;i.select();(navigator.clipboard?navigator.clipboard.writeText(i.value):Promise.resolve(document.execCommand('copy'))).then(function(){b.textContent='Disalin'})">Salin pautan</button>
                    </div>
                @endif
            </div>
        @endforeach

        @foreach($supervisorCandidates as $p)
            <form method="POST" action="{{ route('companies.supervisors.store', $company) }}" class="border-top py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                @csrf
                <input type="hidden" name="sv_name" value="{{ $p->supervisor_name }}">
                <input type="hidden" name="sv_email" value="{{ $p->supervisor_email }}">
                <div><strong>{{ $p->supervisor_name }}</strong> <span class="badge bg-warning ms-1">Belum diberi akses</span>
                    <div class="small text-muted">{{ $p->supervisor_email }} &middot; diisi oleh {{ $p->student->user->name }}</div></div>
                <button class="btn btn-sm btn-success"><i class="bi bi-check2"></i> Beri akses & hantar pautan</button>
            </form>
        @endforeach

        <form method="POST" action="{{ route('companies.supervisors.store', $company) }}" class="border-top pt-3 row g-2 align-items-end">
            @csrf
            <div class="col-md-4"><label class="form-label" for="sv_name">Nama SV lain</label>
                <input type="text" id="sv_name" name="sv_name" required maxlength="120" value="{{ old('sv_name') }}" class="form-control @error('sv_name') is-invalid @enderror"></div>
            <div class="col-md-5"><label class="form-label" for="sv_email">Emel</label>
                <input type="email" id="sv_email" name="sv_email" required maxlength="255" value="{{ old('sv_email') }}" class="form-control @error('sv_email') is-invalid @enderror"></div>
            <div class="col-md-3"><button class="btn btn-outline-primary w-100">Beri akses</button></div>
            @foreach(['sv_name', 'sv_email'] as $f)@error($f)<div class="col-12 text-danger small">{{ $message }}</div>@enderror @endforeach
        </form>
    </div>
</div>
