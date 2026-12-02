<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminAkunDihapusMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $adminName;
    public string $adminEmail;

    public function __construct(string $adminName, string $adminEmail)
    {
        $this->adminName = $adminName;
        $this->adminEmail = $adminEmail;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan: Akun Dosen/Admin SIMPRA Anda Telah Dihapus',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-akun-dihapus',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}