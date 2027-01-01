<!DOCTYPE html>
<html lang="ms">
<body style="font-family:Arial,Helvetica,sans-serif;color:#222;font-size:14px;line-height:1.55">
    <p>Salam sejahtera {{ $company->contact_person }},</p>
    <div style="white-space:pre-line">{{ $mailBody }}</div>
    <hr style="border:0;border-top:1px solid #ddd;margin:20px 0">
    <p style="color:#555;font-size:12px">
        Dihantar oleh <strong>{{ $sender->name }}</strong> ({{ $sender->roleLabel() }}) melalui Sistem Pengurusan Latihan Industri.<br>
        Sila balas terus ke <a href="mailto:{{ $sender->email }}">{{ $sender->email }}</a>@if($sender->phone) atau hubungi {{ $sender->phone }}@endif.
        @if($resumePdf)<br>{{ str_starts_with((string) $resumeName, 'surat-li') ? 'Surat permohonan LI' : 'Resume pelajar' }} dilampirkan dalam emel ini.@endif
    </p>
</body>
</html>
