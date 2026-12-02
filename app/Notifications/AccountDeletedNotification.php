<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountDeletedNotification extends Notification
{
    use Queueable;

    public function __construct(public string $userName)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pemberitahuan: Akun SIMPRA Anda Telah Dihapus')
            ->greeting('Halo ' . $this->userName . ',')
            ->line('Kami ingin memberitahukan bahwa akun SIMPRA Anda beserta seluruh data di dalamnya telah berhasil dihapus secara permanen.')
            ->line('Jika Anda tidak pernah merasa melakukan tindakan penghapusan ini, segera hubungi tim dukungan kami.')
            ->salutation('Salam hormat, Tim SIMPRA');
    }
}