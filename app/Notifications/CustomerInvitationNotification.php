<?php

namespace App\Notifications;

use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly string $url) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return MailSender::message('accounts')
            ->subject('Activate your '.config('app.name').' account')
            ->greeting(filled($notifiable->name) ? 'Hello '.$notifiable->name.',' : 'Welcome to '.config('app.name').',')
            ->line('An administrator created a customer account for this email address.')
            ->line('Use the secure button below to create your password and activate your account.')
            ->action('Activate account and set password', $this->url)
            ->line('This single-use link expires in '.config('ecommerce.customer_invitation.expires_minutes', 60).' minutes.');
    }
}
