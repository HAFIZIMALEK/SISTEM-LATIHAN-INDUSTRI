@php $i = $interview ?? null; $mode = old('mode', $i?->mode ?? 'online'); @endphp
<div class="col-sm-6">
    <label class="form-label" for="date">Tarikh</label>
    <input type="date" id="date" name="date" required min="{{ today()->format('Y-m-d') }}" value="{{ old('date', $i?->scheduled_at->format('Y-m-d')) }}" class="form-control @error('date') is-invalid @enderror">
    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-sm-6">
    <label class="form-label" for="time">Masa (waktu Malaysia)</label>
    <input type="time" id="time" name="time" required value="{{ old('time', $i?->scheduled_at->format('H:i')) }}" class="form-control @error('time') is-invalid @enderror">
    @error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-12">
    <span class="form-label d-block">Cara temu bual</span>
    @foreach(\App\Models\Interview::MODES as $key => [$label, $icon])
        <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="mode" id="mode_{{ $key }}" value="{{ $key }}" required @checked($mode === $key)><label class="form-check-label" for="mode_{{ $key }}"><i class="bi {{ $icon }}"></i> {{ $label }}</label></div>
    @endforeach
    @error('mode')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
<div class="col-12">
    <label class="form-label" for="location" id="locationLabel">Pautan mesyuarat</label>
    <input type="text" id="location" name="location" required maxlength="500" value="{{ old('location', $i?->location) }}" class="form-control @error('location') is-invalid @enderror">
    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="col-12">
    <label class="form-label" for="agenda">Perkara yang ingin dibincangkan (pilihan, SV akan nampak)</label>
    <textarea id="agenda" name="agenda" rows="3" maxlength="1000" class="form-control @error('agenda') is-invalid @enderror">{{ old('agenda', $i?->agenda) }}</textarea>
    @error('agenda')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<script>
(function () {
    var L = {online: ['Pautan mesyuarat', 'https://meet.google.com/...'], phone: ['No. telefon untuk dihubungi', 'cth. 013-1234567'], onsite: ['Tempat', 'cth. Bilik mesyuarat, Tingkat 5']};
    function sync() {
        var m = document.querySelector('[name=mode]:checked'); if (!m) return;
        document.getElementById('locationLabel').textContent = L[m.value][0];
        document.getElementById('location').placeholder = L[m.value][1];
    }
    document.querySelectorAll('[name=mode]').forEach(function (r) { r.addEventListener('change', sync); }); sync();
})();
</script>
