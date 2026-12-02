<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Konfirmasi Pendaftaran Kelas SIMPRA</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f5; font-family:Arial, Helvetica, sans-serif; color:#18181b; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f4f5; padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e4e4e7; border-radius:12px; overflow:hidden;">
                    
                    <!-- HEADER LOGO RESMI -->
                    <tr>
                        <td style="padding:24px 32px; border-bottom:1px solid #e4e4e7; background-color:#ffffff;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td valign="middle">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td valign="middle" style="padding-right:12px;">
                                                    @php
                                                        $logoEmbedded = file_exists(public_path('logo.png')) ? $message->embed(public_path('logo.png')) : '';
                                                    @endphp
                                                    @if($logoEmbedded)
                                                        <img src="{{ $logoEmbedded }}"
                                                             alt="SIMPRA"
                                                             height="36"
                                                             style="display:block; height:36px; width:auto; border:0;">
                                                    @endif
                                                </td>
                                                <td valign="middle">
                                                    <span style="font-size:17px; font-weight:700; color:#18181b; letter-spacing:-0.01em;">
                                                        SIMPRA
                                                    </span>
                                                    <span style="display:block; font-size:11px; color:#71717a; margin-top:1px;">
                                                        Learning Management System
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ISI SURAT RESMI -->
                    <tr>
                        <td style="padding:32px 32px 24px;">
                            <p style="margin:0 0 6px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:#4f46e5;">
                                Pemberitahuan Resmi
                            </p>
                            <h1 style="margin:0 0 18px; font-size:21px; font-weight:700; line-height:1.35; color:#18181b;">
                                Konfirmasi Pendaftaran Kelas Pembelajaran
                            </h1>

                            <p style="margin:0 0 14px; font-size:14px; line-height:1.65; color:#3f3f46;">
                                Yth. <strong style="color:#18181b;">{{ $userName }}</strong>,
                            </p>
                            <p style="margin:0 0 22px; font-size:14px; line-height:1.65; color:#3f3f46;">
                                Melalui surat elektronik ini, kami menginformasikan bahwa akun Anda telah aktif dan terdaftar secara resmi sebagai peserta pada alur pembelajaran <strong style="color:#18181b;">SIMPRA</strong> dengan rincian sebagai berikut:
                            </p>

                            <!-- TABEL RINCIAN RESMI -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #e4e4e7; border-radius:8px; border-collapse:separate; overflow:hidden; margin-bottom:24px;">
                                <tr>
                                    <td width="38%" style="padding:12px 16px; background-color:#fafafa; border-bottom:1px solid #e4e4e7; font-size:13px; color:#52525b;">
                                        Nama Lengkap
                                    </td>
                                    <td width="62%" style="padding:12px 16px; background-color:#ffffff; border-bottom:1px solid #e4e4e7; font-size:13px; font-weight:700; color:#18181b;">
                                        {{ $userName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#fafafa; border-bottom:1px solid #e4e4e7; font-size:13px; color:#52525b;">
                                        Email Akun
                                    </td>
                                    <td style="padding:12px 16px; background-color:#ffffff; border-bottom:1px solid #e4e4e7; font-size:13px; color:#18181b;">
                                        {{ $userEmail }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#fafafa; border-bottom:1px solid #e4e4e7; font-size:13px; color:#52525b;">
                                        Nama Kelas
                                    </td>
                                    <td style="padding:12px 16px; background-color:#ffffff; border-bottom:1px solid #e4e4e7; font-size:13px; font-weight:700; color:#18181b;">
                                        {{ $className }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#fafafa; border-bottom:1px solid #e4e4e7; font-size:13px; color:#52525b;">
                                        Kode Kelas
                                    </td>
                                    <td style="padding:12px 16px; background-color:#ffffff; border-bottom:1px solid #e4e4e7; font-size:13px; font-family:'Courier New', Courier, monospace; font-weight:700; color:#4f46e5;">
                                        {{ $classCode }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 16px; background-color:#fafafa; font-size:13px; color:#52525b;">
                                        Waktu Bergabung
                                    </td>
                                    <td style="padding:12px 16px; background-color:#ffffff; font-size:13px; font-weight:700; color:#18181b;">
                                        {{ $joinedAt }}
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 24px; font-size:14px; line-height:1.65; color:#3f3f46;">
                                Email ini dapat disimpan sebagai bukti resmi kepesertaan kelas Anda. Apabila Anda tidak merasa melakukan pendaftaran ini, silakan segera menghubungi pengajar atau administrator sistem.
                            </p>

                            <p style="margin:0; font-size:14px; line-height:1.6; color:#3f3f46;">
                                Hormat kami,<br>
                                <strong style="color:#18181b;">Tim Akademik SIMPRA</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td style="padding:16px 32px; background-color:#fafafa; border-top:1px solid #e4e4e7; font-size:12px; line-height:1.5; color:#71717a;">
                            &copy; {{ date('Y') }} SIMPRA. Email ini dikirim secara otomatis oleh sistem, mohon tidak membalas pesan ini.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>