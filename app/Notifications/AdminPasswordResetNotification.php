<?php

namespace App\Notifications;

use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminPasswordResetNotification extends Notification implements ShouldQueue, ShouldBeEncrypted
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
        return MailSender::message('admin_security')
            ->subject('Admin password reset - '.config('app.name'))
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Use this one-time code to reset your Super Admin password:')
            ->line($this->otp)
            ->line('This code expires in '.config('ecommerce.otp.expires_minutes').' minutes.')
            ->line('If you did not request this, ignore this email.');
    }
}
