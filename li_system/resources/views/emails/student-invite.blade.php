<div style="font-family:Arial,sans-serif;font-size:14px;color:#14171d;line-height:1.6">
    <p>Salam {{ $student->name }},</p>
    <p>Akaun anda dalam <strong>Sistem Pengurusan Latihan Industri</strong> telah dicipta.</p>
    <p>Emel log masuk: <strong>{{ $student->email }}</strong></p>
    <p><a href="{{ $link }}" style="display:inline-block;background:#1e478e;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">Tetapkan kata laluan</a></p>
    <p style="font-size:12px;color:#666">Pautan ini sah selama 7 hari dan hanya boleh digunakan sekali. Jika sudah tamat tempoh, minta koordinator menghantarnya semula.</p>
</div>
