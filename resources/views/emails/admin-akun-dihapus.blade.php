<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Dihapus</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f1f5f9; color: #334155; margin: 0; padding: 16px 8px; }
        .container { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 24px 20px; border: 1px solid #e2e8f0; }
        .header-badge { display: inline-block; background-color: #fef2f2; color: #dc2626; font-size: 10px; font-weight: 800; padding: 3px 10px; border-radius: 20px; border: 1px solid #fecaca; text-transform: uppercase; margin-bottom: 12px; }
        h2 { color: #0f172a; margin-top: 0; font-size: 17px; font-weight: 800; }
        p { font-size: 13px; line-height: 1.6; color: #475569; margin-top: 0; margin-bottom: 14px; }
        .info-card { background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #ef4444; border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; }
        .info-label { font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase; }
        .info-value { font-size: 14px; font-weight: 700; color: #0f172a; }
        .footer { font-size: 11px; color: #94a3b8; text-align: center; margin-top: 24px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    </style>
</head>
<body>
    <div class="container">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;">
            <tr>
                @if(file_exists(public_path('logo.png')))
                    <td width="48" style="vertical-align: middle; padding-right: 12px;">
                        <img src="{{ $message->embed(public_path('logo.png')) }}" alt="SIMPRA Logo" width="38" height="38" style="display: block; border-radius: 8px; object-fit: cover;" />
                    </td>
                @endif
                <td style="vertical-align: middle;">
                    <div style="font-size: 16px; font-weight: 900; color: #0f172a;">SIMPRA</div>
                    <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase;">Sistem Akademik Resmi</div>
                </td>
            </tr>
        </table>

        <span class="header-badge">Pemberitahuan Akun</span>
        <h2>Halo, {{ $adminName }}</h2>
        <p>Email resmi ini memberitahukan bahwa akun akses Dosen / Admin Anda pada platform <strong>SIMPRA</strong> telah <strong>dihapus oleh Superadmin</strong>.</p>

        <div class="info-card">
            <div class="info-label">Alamat Email Akun</div>
            <div class="info-value">{{ $adminEmail }}</div>
        </div>

        <div class="info-card" style="border-left-color: #64748b;">
            <div class="info-label">Waktu Eksekusi</div>
            <div class="info-value" style="font-size: 12.5px; color: #475569;">{{ date('d F Y, H:i') }} WIB</div>
        </div>

        <p style="margin-top: 16px;">Anda tidak lagi dapat login ke dalam panel administrasi SIMPRA menggunakan kredensial ini.</p>
        <p>Jika Anda merasa ini adalah kekeliruan, silakan hubungi pihak Superadmin / Administrator Utama Kampus Anda.</p>

        <p style="margin-top: 20px; margin-bottom: 0;">Salam,<br><strong>Tim Pengelola SIMPRA</strong></p>
        
        <div class="footer">
            Pesan otomatis dari Sistem Akademik SIMPRA Resmi. Mohon tidak membalas email ini.
        </div>
    </div>
</body>
</html>