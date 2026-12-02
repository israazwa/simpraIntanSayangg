<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SuperadminKonfirmasiHapusAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $superadminName;
    public string $deletedAdminName;
    public string $deletedAdminEmail;

    public function __construct(string $superadminName, string $deletedAdminName, string $deletedAdminEmail)
    {
        $this->superadminName = $superadminName;
        $this->deletedAdminName = $deletedAdminName;
        $this->deletedAdminEmail = $deletedAdminEmail;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Penghapusan Akun Admin/Dosen: ' . $this->deletedAdminName,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.superadmin-konfirmasi-hapus-admin',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}