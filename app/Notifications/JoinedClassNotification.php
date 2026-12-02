<?php

namespace App\Notifications;

use App\Models\Classes;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class JoinedClassNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Classes $class,
        public string $joinedAt,
        public string $userName
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $formattedDate = Carbon::parse($this->joinedAt)
            ->locale('id')
            ->translatedFormat('l, d F Y - H:i') . ' WIB';

        $targetEmail = $notifiable->routes['mail'] ?? $notifiable->email;

        // Path logo di folder public/logo.png
        $logoPath = public_path('logo.png');

        $mailMessage = (new MailMessage)
            ->subject('Konfirmasi Pendaftaran Kelas: ' . $this->class->name)
            ->markdown('emails.joined-class', [
                'userName' => $this->userName,
                'userEmail' => $targetEmail,
                'className' => $this->class->name,
                'classCode' => $this->class->class_code,
                'joinedAt' => $formattedDate,
            ]);

        // Lampirkan logo agar bisa dipanggil via CID di template markdown
        if (file_exists($logoPath)) {
            $mailMessage->attach($logoPath, [
                'as' => 'logo.png',
                'mime' => 'image/png',
            ]);
        }

        return $mailMessage;
    }
}