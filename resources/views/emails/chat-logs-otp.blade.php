<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode Verifikasi Akses Chat Logs</title>
</head>
<body style="font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #F8FAFC; margin: 0; padding: 24px; color: #1E293B;">
    <div style="max-width: 520px; margin: 0 auto; background-color: #FFFFFF; border-radius: 16px; border: 1px solid #E2E8F0; overflow: hidden;">
        <div style="background-color: #1E1B4B; padding: 20px 24px; color: #FFFFFF;">
            <div style="font-size: 11px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; color: #A5B4FC;">
                Peringatan Keamanan Superadmin
            </div>
            <h2 style="margin: 4px 0 0 0; font-size: 18px; font-weight: 800;">
                Kode Akses Monitoring Chat Logs AI
            </h2>
        </div>

        <div style="padding: 24px;">
            <p style="font-size: 13px; line-height: 1.6; margin-top: 0;">
                Halo <strong>Superadmin</strong>, terdapat permintaan untuk membuka halaman <strong>Monitoring & Analitik Chat Logs AI</strong> pada sistem SIMPRA:
            </p>

            <div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 16px; font-size: 12px; margin-bottom: 18px;">
                <div><strong>Pemohon Akses:</strong> {{ $requesterName }} ({{ $requesterEmail }})</div>
                <div style="margin-top: 4px;"><strong>Waktu Permintaan:</strong> {{ $requestedAt }} WIB</div>
            </div>

            <p style="font-size: 12px; color: #475569; margin-bottom: 8px; text-align: center;">
                Masukkan kode verifikasi 6 digit berikut untuk membuka halaman:
            </p>

            <div style="background-color: #EEF2FF; border: 2px dashed #4F46E5; border-radius: 12px; padding: 16px; text-align: center; margin-bottom: 18px;">
                <span style="font-family: 'Courier New', Courier, monospace; font-size: 28px; font-weight: 900; letter-spacing: 8px; color: #1E1B4B;">
                    {{ $otpCode }}
                </span>
            </div>

            <p style="font-size: 11px; color: #64748B; line-height: 1.5; margin-bottom: 0;">
                Kode ini berlaku selama <strong>15 menit</strong> dan hanya dapat digunakan untuk satu kali verifikasi. Jika Anda tidak mengenali permintaan akses ini, segera periksa aktivitas akun Superadmin Anda.
            </p>
        </div>
    </div>
</body>
</html>