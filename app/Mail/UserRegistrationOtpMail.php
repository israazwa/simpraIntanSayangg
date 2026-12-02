<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserRegistrationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otpCode;
    public string $recipientName;

    public function __construct(?string $otpCode = null, string $recipientName = 'Superadmin')
    {
        // Otomatis generate 6-digit OTP baru setiap kali mailable diinstansiasi
        $this->otpCode = $otpCode ?? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->recipientName = $recipientName;
    }

    public function getOtpCode(): string
    {
        return $this->otpCode;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode OTP Konfirmasi Tambah Superadmin — SIMPRA',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user-registration-otp',
            with: [
                'otpCode' => $this->otpCode,
                'recipientName' => $this->recipientName,
            ],
        );
    }
}