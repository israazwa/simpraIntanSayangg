<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MahasiswaKeluarkanklasMail extends Mailable
{
    use Queueable, SerializesModels;

    public $studentName;
    public $className;
    public $classCode;

    public function __construct($studentName, $className, $classCode)
    {
        $this->studentName = $studentName;
        $this->className = $className;
        $this->classCode = $classCode;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pembaruan Status Keanggotaan Kelas: ' . $this->className,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.mahasiswa-dikeluarkan',
        );
    }
}