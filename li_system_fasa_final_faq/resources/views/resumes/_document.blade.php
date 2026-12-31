{{-- Dokumen resume mengikut templat (sidebar biru + kandungan). Digunakan untuk pratonton web ($pdf=false) dan PDF ($pdf=true).
     Susun atur guna <table> supaya serasi dengan dompdf. --}}
@php
    $pdf = $pdf ?? false;
    $font = $pdf ? "'DejaVu Sans', sans-serif" : "'Source Sans 3','Segoe UI',sans-serif";
    $nameParts = preg_split('/\s+/', mb_strtoupper(trim($student->user->name)), 2);
    $photo = $resume->photoDataUri();
    $contact = $resume->contact;
    $yrs = fn ($s, $e) => $s ? $s.' - '.($e ?: 'Present') : '';
    $h = $height ?? ($pdf ? '840pt' : '1122px');
    $fs = $scale ?? ($pdf ? 0.82 : 1); // dompdf: fon DejaVu lebih lebar, kecilkan sedikit
@endphp
<style>
    .rs{width:100%;border-collapse:collapse;table-layout:fixed;font-family:{!! $font !!};color:#2b2f36;font-size:{{ round(12*$fs,1) }}px;line-height:1.45}
    .rs td{vertical-align:top;padding:0}
    .rs-side{width:33%;background:#36597a;color:#fff;padding:36px 22px 30px 22px!important}
    .rs-main{background:#f1f3f7;padding:44px 34px 30px 30px!important}
    .rs-photo{text-align:center;margin-bottom:26px}
    .rs-photo img{width:128px;height:128px;border-radius:64px;border:5px solid #fff}
    .rs-ph{display:inline-block;width:118px;height:118px;border-radius:59px;border:5px solid #fff;background:#4a6f94;color:#fff;font-size:{{ round(44*$fs) }}px;line-height:118px;text-align:center;font-weight:bold}
    @if($pdf)
    /* dompdf tidak memusatkan huruf melalui line-height: guna padding */
    .rs-ph{height:76px;padding-top:42px;line-height:1}
    @endif
    .rs-side h3{margin:22px 0 8px;font-size:{{ round(12*$fs,1) }}px;letter-spacing:1.5px;text-transform:uppercase;color:#fff;border-bottom:1px solid rgba(255,255,255,.35);padding-bottom:5px}
    .rs-side h3:first-of-type{margin-top:0}
    .rs-lbl{font-size:{{ round(9*$fs,1) }}px;color:#b9cde0;text-transform:uppercase;letter-spacing:1px;margin-top:8px}
    .rs-val{font-size:{{ round(11*$fs,1) }}px;word-wrap:break-word}
    .rs-edu{margin-bottom:10px}
    .rs-edu b{display:block;font-size:{{ round(11*$fs,1) }}px}
    .rs-edu span{display:block;color:#d3e0ec;font-size:{{ round(10*$fs,1) }}px}
    .rs-side ul{margin:0;padding-left:16px}
    .rs-side li{margin-bottom:3px;font-size:{{ round(11*$fs,1) }}px}
    .rs-name{font-size:{{ round(36*$fs) }}px;font-weight:bold;line-height:1.05;letter-spacing:1px;margin:0;color:#23272e}
    .rs-head{font-size:{{ round(15*$fs) }}px;color:#36597a;margin:8px 0 22px;font-weight:bold}
    .rs-main h3{margin:20px 0 8px;font-size:{{ round(12*$fs,1) }}px;letter-spacing:1.5px;text-transform:uppercase;color:#23272e;border-bottom:2px solid #36597a;padding-bottom:5px}
    .rs-main p{margin:0;color:#4a505a}
    .rs-exp{border-left:2px solid #36597a;padding:0 0 12px 14px;margin-left:3px}
    .rs-exp:last-child{padding-bottom:0}
    .rs-exp b{display:block;font-size:{{ round(12*$fs,1) }}px;color:#23272e}
    .rs-exp .co{color:#36597a;font-weight:bold;font-size:{{ round(11*$fs,1) }}px}
    .rs-exp .yr{float:right;color:#7a808a;font-size:{{ round(10*$fs,1) }}px}
    .rs-exp p{margin-top:3px;font-size:{{ round(11*$fs,1) }}px}
    .rs-refs{width:100%;border-collapse:collapse;table-layout:fixed}
    .rs-refs td{padding-right:14px;font-size:{{ round(11*$fs,1) }}px;color:#4a505a;word-wrap:break-word}
    .rs-refs b{display:block;color:#23272e;font-size:{{ round(12*$fs,1) }}px}
</style>
<table class="rs" style="height:{{ $h }}">
<tr>
    <td class="rs-side">
        <div class="rs-photo">
            @if($photo)
                <img src="{{ $photo }}" alt="">
            @else
                <span class="rs-ph">{{ mb_substr($nameParts[0], 0, 1) }}</span>
            @endif
        </div>

        <h3>Contact</h3>
        @if($contact?->phone)<div class="rs-lbl">Phone</div><div class="rs-val">{{ $contact->phone }}</div>@endif
        @if($contact?->email)<div class="rs-lbl">Email</div><div class="rs-val">{{ $contact->email }}</div>@endif
        @if($contact?->address)<div class="rs-lbl">Address</div><div class="rs-val">{{ $contact->address }}</div>@endif

        @if($resume->educations->count())
            <h3>Education</h3>
            @foreach($resume->educations as $e)
                <div class="rs-edu">
                    <b>{{ $e->institution }}</b>
                    @if($e->qualification)<span>{{ $e->qualification }}</span>@endif
                    <span>{{ $yrs($e->start_year, $e->end_year) }}</span>
                </div>
            @endforeach
        @endif

        @if($resume->skills->count())
            <h3>Skills</h3>
            <ul>@foreach($resume->skills as $s)<li>{{ $s->name }}</li>@endforeach</ul>
        @endif

        @if($resume->languages->count())
            <h3>Language</h3>
            <ul>@foreach($resume->languages as $l)<li>{{ $l->name }}@if($l->level) <span style="color:#b9cde0">({{ $l->level }})</span>@endif</li>@endforeach</ul>
        @endif
    </td>

    <td class="rs-main">
        <div class="rs-name">{{ $nameParts[0] }}@if(!empty($nameParts[1]))<br>{{ $nameParts[1] }}@endif</div>
        <div class="rs-head">{{ $resume->headline }}</div>

        @if($resume->about)
            <h3 style="margin-top:0">About Me</h3>
            <p>{!! nl2br(e($resume->about)) !!}</p>
        @endif

        @if($resume->projects->count())
            <h3>Projects</h3>
            @foreach($resume->projects as $pr)
                <div class="rs-exp">
                    @if($pr->year)<span class="yr">{{ $pr->year }}</span>@endif
                    <b>{{ $pr->title }}</b>
                    @if($pr->description)<p>{!! nl2br(e($pr->description)) !!}</p>@endif
                </div>
            @endforeach
        @endif

        @if($resume->experiences->count())
            <h3>Experience</h3>
            @foreach($resume->experiences as $x)
                <div class="rs-exp">
                    <span class="yr">{{ $yrs($x->start_year, $x->end_year) }}</span>
                    <b>{{ $x->position }}</b>
                    <span class="co">{{ $x->company }}</span>
                    @if($x->description)<p>{!! nl2br(e($x->description)) !!}</p>@endif
                </div>
            @endforeach
        @endif

        @if($resume->references->count())
            <h3>References</h3>
            <table class="rs-refs"><tr>
                @foreach($resume->references as $r)
                    <td>
                        <b>{{ $r->name }}</b>
                        @if($r->position || $r->company){{ trim($r->position.' / '.$r->company, ' /') }}<br>@endif
                        @if($r->phone)Phone: {{ $r->phone }}<br>@endif
                        @if($r->email)Email: {{ $r->email }}@endif
                    </td>
                @endforeach
                @if($resume->references->count() === 1)<td></td>@endif
            </tr></table>
        @endif
    </td>
</tr>
</table>
