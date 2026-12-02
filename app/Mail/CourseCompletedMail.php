<?php

namespace App\Mail;

use App\Models\Classes;
use App\Models\LearningLayout;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CourseCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Classes $class;
    public string $completedAt;
    public int $totalItems;

    public function __construct(User $user, Classes $class, ?string $completedAt = null)
    {
        $this->user = $user;
        $this->class = $class;
        $this->completedAt = $completedAt ?? now()->translatedFormat('d F Y, H:i') . ' WIB';
        $this->totalItems = LearningLayout::where('class_id', $class->id)->count();
    }

    public function envelope(): Envelope
    {
        $className = $this->class->title ?? $this->class->name ?? 'VRaintomy';

        return new Envelope(
            subject: 'Bukti Penyelesaian Materi Pembelajaran - ' . $className,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.course-completed',
        );
    }
}