<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Export Database SIMPRA</title>
</head>
<body style="margin:0;padding:24px;background-color:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;margin:0 auto;background-color:#ffffff;border:1px solid #cbd5e1;border-radius:16px;overflow:hidden;">
        <tr>
            <td style="background-color:#0f172a;color:#ffffff;padding:20px 24px;">
                <h2 style="margin:0;font-size:16px;letter-spacing:0.3px;">Verifikasi Keamanan Export Database</h2>
                <p style="margin:4px 0 0;font-size:12px;color:#cbd5e1;">Platform Pembelajaran SIMPRA</p>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;font-size:13px;line-height:1.6;color:#334155;">
                <p style="margin-top:0;">Halo <strong>Superadmin</strong>,</p>
                <p>Terdapat permintaan pengunduhan backup database penuh (<strong>.SQL</strong>) oleh:</p>
                <ul style="padding-left:18px;margin:10px 0 16px;color:#0f172a;">
                    <li><strong>Nama:</strong> {{ $requesterName }}</li>
                    <li><strong>Email:</strong> {{ $requesterEmail }}</li>
                </ul>
                <p style="margin-bottom:8px;">Gunakan kode konfirmasi berikut untuk melanjutkan pengunduhan:</p>
                <div style="margin:14px 0;padding:16px;background-color:#f1f5f9;border:2px dashed #4f46e5;border-radius:12px;text-align:center;">
                    <span style="font-family:monospace;font-size:28px;font-weight:bold;letter-spacing:8px;color:#1e1b4b;">{{ $otpCode }}</span>
                </div>
                <p style="margin:14px 0 0;font-size:12px;color:#b45309;background-color:#fffbeb;border:1px solid #fcd34d;padding:10px 12px;border-radius:10px;">
                    <strong>Perhatian:</strong> Kode ini hanya berlaku selama <strong>5 menit</strong> (kedaluwarsa pada <strong>{{ $expiresAtFormatted }} WIB</strong>) dan hanya dapat digunakan satu kali. Jika Anda tidak mengenali permintaan ini, abaikan email ini.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>