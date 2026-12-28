<!DOCTYPE html>
<html lang="ms">
<body style="font-family:Arial,Helvetica,sans-serif;color:#222;font-size:14px;line-height:1.55">
    <p>Salam sejahtera {{ $supervisor->name }},</p>
    <p>Terima kasih kerana menyelia pelajar latihan industri di {{ $supervisor->company->name }}. Melalui portal ini, tuan/puan boleh melihat pelajar di syarikat, membaca logbook mingguan mereka, memberi ulasan dan mengesahkannya. Akaun atau kata laluan tidak diperlukan.</p>
    <p style="margin:24px 0"><a href="{{ $link }}" style="background:#1e478e;color:#fff;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold;display:inline-block">Buka Portal SV</a></p>
    <p style="color:#555;font-size:12px">Pautan ini sah sehingga {{ $supervisor->expires_at->format('d/m/Y') }} dan boleh digunakan berulang kali. Pautan ini khas untuk tuan/puan, jadi mohon jangan dimajukan kepada orang lain, termasuk pelajar.</p>
    <p style="color:#555;font-size:12px">Jika butang tidak berfungsi, salin alamat ini ke pelayar:<br><span style="word-break:break-all">{{ $link }}</span></p>
</body>
</html>
