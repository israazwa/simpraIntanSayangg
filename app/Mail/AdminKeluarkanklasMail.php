<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminKeluarkanklasMail extends Mailable
{
    use Queueable, SerializesModels;

    public $adminName;
    public $studentName;
    public $studentNim;
    public $className;

    public function __construct($adminName, $studentName, $studentNim, $className)
    {
        $this->adminName = $adminName;
        $this->studentName = $studentName;
        $this->studentNim = $studentNim;
        $this->className = $className;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pengeluaran Mahasiswa - ' . $this->className,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-dikeluarkan',
        );
    }
}