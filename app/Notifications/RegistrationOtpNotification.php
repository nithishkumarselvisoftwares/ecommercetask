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
            ->subject('Verify your registration - '.config('app.name'))
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Thanks for registering with '.config('app.name').'.')
            ->line('Use this one-time code to verify your email address and complete your sign-up:')
            ->line($this->otp)
            ->line('This code expires in '.config('ecommerce.otp.expires_minutes').' minutes.')
            ->line('After verification, you can sign in and continue to your account.');
    }
}
