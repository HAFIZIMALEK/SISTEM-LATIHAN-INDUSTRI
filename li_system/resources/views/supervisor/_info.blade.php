{{-- Maklumat pelajar dalam tiga kumpulan. Sengaja tanpa No. KP, tarikh lahir, alamat rumah, CGPA dan elaun. --}}
@php
    $s = $p->student;
    $groups = [
        'Pengajian' => ['bi-mortarboard', [
            'No. pelajar' => $s->student_no,
            'Program' => $s->programme,
            'Tahun / semester' => $s->semester ? 'Tahun '.(int) ceil($s->semester / 2).', semester '.$s->semester : null,
        ]],
        'Hubungi' => ['bi-telephone', [
            'Telefon pelajar' => $s->phone,
            'Emel pelajar' => $s->user->email,
            'Koordinator LI' => $p->coordinator?->name,
            'Emel koordinator' => $p->coordinator?->email,
        ]],
        'Latihan industri' => ['bi-briefcase', [
            'Jawatan' => $p->job_title,
            'Jabatan' => $p->department,
            'Tempoh' => $p->start_date->format('d/m/Y').' - '.$p->end_date->format('d/m/Y').' ('.$p->total_weeks.' minggu)',
            'Penyelia dinamakan' => $p->supervisor_name,
        ]],
    ];
@endphp
<div class="sv-groups">
    @foreach($groups as $title => [$icon, $rows])
        <section>
            <h3><i class="bi {{ $icon }}"></i> {{ $title }}</h3>
            <dl>
                @foreach($rows as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>@if(blank($value))-@elseif(str_starts_with($label, 'Emel'))<a href="mailto:{{ $value }}">{{ $value }}</a>@elseif(str_starts_with($label, 'Telefon'))<a href="tel:{{ preg_replace('/[^\d+]/', '', $value) }}">{{ $value }}</a>@else{{ $value }}@endif</dd></div>
                @endforeach
            </dl>
        </section>
    @endforeach
    <section class="wide"><h3><i class="bi bi-list-check"></i> Skop kerja</h3><p class="mb-0">{!! nl2br(e($p->job_scope)) !!}</p></section>
</div>
