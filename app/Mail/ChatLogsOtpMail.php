<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChatLogsOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otpCode;
    public string $requesterName;
    public string $requesterEmail;
    public string $requestedAt;

    public function __construct(string $otpCode, string $requesterName, string $requesterEmail, string $requestedAt)
    {
        $this->otpCode = $otpCode;
        $this->requesterName = $requesterName;
        $this->requesterEmail = $requesterEmail;
        $this->requestedAt = $requestedAt;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[SIMPRA Security] Kode Verifikasi Akses Chat Logs AI',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.chat-logs-otp',
        );
    }
}