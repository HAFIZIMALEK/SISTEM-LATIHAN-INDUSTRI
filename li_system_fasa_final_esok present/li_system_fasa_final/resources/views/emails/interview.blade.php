@php $toSv = in_array($event, ['invited', 'changed', 'cancelled']); $sv = $interview->supervisor; $student = $interview->placement->student->user->name; @endphp
<!DOCTYPE html>
<html lang="ms">
<body style="font-family:Arial,Helvetica,sans-serif;color:#222;font-size:14px;line-height:1.55">
    <p>Salam sejahtera {{ $toSv ? $sv->name : $interview->interviewer?->name }},</p>
    @if($event === 'invited')
        <p>Terima kasih kerana menyelia {{ $student }}. Saya ingin berbual dengan tuan/puan tentang perkembangan pelajar ini di {{ $interview->placement->company->name }}, supaya pihak universiti dapat menyokong latihannya dengan lebih baik. Mohon sahkan masa di bawah, atau cadangkan masa lain jika kurang sesuai.</p>
    @elseif($event === 'changed')
        <p>Butiran temu bual tentang {{ $student }} telah dikemas kini seperti di bawah. Mohon tuan/puan sahkan semula, atau cadangkan masa lain jika kurang sesuai.</p>
    @elseif($event === 'cancelled')
        <p>Temu bual tentang {{ $student }} pada masa di bawah telah dibatalkan. Tuan/puan tidak perlu berbuat apa-apa. Maaf atas sebarang kesulitan.</p>
    @elseif($event === 'confirmed')
        <p>{{ $sv->name }} ({{ $sv->company->name }}) telah mengesahkan temu bual tentang {{ $student }}.</p>
    @else
        <p>{{ $sv->name }} ({{ $sv->company->name }}) meminta masa lain untuk temu bual tentang {{ $student }}:</p>
        <p style="border-left:3px solid #1e478e;padding-left:12px">{!! nl2br(e($interview->sv_note)) !!}</p>
    @endif
    <table style="border-collapse:collapse;margin:16px 0">
        <tr><td style="padding:4px 16px 4px 0;color:#555">Masa</td><td><strong>{{ $interview->whenLabel() }}</strong> (waktu Malaysia)</td></tr>
        <tr><td style="padding:4px 16px 4px 0;color:#555">Cara</td><td>{{ $interview->modeLabel() }}</td></tr>
        @if($event !== 'cancelled')<tr><td style="padding:4px 16px 4px 0;color:#555">{{ ['online' => 'Pautan', 'phone' => 'Telefon', 'onsite' => 'Tempat'][$interview->mode] }}</td><td>{{ $interview->location }}</td></tr>@endif
        @if($interview->agenda && $event !== 'cancelled')<tr><td style="padding:4px 16px 4px 0;color:#555;vertical-align:top">Perkara dibincang</td><td>{!! nl2br(e($interview->agenda)) !!}</td></tr>@endif
    </table>
    @if($link && $event !== 'cancelled')
        <p style="margin:24px 0"><a href="{{ $link }}" style="background:#1e478e;color:#fff;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold;display:inline-block">{{ $toSv ? 'Jawab dalam Portal SV' : 'Buka temu bual' }}</a></p>
        @if($toSv)<p style="color:#555;font-size:12px">Pautan ini khas untuk tuan/puan. Mohon jangan dimajukan kepada orang lain, termasuk pelajar.</p>@endif
    @endif
    @if($toSv && $interview->interviewer)<p>Sekian, terima kasih.<br>{{ $interview->interviewer->name }}<br>{{ $interview->interviewer->roleLabel() }}</p>@endif
</body>
</html>
