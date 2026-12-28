{{-- Jemputan temu bual daripada koordinator --}}
<h2 class="h5 mb-3">Temu bual dengan koordinator</h2>
@foreach($interviews as $i)
    @php $bag = $errors->getBag('interview'.$i->id); @endphp
    <section class="glass sv-iv mb-3" id="interview-{{ $i->id }}">
        <div class="min-w-0">
            <span class="badge bg-{{ ['proposed' => 'warning', 'confirmed' => 'success', 'reschedule' => 'info'][$i->status] }} mb-2">{{ ['proposed' => 'Perlu jawapan anda', 'confirmed' => 'Anda telah sahkan', 'reschedule' => 'Menunggu masa baharu daripada koordinator'][$i->status] }}</span>
            <strong class="d-block fs-5">{{ $i->whenLabel() }}</strong>
            <div>Tentang {{ $i->placement->student->user->name }}@if($i->interviewer), bersama {{ $i->interviewer->name }}@endif</div>
            <div class="text-break mt-1"><i class="bi {{ $i->modeIcon() }}"></i> {{ $i->modeLabel() }}: @if($i->mode === 'online')<a href="{{ $i->location }}" target="_blank" rel="noopener noreferrer">{{ $i->location }}</a>@else{{ $i->location }}@endif</div>
            @if($i->agenda)<div class="mt-2"><span class="small text-muted">Perkara dibincang</span><br>{!! nl2br(e($i->agenda)) !!}</div>@endif
            @if($i->status === 'reschedule')<div class="mt-2"><span class="small text-muted">Mesej anda</span><br>{!! nl2br(e($i->sv_note)) !!}</div>@endif
        </div>
        @if($i->status !== 'reschedule')
        <div>
            @if($i->status === 'proposed')
            <form method="POST" action="{{ route('sv.interview', $i->id) }}" class="mb-2">
                @csrf @method('PATCH')
                <input type="hidden" name="seen" value="{{ $i->scheduled_at->format('Y-m-d H:i') }}">
                <button name="action" value="confirm" class="btn btn-success w-100"><i class="bi bi-check2"></i> Sahkan masa ini</button>
            </form>
            @endif
            <details @if($bag->has('sv_note')) open @endif>
                <summary class="btn btn-outline-secondary w-100">Minta masa lain</summary>
                <form method="POST" action="{{ route('sv.interview', $i->id) }}" class="mt-2">
                    @csrf @method('PATCH')
                    <input type="hidden" name="seen" value="{{ $i->scheduled_at->format('Y-m-d H:i') }}">
                    <label class="form-label" for="n{{ $i->id }}">Masa yang sesuai untuk anda</label>
                    <textarea id="n{{ $i->id }}" name="sv_note" rows="3" required maxlength="500" class="form-control mb-2" placeholder="cth. Khamis selepas 2 petang">{{ $bag->any() ? old('sv_note') : '' }}</textarea>
                    @if($bag->has('sv_note'))<div class="text-danger small mb-2">{{ $bag->first('sv_note') }}</div>@endif
                    <button name="action" value="reschedule" class="btn btn-primary w-100">Hantar kepada koordinator</button>
                </form>
            </details>
        </div>
        @endif
    </section>
@endforeach
<h2 class="h5 mb-3 mt-4">Senarai pelajar</h2>
<style>
.sv-iv{display:grid;grid-template-columns:minmax(0,1fr) 260px;gap:1.4rem;align-items:start;scroll-margin-top:5.5rem}
.sv-iv details>summary{list-style:none}.sv-iv details>summary::-webkit-details-marker{display:none}
@media (max-width:767.98px){.sv-iv{grid-template-columns:1fr;gap:1rem}}
</style>
