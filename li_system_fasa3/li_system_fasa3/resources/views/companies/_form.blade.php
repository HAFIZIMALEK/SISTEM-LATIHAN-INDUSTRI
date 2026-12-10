@php $c = $company ?? null; @endphp
<div class="row g-3">
    @php
        $fields = [
            ['name', 'Nama syarikat', 'text', 8, true],
            ['industry', 'Industri', 'text', 4, false],
            ['city', 'Bandar', 'text', 6, true],
            ['state', 'Negeri', 'text', 6, true],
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
    <div class="col-12">
        <label class="form-label" for="address">Alamat</label>
        <textarea id="address" name="address" rows="2" required
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $c?->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
