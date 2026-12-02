<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KelasDihapusSuperadminMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $dosenName;
    public string $className;
    public string $classCode;

    public function __construct(string $dosenName, string $className, string $classCode)
    {
        $this->dosenName = $dosenName;
        $this->className = $className;
        $this->classCode = $classCode;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan: Kelas ' . $this->className . ' Telah Dihapus',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kelas-dihapus-superadmin',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}