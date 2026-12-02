<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Tambah Superadmin</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F8FAFC; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 40px 16px;">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 520px; background-color: #FFFFFF; border-radius: 24px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);">
                    
                    <!-- Header Banner -->
                    <tr>
                        <td style="background-color: #4F46E5; padding: 32px 24px; text-align: center;">
                            <h1 style="color: #FFFFFF; font-size: 20px; font-weight: 800; margin: 0; letter-spacing: 0.5px;">SIMPRA SECURITY GATEWAY</h1>
                            <p style="color: #E0E7FF; font-size: 12px; margin: 6px 0 0 0;">Otorisasi Pendaftaran Hak Akses Superadmin</p>
                        </td>
                    </tr>

                    <!-- Content Body -->
                    <tr>
                        <td style="padding: 32px 28px; text-align: center;">
                            <h2 style="color: #1E1B4B; font-size: 18px; font-weight: 700; margin-top: 0; margin-bottom: 12px;">Halo, {{ $recipientName }}</h2>
                            <p style="color: #64748B; font-size: 13px; line-height: 1.6; margin: 0 0 24px 0;">
                                Terdeteksi permintaan pendaftaran **Pengguna Baru dengan Peran Superadmin**. Masukkan kode OTP berikut untuk menyetujui pembuatan akun ini:
                            </p>

                            <!-- Display OTP Code -->
                            <div style="background-color: #EEF2FF; border: 2px dashed #818CF8; border-radius: 16px; padding: 20px; margin: 0 auto 24px auto; width: 80%;">
                                <span style="font-family: 'Courier New', Courier, monospace; font-size: 38px; font-weight: 800; letter-spacing: 10px; color: #3730A3; display: block; text-indent: 10px;">{{ $otpCode }}</span>
                            </div>

                            <p style="color: #94A3B8; font-size: 12px; margin: 0; line-height: 1.5;">
                                Kode ini bersifat rahasia dan berlaku selama <strong style="color: #475569;">5 menit</strong>. Jangan berikan kode ini kepada pihak manapun.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 20px 24px; text-align: center; border-top: 1px solid #F1F5F9;">
                            <p style="color: #94A3B8; font-size: 11px; margin: 0;">
                                &copy; {{ date('Y') }} SIMPRA Platform. Email ini dikirimkan secara otomatis oleh sistem proteksi otorisasi.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>