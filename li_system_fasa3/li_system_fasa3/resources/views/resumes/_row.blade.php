{{-- Satu baris repeater. $section, $index ('__i__' untuk templat JS), $fields, $values --}}
<div class="repeat-row border rounded-3 p-3 mb-2 bg-white" data-row>
    <div class="row g-2 align-items-start">
        @foreach($fields as $f)
            @php
                $key = $f['name'];
                $id = "{$section}_{$index}_{$key}";
                $val = $values[$key] ?? '';
                $err = "{$section}.{$index}.{$key}";
            @endphp
            <div class="col-md-{{ $f['col'] }}">
                <label class="form-label" for="{{ $id }}">{{ $f['label'] }}</label>
                @if(($f['type'] ?? 'text') === 'textarea')
                    <textarea id="{{ $id }}" name="{{ $section }}[{{ $index }}][{{ $key }}]" rows="2" maxlength="{{ $f['max'] ?? 300 }}"
                              placeholder="{{ $f['ph'] ?? '' }}" class="form-control @error($err) is-invalid @enderror">{{ $val }}</textarea>
                @else
                    <input type="{{ $f['type'] ?? 'text' }}" id="{{ $id }}" name="{{ $section }}[{{ $index }}][{{ $key }}]" value="{{ $val }}"
                           @if(($f['type'] ?? '') === 'number') min="1950" max="2100" @endif
                           placeholder="{{ $f['ph'] ?? '' }}" class="form-control @error($err) is-invalid @enderror">
                @endif
                @error($err) <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div class="col text-end" style="flex:0 0 auto;margin-left:auto;padding-top:1.7rem">
            <button type="button" class="btn btn-sm btn-outline-danger" data-remove title="Buang"><i class="bi bi-trash"></i></button>
        </div>
    </div>
</div>
