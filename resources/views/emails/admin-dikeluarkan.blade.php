@php
    // Di email: logo di-embed (CID) agar tampil tanpa diblokir. Di preview browser: pakai URL biasa.
    $logoSrc = isset($message) ? $message->embed(public_path('logo.png')) : asset('logo.png');
@endphp
<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Konfirmasi Pengeluaran Mahasiswa</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; -webkit-text-size-adjust:100%;">

    {{-- Preheader (teks pratinjau di inbox) --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; font-size:1px; line-height:1px; color:#f1f5f9;">
        {{ $studentName }} telah dikeluarkan dari kelas {{ $className }}.
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f5f9;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:560px;">

                    {{-- Brand --}}
                    <tr>
                        <td style="padding:0 4px 16px 4px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td valign="middle" style="padding-right:10px;">
                                        <img src="{{ $logoSrc }}" alt="Logo SIMPRA" height="40" style="display:block; height:40px; width:auto; border:0; outline:none; text-decoration:none;">
                                    </td>
                                    <td valign="middle" style="font-family:'Segoe UI',Tahoma,Arial,sans-serif; font-size:15px; font-weight:700; letter-spacing:1px; color:#4f46e5;">
                                        SIMPRA
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Card --}}
                    <tr>
                        <td style="background-color:#ffffff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">

                                {{-- Accent bar --}}
                                <tr>
                                    <td height="4" style="height:4px; line-height:4px; font-size:0; background-color:#4f46e5;">&nbsp;</td>
                                </tr>

                                <tr>
                                    <td style="padding:32px 32px 8px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <span style="display:inline-block; background-color:#eef2ff; color:#4338ca; font-size:11px; font-weight:700; letter-spacing:0.6px; text-transform:uppercase; padding:5px 12px; border-radius:20px;">
                                            Konfirmasi Tindakan Admin
                                        </span>
                                        <h1 style="margin:16px 0 8px 0; font-size:22px; line-height:1.3; font-weight:700; color:#0f172a;">
                                            Mahasiswa berhasil dikeluarkan
                                        </h1>
                                        <p style="margin:0; font-size:15px; line-height:1.6; color:#475569;">
                                            Halo, <strong style="color:#0f172a;">{{ $adminName }}</strong>. Tindakan pengeluaran mahasiswa dari kelas pembelajaran telah berhasil diproses oleh sistem.
                                        </p>
                                    </td>
                                </tr>

                                {{-- Detail --}}
                                <tr>
                                    <td style="padding:20px 32px 8px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                                            <tr>
                                                <td colspan="2" style="padding:14px 18px 6px 18px; font-size:11px; font-weight:700; letter-spacing:0.8px; color:#64748b; text-transform:uppercase;">
                                                    Rincian Pengeluaran
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="38%" valign="top" style="padding:8px 8px 8px 18px; font-size:13px; color:#64748b; border-top:1px solid #e2e8f0;">Nama Mahasiswa</td>
                                                <td valign="top" style="padding:8px 18px 8px 8px; font-size:14px; font-weight:600; color:#0f172a; border-top:1px solid #e2e8f0;">{{ $studentName }}</td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="padding:8px 8px 8px 18px; font-size:13px; color:#64748b; border-top:1px solid #e2e8f0;">NIM</td>
                                                <td valign="top" style="padding:8px 18px 8px 8px; font-size:14px; font-weight:600; color:#0f172a; border-top:1px solid #e2e8f0;">{{ $studentNim ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="padding:8px 8px 8px 18px; font-size:13px; color:#64748b; border-top:1px solid #e2e8f0;">Kelas</td>
                                                <td valign="top" style="padding:8px 18px 8px 8px; font-size:14px; font-weight:600; color:#0f172a; border-top:1px solid #e2e8f0;">{{ $className }}</td>
                                            </tr>
                                            <tr>
                                                <td valign="top" style="padding:8px 8px 14px 18px; font-size:13px; color:#64748b; border-top:1px solid #e2e8f0;">Waktu Aksi</td>
                                                <td valign="top" style="padding:8px 18px 14px 8px; font-size:14px; font-weight:600; color:#0f172a; border-top:1px solid #e2e8f0;">{{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Catatan --}}
                                <tr>
                                    <td style="padding:12px 32px 32px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef2ff; border-radius:10px;">
                                            <tr>
                                                <td style="padding:12px 16px; font-size:13px; line-height:1.6; color:#3730a3;">
                                                    Notifikasi email juga telah dikirim otomatis ke alamat email mahasiswa yang bersangkutan.
                                                </td>
                                            </tr>
                                        </table>

                                        <p style="margin:24px 0 0 0; font-size:14px; line-height:1.6; color:#475569;">
                                            Salam,<br>
                                            <strong style="color:#0f172a;">Sistem SIMPRA</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:20px 16px 0 16px; font-family:'Segoe UI',Tahoma,Arial,sans-serif; font-size:12px; line-height:1.6; color:#94a3b8;">
                            Email ini dikirim otomatis sebagai konfirmasi transaksi admin.<br>
                            Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>