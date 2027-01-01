@php
    $c = $company ?? null;
    $states = config('malaysia.states');
    $oldState = old('state', $c?->state);
    $oldDistrict = old('district', $c?->district);
@endphp
<div class="row g-3">
    @php
        $fields = [
            ['name', 'Nama syarikat', 'text', 8, true],
            ['industry', 'Industri', 'text', 4, false],
            ['contact_person', 'Pegawai untuk dihubungi', 'text', 4, true],
            ['contact_email', 'Emel', 'email', 4, true],
            ['contact_phone', 'No. telefon', 'text', 4, true],
        ];
    @endphp
    @foreach($fields as [$f, $label, $type, $col, $req])
        <div class="col-md-{{ $col }}">
            <label class="form-label" for="{{ $f }}">{{ $label }}</label>
            <input type="{{ $type }}" id="{{ $f }}" name="{{ $f }}" value="{{ old($f, $c?->{$f}) }}"
                   class="form-control @error($f) is-invalid @enderror" @if($req) required @endif>
            @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach

    {{-- Alamat berstandard: Alamat 1, Alamat 2, Poskod, Bandar, Daerah, Negeri --}}
    <div class="col-12 mt-4">
        <h6 class="mb-0">Alamat syarikat</h6>
        <small class="text-muted">Isi mengikut format alamat surat-menyurat rasmi.</small>
    </div>
    <div class="col-12">
        <label class="form-label" for="address">Alamat 1</label>
        <input type="text" id="address" name="address" maxlength="255" required
               placeholder="No. lot / unit, nama bangunan, nama jalan"
               value="{{ old('address', $c?->address) }}"
               class="form-control @error('address') is-invalid @enderror">
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="address_line2">Alamat 2 <span class="text-muted fw-normal">(pilihan)</span></label>
        <input type="text" id="address_line2" name="address_line2" maxlength="255"
               placeholder="Taman / kawasan perindustrian"
               value="{{ old('address_line2', $c?->address_line2) }}"
               class="form-control @error('address_line2') is-invalid @enderror">
        @error('address_line2') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="postcode">Poskod</label>
        <input type="text" id="postcode" name="postcode" required inputmode="numeric"
               maxlength="5" pattern="\d{5}" placeholder="cth. 43000" title="Poskod mestilah 5 digit"
               value="{{ old('postcode', $c?->postcode) }}"
               class="form-control @error('postcode') is-invalid @enderror">
        @error('postcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="city">Bandar</label>
        <input type="text" id="city" name="city" maxlength="80" required placeholder="cth. Kajang"
               value="{{ old('city', $c?->city) }}"
               class="form-control @error('city') is-invalid @enderror">
        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="state">Negeri</label>
        <select id="state" name="state" required class="form-select @error('state') is-invalid @enderror">
            <option value="">— Pilih negeri —</option>
            @foreach(array_keys($states) as $s)
                <option value="{{ $s }}" @selected($oldState === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label" for="district">Daerah</label>
        <select id="district" name="district" required class="form-select @error('district') is-invalid @enderror"
                data-selected="{{ $oldDistrict }}">
            <option value="">— Pilih negeri dahulu —</option>
        </select>
        @error('district') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<script>
(() => {
    const districts = @json($states);
    const state = document.getElementById('state');
    const district = document.getElementById('district');
    const postcode = document.getElementById('postcode');

    const fill = (keep) => {
        const list = districts[state.value] || [];
        district.innerHTML = '';
        district.add(new Option(list.length ? '— Pilih daerah —' : '— Pilih negeri dahulu —', ''));
        list.forEach(d => district.add(new Option(d, d, false, d === keep)));
        district.disabled = !list.length;
    };

    state.addEventListener('change', () => fill(''));
    postcode.addEventListener('input', () => { postcode.value = postcode.value.replace(/\D/g, '').slice(0, 5); });
    fill(district.dataset.selected);
})();
</script>
