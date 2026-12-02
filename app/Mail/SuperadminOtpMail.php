<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuperadminOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otpCode;

    public function __construct(string $otpCode)
    {
        $this->otpCode = $otpCode;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Akses Pengaturan AI — SIMPRA Superadmin',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: "
                <div style='font-family: Arial, sans-serif; padding: 24px; color: #1E1B4B; max-width: 500px; border: 1px solid #E8E2F0; rounded: 16px;'>
                    <h2 style='color: #7C3AED; margin-top: 0;'>Akses Pengaturan AI SIMPRA</h2>
                    <p>Permintaan kode verifikasi OTP dilakukan untuk membuka halaman <strong>Pengaturan AI Platform</strong>.</p>
                    <div style='background-color: #F8F5FF; border: 1px border #D9CEEE; padding: 16px; text-align: center; margin: 20px 0; border-radius: 12px;'>
                        <span style='font-size: 36px; font-weight: bold; letter-spacing: 8px; color: #5B21B6;'>{$this->otpCode}</span>
                    </div>
                    <p style='font-size: 13px; color: #625D78;'>Kode ini berlaku selama <strong>5 menit</strong> dan dikirimkan ke seluruh jajaran Superadmin.</p>
                </div>
            ",
        );
    }
}