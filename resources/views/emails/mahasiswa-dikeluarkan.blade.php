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
    <title>Pemberitahuan Status Kelas</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; -webkit-text-size-adjust:100%;">

    {{-- Preheader (teks pratinjau di inbox) --}}
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; font-size:1px; line-height:1px; color:#f1f5f9;">
        Status keikutsertaan Anda di kelas {{ $className }} telah diperbarui.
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
                                    <td height="4" style="height:4px; line-height:4px; font-size:0; background-color:#dc2626;">&nbsp;</td>
                                </tr>

                                <tr>
                                    <td style="padding:32px 32px 8px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <span style="display:inline-block; background-color:#fef2f2; color:#991b1b; font-size:11px; font-weight:700; letter-spacing:0.6px; text-transform:uppercase; padding:5px 12px; border-radius:20px;">
                                            Pemberitahuan Kelas
                                        </span>
                                        <h1 style="margin:16px 0 8px 0; font-size:22px; line-height:1.3; font-weight:700; color:#0f172a;">
                                            Status keikutsertaan Anda diperbarui
                                        </h1>
                                        <p style="margin:0; font-size:15px; line-height:1.6; color:#475569;">
                                            Halo, <strong style="color:#0f172a;">{{ $studentName }}</strong>. Email ini kami kirim untuk memberitahukan bahwa status keikutsertaan Anda pada kelas berikut telah diperbarui.
                                        </p>
                                    </td>
                                </tr>

                                {{-- Kelas --}}
                                <tr>
                                    <td style="padding:20px 32px 8px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                                            <tr>
                                                <td style="padding:16px 18px;">
                                                    <p style="margin:0; font-size:11px; font-weight:700; letter-spacing:0.8px; color:#64748b; text-transform:uppercase;">Kelas Pembelajaran</p>
                                                    <p style="margin:6px 0 10px 0; font-size:17px; font-weight:700; line-height:1.4; color:#0f172a;">{{ $className }}</p>
                                                    <span style="display:inline-block; background-color:#e2e8f0; color:#334155; font-size:12px; font-weight:600; padding:3px 10px; border-radius:6px;">{{ $classCode }}</span>
                                                    <span style="display:inline-block; background-color:#fee2e2; color:#991b1b; font-size:12px; font-weight:600; padding:3px 10px; border-radius:6px; margin-left:6px;">Dikeluarkan dari kelas</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Penjelasan --}}
                                <tr>
                                    <td style="padding:16px 32px 8px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif; font-size:14px; line-height:1.7; color:#475569;">
                                        <p style="margin:0 0 12px 0;">
                                            Anda saat ini telah dikeluarkan dari daftar peserta aktif di kelas tersebut.
                                        </p>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f0fdf4; border-radius:10px;">
                                            <tr>
                                                <td style="padding:12px 16px; font-size:13px; line-height:1.6; color:#166534;">
                                                    <strong>Data Anda Terhapus.</strong> Semua riwayat materi dan kuis terhapus semua oleh sistem.
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                {{-- Bantuan --}}
                                <tr>
                                    <td style="padding:16px 32px 32px 32px; font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
                                        <p style="margin:0; font-size:14px; line-height:1.7; color:#475569;">
                                            Jika ada kendala atau hal yang perlu ditanyakan, silakan hubungi <strong style="color:#0f172a;">Dosen Pengampu</strong> atau <strong style="color:#0f172a;">Administrator</strong> kelas yang bersangkutan.
                                        </p>
                                        <p style="margin:24px 0 0 0; font-size:14px; line-height:1.6; color:#475569;">
                                            Terima kasih,<br>
                                            <strong style="color:#0f172a;">Tim Pengelola Akademik</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:20px 16px 0 16px; font-family:'Segoe UI',Tahoma,Arial,sans-serif; font-size:12px; line-height:1.6; color:#94a3b8;">
                            Pesan ini dibuat secara otomatis oleh sistem akademik SIMPRA.<br>
                            Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>