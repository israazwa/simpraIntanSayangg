<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class ExportMahasiswaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $adminName;
    public $className;
    public $filePath;
    public $fileName;
    public $mimeType;

    public function __construct($adminName, $className, $filePath, $fileName, $mimeType)
    {
        $this->adminName = $adminName;
        $this->className = $className;
        $this->filePath = $filePath;
        $this->fileName = $fileName;
        $this->mimeType = $mimeType;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Laporan Ekspor Mahasiswa - Kelas ' . $this->className,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.export-mahasiswa',
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->filePath)
                ->as($this->fileName)
                ->withMime($this->mimeType),
        ];
    }
}