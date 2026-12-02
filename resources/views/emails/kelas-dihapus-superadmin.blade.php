<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Penghapusan Kelas</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            margin: 0;
            padding: 16px 10px;
            -webkit-text-size-adjust: 100%;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 24px 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            padding-right: 10px;
            border-radius: 8px;
            object-fit: cover;
        }
        .brand-name {
            font-size: 16px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.3px;
        }
        .brand-sub {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
        }
        .header-badge {
            display: inline-block;
            background-color: #fef2f2;
            color: #dc2626;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #fecaca;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        h2 {
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.3;
        }
        p {
            font-size: 13px;
            line-height: 1.6;
            color: #475569;
            margin-top: 0;
            margin-bottom: 14px;
        }
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #4f46e5;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
        }
        .info-card.danger {
            border-left-color: #ef4444;
        }
        .info-label {
            font-size: 10px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }
        .info-code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 15px;
            font-weight: 800;
            color: #4f46e5;
            letter-spacing: 1px;
        }
        .footer {
            font-size: 11px;
            color: #94a3b8;
            text-align: center;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER LOGO RESMI SIMPRA -->
        <div class="brand-header">
            @if(file_exists(public_path('logo.png')))
                <img src="{{ $message->embed(public_path('logo.png')) }}" alt="SIMPRA Logo" class="brand-logo" />
            @endif
            <div>
                <div class="brand-name">SIMPRA</div>
                <div class="brand-sub">Sistem Akademik Resmi</div>
            </div>
        </div>

        <span class="header-badge">Pemberitahuan Superadmin</span>
        
        <h2>Halo, {{ $dosenName }}</h2>
        <p>Email resmi ini memberitahukan bahwa salah satu kelas pembelajaran yang Anda ampu telah <strong>dihapus oleh Superadmin</strong> dari platform SIMPRA.</p>
        
        <!-- CARD INFO 1: NAMA KELAS -->
        <div class="info-card danger">
            <div class="info-label">Nama Kelas yang Dihapus</div>
            <div class="info-value">{{ $className }}</div>
        </div>

        <!-- CARD INFO 2: KODE UNIK KELAS -->
        <div class="info-card">
            <div class="info-label">Kode Unik Kelas</div>
            <div class="info-code">{{ $classCode }}</div>
        </div>

        <!-- CARD INFO 3: WAKTU EKSEKUSI -->
        <div class="info-card">
            <div class="info-label">Waktu Penghapusan</div>
            <div class="info-value" style="font-size: 12.5px; color: #475569;">{{ date('d F Y, H:i') }} WIB</div>
        </div>

        <p style="margin-top: 16px;">Seluruh materi, kuis, dan data partisipasi mahasiswa pada kelas tersebut telah dinonaktifkan dari sistem.</p>
        <p>Jika Anda memerlukan verifikasi lebih lanjut, silakan hubungi tim Administrator Pusat.</p>

        <p style="margin-top: 20px; margin-bottom: 0;">Salam,<br><strong>Tim Pengelola SIMPRA</strong></p>
        
        <div class="footer">
            Pesan otomatis dari Sistem Akademik SIMPRA Resmi. Mohon untuk tidak membalas email ini secara langsung.
        </div>
    </div>
</body>
</html>