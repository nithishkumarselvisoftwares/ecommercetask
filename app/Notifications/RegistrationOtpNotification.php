<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationOtpNotification extends Notification implements ShouldQueue, ShouldBeEncrypted
{
    use Queueable;

    public int $tries = 3;

    public function __construct(private readonly string $otp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(config('app.name').' email verification code')
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Use this one-time code to verify your email address:')
            ->line($this->otp)
            ->line('This code expires in '.config('ecommerce.otp.expires_minutes').' minutes.')
            ->line('Never share this code. If you did not create this account, you can ignore this email.');
    }
}
