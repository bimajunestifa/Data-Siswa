<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Pendaftaran</title>
</head>
<body style="margin:0;padding:24px;background:#f5f5f5;font-family:Arial,sans-serif;color:#1f2937;">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;padding:32px;border:1px solid #e5e7eb;">
        <p style="margin:0 0 16px;font-size:14px;color:#6b7280;">Halo {{ $name }},</p>
        <h1 style="margin:0 0 16px;font-size:24px;color:#111827;">Verifikasi pendaftaran akun</h1>
        <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#4b5563;">
            Gunakan kode OTP berikut untuk menyelesaikan pendaftaran akun Anda. Kode ini berlaku selama {{ $expiresInMinutes }} menit.
        </p>

        <div style="margin:0 0 24px;padding:18px 20px;border-radius:14px;background:#f3f4f6;border:1px dashed #9ca3af;text-align:center;">
            <span style="display:inline-block;font-size:32px;letter-spacing:10px;font-weight:700;color:#111827;">{{ $otp }}</span>
        </div>

        <p style="margin:0;font-size:13px;line-height:1.7;color:#6b7280;">
            Jika Anda tidak merasa melakukan pendaftaran, abaikan email ini.
        </p>
    </div>
</body>
</html>
