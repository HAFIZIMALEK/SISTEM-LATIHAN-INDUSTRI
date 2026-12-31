<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 1.4cm 2cm 1.6cm 2cm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11.5px; color: #111; line-height: 1.5; margin: 0; }
        table { border-collapse: collapse; }
        .lh { width: 100%; border-bottom: 2px solid #6a1730; padding-bottom: 6px; margin-bottom: 10px; }
        .lh td { vertical-align: middle; }
        .lh .logo { width: 90px; }
        .lh .logo img { max-width: 82px; max-height: 70px; }
        .lh .txt { text-align: right; font-size: 9.5px; color: #333; line-height: 1.35; }
        .lh .inst { font-size: 14px; font-weight: bold; color: #6a1730; }
        .lh .fac { font-size: 10px; font-weight: bold; }
        .banner { width: 100%; margin-bottom: 10px; }
        .meta td { padding: 0 2px; font-size: 11.5px; }
        .meta td.k { width: 90px; }
        p { margin: 0 0 8px 0; text-align: justify; }
        .subject { font-weight: bold; text-transform: uppercase; margin: 12px 0 6px 0; line-height: 1.35; }
        .info td { font-weight: bold; text-transform: uppercase; padding: 1px 0; vertical-align: top; }
        .paras { width: 100%; }
        .paras td { vertical-align: top; padding-bottom: 9px; text-align: justify; }
        .paras td.n { width: 28px; }
        .sign-wrap { width: 100%; margin-top: 4px; }
        .sign-wrap td { vertical-align: top; }
        .sigimg { height: 58px; margin: 2px 0; }
        .note { font-style: italic; margin-top: 18px; }
        .qr { text-align: center; font-size: 7.5px; color: #666; }
        .foot { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-style: italic; font-size: 11px; color: #8a8a8a; border-top: 1px solid #ddd; padding-top: 4px; }
    </style>
</head>
<body>
{{-- ===== LETTERHEAD (boleh diubah admin: Admin > Tetapan surat) ===== --}}
@if($banner)
    <img class="banner" src="{{ $banner }}" alt="">
@else
    <table class="lh">
        <tr>
            @if($logo)<td class="logo"><img src="{{ $logo }}" alt=""></td>@endif
            <td class="txt">
                <div class="inst">{{ $s->institution_name }}</div>
                @if($s->faculty_name)<div class="fac">{{ $s->faculty_name }}</div>@endif
                @if($s->address){{ $s->address }}<br>@endif
                @if($s->phone)Tel: {{ $s->phone }}@endif @if($s->fax) &nbsp;|&nbsp; Faks: {{ $s->fax }}@endif<br>
                @if($s->website){{ $s->website }}@endif
            </td>
        </tr>
    </table>
@endif

<table class="meta">
    <tr><td class="k">Rujukan kami</td><td>:</td><td>{{ $refNo }}</td></tr>
    <tr><td class="k">Tarikh</td><td>:</td><td>{{ $dateText }}</td></tr>
</table>

<p style="margin-top:14px"><strong>Kepada Sesiapa Yang Berkenaan</strong></p>
<p style="margin-bottom:2px">Salam Sejahtera</p>
<p>Tuan</p>

<div class="subject">{!! $subjectHtml !!}</div>

<table class="info">
    <tr><td style="width:150px">Nama pelajar</td><td style="width:14px">:</td><td>{{ $placement->student->user->name }}</td></tr>
    <tr><td>No. pelajar</td><td>:</td><td>{{ $placement->student->student_no }}</td></tr>
    <tr><td>No. kad pengenalan</td><td>:</td><td>{{ $placement->student->ic_no }}</td></tr>
    <tr><td>Program</td><td>:</td><td>{{ $placement->student->programme }}</td></tr>
</table>

<p style="margin-top:10px">{!! $openingHtml !!}</p>

<table class="paras">
    @foreach($paragraphs as $i => $para)
        <tr><td class="n">{{ $i + 2 }}.</td><td>{!! $para !!}</td></tr>
    @endforeach
</table>

<p style="margin-top:6px">{!! $closingHtml !!}</p>

{{-- ===== TANDATANGAN (boleh diubah admin) ===== --}}
<table class="sign-wrap">
    <tr>
        <td>
            Yang benar,<br>
            @if($signature)<img class="sigimg" src="{{ $signature }}" alt=""><br>@else<br><br><br>@endif
            <strong>{{ $s->signatory_name }}</strong><br>
            {{ $s->signatory_title }}
        </td>
        <td style="width:130px">
            <div class="qr"><img src="{{ $qr }}" width="92" height="92" alt="QR"><br>Imbas untuk sahkan surat</div>
        </td>
    </tr>
</table>
@if($s->closing_note)<div class="note">{{ $s->closing_note }}</div>@endif
<div style="margin-top:8px;font-size:7.5px;color:#888">Pengesahan: {{ route('placements.verify', $placement->verify_token) }}</div>

@if($s->tagline)<div class="foot">{{ $s->tagline }}</div>@endif

{{-- ===== LAMPIRAN: RESUME PELAJAR (muka surat baharu) ===== --}}
@if($resume)
    <div style="page-break-before:always;position:relative;height:715pt;background:#f1f3f7">
        <div style="position:absolute;left:0;top:0;width:33%;height:715pt;background:#36597a"></div>
        <div style="position:relative">
            @include('resumes._document', ['student' => $placement->student, 'pdf' => true, 'height' => '715pt', 'scale' => $resumeScale ?? 0.74])
        </div>
    </div>
@endif
</body>
</html>
