<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginDetectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly array $details) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New login detected')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A successful login to your account was detected.')
            ->line('Time: '.$this->details['time'])
            ->line('IP address: '.$this->details['ip'])
            ->line('Location: '.$this->details['location'])
            ->line('Browser/device: '.$this->details['device'])
            ->line('If this was not you, change your password immediately and contact support.');
    }
}
