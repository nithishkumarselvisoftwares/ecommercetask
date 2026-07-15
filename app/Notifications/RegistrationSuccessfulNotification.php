<?php

namespace App\Notifications;

use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationSuccessfulNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return MailSender::message('accounts')
            ->subject('Registration successful - '.config('app.name'))
            ->greeting('Hello '.$notifiable->name.',')
            ->line('Your account has been registered successfully.')
            ->line('Your email address is now verified and your account is ready to use.')
            ->line('Please complete your profile to make checkout and delivery faster.')
            ->action('Complete your profile', route('profile.complete'))
            ->line('Thanks for joining '.config('app.name').'.');
    }
}
