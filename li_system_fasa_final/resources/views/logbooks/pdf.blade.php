{{-- Practical Training Log Book: mengikut templat UiTM (kulit, arahan, maklumat, jadual 34 baris) --}}
@php
    $company = $placement->company;
    $address = implode(', ', array_filter([$company->address, $company->city, $company->state]));
    $birth = implode(', ', array_filter([$student->birthDate()?->format('d/m/Y'), $student->birth_place]));
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Practical Training Log Book - {{ $student->user->name }}</title>
<style>
    @page { margin: 0; }
    body { margin: 0; font-family: Helvetica, Arial, sans-serif; font-size: 10pt; color: #1a1a1a; }
    .page { position: relative; page-break-after: always; height: 260mm; padding: 30mm 22.5mm 0; }
    .page.last { page-break-after: auto; }
    .foot { position: absolute; top: 252mm; font-size: 7pt; color: #777; }

    .cover { height: 130mm; padding-top: 158mm; text-align: center; font-weight: bold; }
    .cover .a { font-size: 21pt; letter-spacing: -.4pt; }
    .cover .b { font-size: 40pt; line-height: 1; letter-spacing: -1pt; margin-bottom: 7mm; }
    .cover table { margin: 0 auto; }
    .cover td { vertical-align: middle; text-align: left; font-family: 'Times New Roman', serif; font-weight: normal; font-size: 13pt; line-height: 1.05; }
    .cover img { height: 17mm; margin-right: 3mm; }

    .ins { height: 230mm; padding: 58mm 40mm 0 48mm; font-size: 9.5pt; line-height: 1.3; }
    .ins .t { border-bottom: 0; text-align: right; font-size: 20pt; margin-bottom: 8mm; }
    .ins .t span { display: inline-block; width: 62mm; border-bottom: .6pt solid #333; margin-right: 2mm; }
    .ins h3 { font-size: 11pt; margin: 6mm 0 4mm; }
    .ins p { margin: 0 0 4mm; }
    .ins ol { margin: 0 0 4mm; padding-left: 5mm; }
    .ins ol.wide li { margin-bottom: 3mm; }

    .info { height: 250mm; padding: 38mm 24mm 0 32mm; }
    .info table { width: 100%; border-collapse: collapse; }
    .info td { padding: 2.1mm 0 .6mm; vertical-align: bottom; }
    .info .n { width: 8mm; text-align: right; padding-right: 2mm; font-weight: bold; }
    .info .l { width: 58mm; font-weight: bold; }
    .info .c { width: 4mm; }
    .info .v { border-bottom: .6pt solid #444; font-family: 'DejaVu Sans', sans-serif; font-size: 8.5pt; line-height: 1.35; }
    .info .office { font-size: 14pt; font-weight: bold; margin: 12mm 0 3mm 8mm; }
    .info .rm { margin-left: 8mm; }
    .info .rm div { border-bottom: .6pt solid #444; height: 6.5mm; line-height: 4.4mm; font-family: 'DejaVu Sans', sans-serif; font-size: 8.5pt; overflow: hidden; white-space: nowrap; }

    /* Jadual bergaris: kedudukan mutlak supaya 34 baris sentiasa tepat (dompdf mengabaikan lebar/tinggi sel jadual) */
    .log, .log div { position: absolute; }
    .log { left: 22.5mm; top: 30mm; width: 165mm; height: 218.4mm; border: 1.4pt solid #222; }
    .log .v { top: 0; left: 20mm; width: 110mm; height: 218.4mm; border-left: .8pt solid #444; border-right: .8pt solid #444; }
    .log .g { left: 0; width: 165mm; border-top: .6pt solid #666; }
    .log .th { font-weight: bold; font-size: 8.5pt; text-align: center; }
    .log .x { font-family: 'DejaVu Sans', sans-serif; font-size: 8pt; line-height: 9pt; white-space: nowrap; }
    .log .d { left: 0; width: 20mm; text-align: center; font-size: 6.8pt; }
    .log .w { left: 22mm; }
    .log .r { left: 131.5mm; font-size: 7pt; }
    .log .h { font-weight: bold; }

    .ev { width: 100%; border-collapse: collapse; }
    .ev td { width: 50%; height: 104mm; padding: 3mm; text-align: center; vertical-align: top; font-size: 8.5pt; }
    .ev img { max-width: 74mm; max-height: 90mm; }
    h2.evh { font-size: 13pt; margin: 0 0 4mm; }
</style>
</head>
<body>
<div class="page cover">
    <div class="a">PRACTICAL TRAINING</div>
    <div class="b">LOG BOOK</div>
    <table><tr>
        @if($logo)<td><img src="{{ $logo }}" alt=""></td>@endif
        <td>UNIVERSITI<br>TEKNOLOGI<br>MARA</td>
    </tr></table>
</div>

<div class="page ins">
    <div class="t"><span></span>Instructions</div>
    <p>This book is issued to you to provide a history of your training and to act as a weekly record of the work on which you are engaged.</p>
    <h3>Student's responsibilities for keeping log book up-to-date</h3>
    <p>Immediately this book is issued to you, you should, in consultation with your Training Officer, complete the details required on the next page.</p>
    <p>It is your responsibility to make the main entries of the log book and keep it up to date. Entries must be regularly initialled by your Supervisor. You must ensure that:</p>
    <ol>
        <li>It is available at your place of work during your training.</li>
        <li>All entries, except sketches, are made in ink.</li>
        <li>Entries are made within a week of the work to which they refer.</li>
        <li>The book is handed to your training officer for retention on your return to UiTM and this will later be handed to the head of school for grading.</li>
    </ol>
    <h3>Recording</h3>
    <p>The log book should contain the following information:</p>
    <ol class="wide">
        <li>A neat concise description of each of your training locations and the work on which you are engaged.</li>
        <li>Relevant sketches, data and circuit diagrams.</li>
        <li>References to textbooks, standards and other technical information related to the work being undertaken.</li>
        <li>Constructive comment on the work being undertaken and your considered opinion as to its value as training.</li>
    </ol>
</div>

<div class="page info">
    <table>
        @foreach([
            ["Student's Name", $student->user->name],
            ['Date & Place Of Birth', $birth],
            ['UiTM I/C No.', $student->student_no],
            ['Course', $student->programme],
            ['Year / Part', (int) ceil($student->semester / 2).'  /  '.$student->semester],
            ['Home Address', $student->address],
            ['Address During Practical Training', $placement->training_address],
            ['Place Of Training', $company->name.', '.$address],
            ['Name Of Supervisor In-Charge', $placement->supervisor_name.' ('.$placement->supervisor_phone.')'],
            ['Duration Of Training', 'From: '.$placement->start_date->format('d/m/Y').'   -   To: '.$placement->end_date->format('d/m/Y')],
        ] as $i => [$label, $value])
            <tr><td class="n">{{ $i + 1 }}.</td><td class="l">{{ $label }}</td><td class="c">:</td><td class="v">{!! filled($value) ? nl2br(e($value)) : '&nbsp;' !!}</td></tr>
        @endforeach
    </table>
    <div class="office">FOR OFFICE USE ONLY:</div>
    <table><tr><td class="n">11.</td><td class="l" style="width:auto">Remarks: (Dean / Course Tutor)</td></tr></table>
    <div class="rm">
        @php $remarks = explode("\n", wordwrap((string) $placement->logbook_remarks, 78, "\n", true)); @endphp
        @for($i = 0; $i < max(8, count($remarks)); $i++)<div>{!! e($remarks[$i] ?? '') ?: '&nbsp;' !!}</div>@endfor
    </div>
</div>

@foreach($pages as $n => $rows)
<div class="page {{ $loop->last && $evidence->isEmpty() ? 'last' : '' }}">
    <div class="log">
        <div class="v"></div>
        <div class="th" style="left:0;width:20mm;top:3.6mm">Date</div>
        <div class="th" style="left:20mm;width:110mm;top:3.6mm">Exact Nature Of Work Done</div>
        <div class="th" style="left:130mm;width:35mm;top:1.8mm">Supervisors<br>Remarks</div>
        @foreach($rows as $i => $r)
            @php $y = 11 + $i * 6.1; @endphp
            <div class="g" style="top:{{ $y }}mm"></div>
            @if($r['date'] !== '')<div class="x d" style="top:{{ $y + 1.5 }}mm">{{ $r['date'] }}</div>@endif
            @if($r['work'] !== '')<div class="x w {{ $r['head'] ? 'h' : '' }}" style="top:{{ $y + 1.5 }}mm">{{ $r['work'] }}</div>@endif
            @if($r['remark'] !== '')<div class="x r" style="top:{{ $y + 1.5 }}mm">{{ $r['remark'] }}</div>@endif
        @endforeach
    </div>
    <div class="foot" style="left:22.5mm">{{ $student->user->name }} ({{ $student->student_no }})</div>
    <div class="foot" style="right:22.5mm">{{ $n + 1 }} / {{ count($pages) }}</div>
</div>
@endforeach

@foreach($evidence as $group)
<div class="page {{ $loop->last ? 'last' : '' }}">
    <h2 class="evh">Appendix: Evidence Of Work Done</h2>
    <table class="ev">
        @foreach($group->values()->chunk(2) as $pair)
            <tr>
                @foreach($pair as $e)<td><img src="{{ $e['src'] }}" alt=""><br>Week {{ $e['week'] }}</td>@endforeach
                @if($pair->count() === 1)<td></td>@endif
            </tr>
        @endforeach
    </table>
</div>
@endforeach
</body>
</html>
