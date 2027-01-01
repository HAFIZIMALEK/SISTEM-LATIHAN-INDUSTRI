@php $l = $logbook ?? null; @endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="week_no">Minggu ke-</label>
        <input type="number" min="1" max="{{ $placement->total_weeks }}"
               id="week_no" name="week_no"
               value="{{ old('week_no', $l?->week_no ?? $nextWeek ?? 1) }}"
               required class="form-control @error('week_no') is-invalid @enderror">
        @error('week_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Maksimum {{ $placement->total_weeks }} minggu.</div>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="week_start">Tarikh mula minggu</label>
        <input type="date" id="week_start" name="week_start"
               value="{{ old('week_start', $l?->week_start?->format('Y-m-d')) }}"
               required class="form-control @error('week_start') is-invalid @enderror">
        @error('week_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="week_end">Tarikh akhir minggu</label>
        <input type="date" id="week_end" name="week_end"
               value="{{ old('week_end', $l?->week_end?->format('Y-m-d')) }}"
               required class="form-control @error('week_end') is-invalid @enderror">
        @error('week_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="activities">Aktiviti / tugasan minggu ini</label>
        <textarea id="activities" name="activities" rows="5" required
                  class="form-control @error('activities') is-invalid @enderror">{{ old('activities', $l?->activities) }}</textarea>
        @error('activities') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="learning_outcome">Pengalaman / ilmu yang diperoleh</label>
        <textarea id="learning_outcome" name="learning_outcome" rows="3"
                  class="form-control @error('learning_outcome') is-invalid @enderror">{{ old('learning_outcome', $l?->learning_outcome) }}</textarea>
        @error('learning_outcome') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @if($l && $l->images->isNotEmpty())
    <div class="col-12">
        <label class="form-label fw-semibold">Gambar Bukti Sedia Ada</label>

        <div class="d-flex flex-wrap gap-3">
            @foreach($l->images as $image)
                <div>
                    <a href="{{ route('logbooks.image', $image) }}"
                       target="_blank">
                        <img src="{{ route('logbooks.image', $image) }}"
                             alt="Bukti aktiviti"
                             class="rounded border"
                             style="width: 130px; height: 100px; object-fit: cover;">
                    </a>
                </div>
            @endforeach
        </div>

        <small class="text-muted d-block mt-2">
            Gambar sedia ada akan dikekalkan apabila anda menambah gambar baharu.
        </small>
    </div>
@endif
    
    {{-- Optional evidence image upload --}}
    <div class="col-12 mt-4">
        <div class="border rounded-3 p-3">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-images fs-4 text-primary"></i>
                <div>
                    <h6 class="mb-0">Bukti Aktiviti (Evidence)</h6>
                    <small class="text-muted">Muat naik gambar sebagai bukti tugasan anda.</small>
                </div>
                <span class="badge bg-secondary ms-auto">Pilihan</span>
            </div>

            <label for="images" class="form-label fw-semibold">
                Pilih gambar
            </label>

            <input type="file"
                   id="images"
                   name="images[]"
                   class="form-control @error('images.*') is-invalid @enderror"
                   accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                   multiple>

            <div class="form-text">
                Format JPG, JPEG atau PNG. Maksimum 5 MB setiap gambar.
                Anda boleh memilih beberapa gambar sekaligus atau biarkan kosong.
            </div>

            @error('images')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            @error('images.*')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror

            <div id="imagePreview" class="d-flex flex-wrap gap-3 mt-3"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const preview = document.getElementById('imagePreview');

    if (!input || !preview) return;

    let previewUrls = [];

    input.addEventListener('change', function () {
        previewUrls.forEach(url => URL.revokeObjectURL(url));
        previewUrls = [];

        preview.innerHTML = '';

        Array.from(input.files).forEach(file => {
            if (!['image/jpeg', 'image/png'].includes(file.type)) return;

            const wrapper = document.createElement('div');
            wrapper.className = 'text-center';

            const image = document.createElement('img');
            const imageUrl = URL.createObjectURL(file);

            previewUrls.push(imageUrl);

            image.src = imageUrl;
            image.style.width = '110px';
            image.style.height = '90px';
            image.style.objectFit = 'cover';
            image.className = 'rounded border';

            const name = document.createElement('small');
            name.className = 'd-block text-muted mt-1';
            name.textContent = file.name;

            wrapper.appendChild(image);
            wrapper.appendChild(name);
            preview.appendChild(wrapper);
        });
    });
});
</script>
