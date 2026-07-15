<?php

namespace App\Notifications;

use App\Support\MailSender;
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
        $mail = MailSender::message('security')
            ->subject('New sign-in from '.$this->details['device'])
            ->greeting('Hello '.$notifiable->name.',')
            ->line('A successful sign-in to your account was detected.')
            ->line('Time: '.$this->details['time'])
            ->line('Device: '.$this->details['device'])
            ->line('Approximate location: '.$this->details['location']);

        if (! empty($this->details['maps_url'])) {
            $mail->action('View on Google Maps', $this->details['maps_url']);
        }

        return $mail->line('If this was not you, change your password immediately and contact support.');
    }
}
