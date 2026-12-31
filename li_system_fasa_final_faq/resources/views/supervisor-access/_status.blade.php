{{-- Status dan tindakan akses SV bagi satu penempatan. $p mesti mempunyai company.supervisors dimuatkan. --}}
@php
    $company = $p->company;
    $named = $p->namedSupervisor();
    $active = (bool) $named?->isActive();
    $others = $p->otherActiveSupervisors();
    $svName = $named?->name ?? $p->supervisor_name;
    $svEmail = $named?->email ?? $p->supervisor_email;
@endphp
<div class="sva">
    <div class="min-w-0">
        <strong>{{ $svName }}</strong>
        <span class="badge bg-{{ $active ? 'success' : ($named ? 'secondary' : 'warning') }} ms-1">{{ $active ? 'Aktif hingga '.$named->expires_at->format('d/m/Y') : ($named ? 'Tidak aktif' : 'Belum diberi akses') }}</span>
        <div class="small text-muted text-break">{{ $svEmail ?: 'Tiada emel' }}@if($active) &middot; {{ $named->last_access_at ? 'Terakhir masuk '.$named->last_access_at->timezone('Asia/Kuala_Lumpur')->format('d/m/Y H:i') : 'Belum pernah masuk' }}@endif</div>
        @if($others->isNotEmpty())<div class="small text-muted">SV lain yang aktif: {{ $others->pluck('name')->implode(', ') }}</div>@endif
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($active)
            <button type="button" class="btn btn-sm btn-outline-secondary" data-copy="{{ $named->link() }}"><i class="bi bi-link-45deg"></i> <span>Salin pautan</span></button>
            <form method="POST" action="{{ route('companies.supervisors.send', [$company, $named]) }}">@csrf<button class="btn btn-sm btn-outline-primary"><i class="bi bi-send"></i> Hantar semula</button></form>
        @elseif(filled($svEmail))
            <form method="POST" action="{{ $named ? route('companies.supervisors.send', [$company, $named]) : route('companies.supervisors.store', $company) }}"
                  data-confirm="Beri akses kepada {{ $svName }} ({{ $svEmail }})?&#10;&#10;Pastikan emel ini milik SV. Dia akan nampak semua pelajar yang diluluskan di {{ $company->name }}." onsubmit="return confirm(this.dataset.confirm)">
                @csrf
                @unless($named)<input type="hidden" name="sv_name" value="{{ $svName }}"><input type="hidden" name="sv_email" value="{{ $svEmail }}">@endunless
                <button class="btn btn-sm btn-success"><i class="bi bi-check2"></i> {{ $named ? 'Aktifkan' : 'Beri akses' }}</button>
            </form>
        @endif
        <a href="{{ route('companies.show', $company) }}#sv" class="btn btn-sm btn-outline-secondary" title="Tambah, batalkan atau buang SV di {{ $company->name }}">Urus SV</a>
    </div>
</div>
@once
<style>
.sva{display:flex;justify-content:space-between;align-items:center;gap:.7rem 1.2rem;flex-wrap:wrap}
</style>
<script>
document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]'); if (!b) return;
    var done = function () { b.querySelector('span').textContent = 'Disalin'; };
    var manual = function () { window.prompt('Salin pautan ini:', b.dataset.copy); };
    if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done, manual); else manual();
});
</script>
@endonce
