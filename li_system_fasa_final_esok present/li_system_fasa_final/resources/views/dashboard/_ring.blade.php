{{-- Cincin kemajuan beranimasi. Param: $percent (0-100), $label, $avatars (optional array of [initial]) --}}
@php $c = 2 * M_PI * 90; $avatars = $avatars ?? []; $avColors = ['#4877c8', '#17a673', '#e08a3c', '#7c5cf0', '#3b82c4']; @endphp
<div class="ring-wrap">
    <svg viewBox="0 0 210 210" aria-hidden="true">
        <circle class="track" cx="105" cy="105" r="90" fill="none" stroke-width="12"/>
        <circle class="bar" cx="105" cy="105" r="90" fill="none" stroke-width="12"
                style="stroke-dasharray:{{ round($c, 2) }};stroke-dashoffset:{{ round($c, 2) }}"
                data-offset="{{ round($c * (1 - max(0, min(100, $percent)) / 100), 2) }}"/>
    </svg>
    <div class="ring-center"><b data-count="{{ $percent }}" data-suffix="%">{{ $percent }}%</b><span>{{ $label }}</span></div>
    @if(count($avatars))
        <div class="orbit">
            @foreach($avatars as $i => $ini)
                @php $a = deg2rad(-90 + $i * (360 / count($avatars))); @endphp
                <span class="av" style="left:{{ round(50 + cos($a) * 50, 2) }}%;top:{{ round(50 + sin($a) * 50, 2) }}%;background:{{ $avColors[$i % 5] }}">{{ $ini }}</span>
            @endforeach
        </div>
    @endif
</div>
