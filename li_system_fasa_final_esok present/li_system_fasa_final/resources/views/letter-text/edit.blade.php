@extends('layouts.app')
@section('title', 'Ayat Surat')

@section('content')
<div class="dash-head">
    <div><h1>Ayat surat permohonan</h1><p>Ubah ayat dalam surat LI. Admin dan koordinator boleh mengubahnya; semua surat baharu akan menggunakan ayat ini.</p></div>
    <div class="dash-actions">
        @if(auth()->user()->isAdmin())<a href="{{ route('admin.letter.edit') }}" class="btn-pill ghost"><i class="bi bi-image"></i> Letterhead &amp; tandatangan</a>@endif
        <a href="{{ route('letter-text.preview') }}" target="_blank" class="btn-pill dark"><i class="bi bi-eye"></i> Pratonton surat (PDF)</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <form method="POST" action="{{ route('letter-text.update') }}" class="glass" id="textForm">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="subject_line">Tajuk surat</label>
                <textarea id="subject_line" name="subject_line" rows="2" required maxlength="500" class="form-control lt @error('subject_line') is-invalid @enderror">{{ old('subject_line', $s->text('subject_line')) }}</textarea>
                @error('subject_line') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="opening_line">Ayat pembuka</label>
                <textarea id="opening_line" name="opening_line" rows="1" required maxlength="500" class="form-control lt @error('opening_line') is-invalid @enderror">{{ old('opening_line', $s->text('opening_line')) }}</textarea>
                @error('opening_line') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="body_paragraphs">Perenggan (dinomborkan bermula 2)</label>
                <textarea id="body_paragraphs" name="body_paragraphs" rows="16" required maxlength="6000" class="form-control lt @error('body_paragraphs') is-invalid @enderror">{{ old('body_paragraphs', $s->text('body_paragraphs')) }}</textarea>
                @error('body_paragraphs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text">Asingkan setiap perenggan dengan <strong>satu baris kosong</strong>. Taip <code>**teks**</code> untuk cetak tebal.</div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="closing_line">Ayat penutup (sebelum "Yang benar,")</label>
                <textarea id="closing_line" name="closing_line" rows="1" required maxlength="500" class="form-control lt @error('closing_line') is-invalid @enderror">{{ old('closing_line', $s->text('closing_line')) }}</textarea>
                @error('closing_line') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-primary rounded-pill px-4">Simpan ayat surat</button>
                <button type="submit" form="resetForm" class="btn btn-outline-secondary rounded-pill px-4" onclick="return confirm('Pulihkan semua ayat kepada ayat asal templat UiTM?')">Pulihkan ayat asal</button>
            </div>
        </form>
        <form id="resetForm" method="POST" action="{{ route('letter-text.reset') }}">@csrf</form>
    </div>

    <div class="col-xl-5 d-grid gap-4 align-content-start">
        <section class="glass">
            <h3 class="panel-title mb-1">Placeholder</h3>
            <p class="panel-sub">Klik untuk masukkan ke dalam kotak yang sedang dipilih. Nilainya diisi automatik bagi setiap pelajar.</p>
            <div class="d-flex flex-wrap gap-2">
                @foreach($placeholders as $key => $label)
                    <button type="button" class="ph-chip" data-ph="{{ '{'.$key.'}' }}" title="{{ $label }}">{{ '{'.$key.'}' }}</button>
                @endforeach
            </div>
        </section>

        <section class="glass">
            <h3 class="panel-title mb-1">Pratonton ringkas</h3>
            <p class="panel-sub">Menggunakan data contoh. Pratonton PDF penuh selepas simpan.</p>
            <div class="letter-prev" id="prev"></div>
        </section>
    </div>
</div>

<script>
(function () {
    var sample = {
        nama_pelajar: 'Ahmad Faiz bin Ali', no_pelajar: '2023123456', no_kp: '030101-10-1234', program: 'CS110 - Diploma in Information Management',
        syarikat: 'Syarikat Contoh Sdn Bhd', bandar: 'Kuala Lumpur', alamat_syarikat: 'Jalan Contoh 1, Kuala Lumpur', jawatan: 'Web Developer',
        tarikh_mula: '1 Mac 2027', tarikh_tamat: '13 Ogos 2027', minggu: '24',
        institusi: @json($s->institution_name), fakulti: @json($s->faculty_name ?: $s->institution_name), kod_kursus: @json($s->course_code),
        pegawai: 'Koordinator LI', telefon_pegawai: '03-0000 0000', emel_pegawai: 'li@contoh.edu.my',
        hubungi: '<strong>Koordinator LI</strong> di talian 03-0000 0000 atau emel <strong>li@contoh.edu.my</strong>'
    };
    function esc(t) { return t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fill(t) {
        // Tebal pada templat dahulu, kemudian isi placeholder ('hubungi' ialah HTML selamat)
        var h = esc(t).replace(/\*\*(.+?)\*\*/gs, '<strong>$1</strong>');
        h = h.replace(/\{([a-z_]+)\}/g, function (m, k) { return k in sample ? (k === 'hubungi' ? sample[k] : esc(String(sample[k]))) : m; });
        return h.replace(/\n/g, '<br>');
    }
    var f = function (id) { return document.getElementById(id).value; };
    function render() {
        var paras = f('body_paragraphs').trim().split(/\n{2,}/).filter(function (p) { return p.trim(); });
        document.getElementById('prev').innerHTML =
            '<p class="sj">' + fill(f('subject_line')) + '</p><p>' + fill(f('opening_line')) + '</p>' +
            paras.map(function (p, i) { return '<p><span class="n">' + (i + 2) + '.</span>' + fill(p) + '</p>'; }).join('') +
            '<p>' + fill(f('closing_line')) + '</p>';
    }
    var last = document.getElementById('body_paragraphs');
    document.querySelectorAll('textarea.lt').forEach(function (t) {
        t.addEventListener('focus', function () { last = t; });
        t.addEventListener('input', render);
    });
    document.querySelectorAll('.ph-chip').forEach(function (b) {
        b.addEventListener('click', function () {
            var a = last, s = a.selectionStart, e = a.selectionEnd, ph = b.dataset.ph;
            a.value = a.value.slice(0, s) + ph + a.value.slice(e);
            a.focus(); a.selectionStart = a.selectionEnd = s + ph.length; render();
        });
    });
    render();
})();
</script>
@endsection
