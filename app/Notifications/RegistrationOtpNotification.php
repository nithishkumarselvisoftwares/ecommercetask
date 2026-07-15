<?php

namespace App\Notifications;

use App\Support\MailSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationOtpNotification extends Notification implements ShouldQueue, ShouldBeEncrypted
{
    use Queueable;

    public const CONTEXT_REGISTRATION = 'registration';

    public const CONTEXT_SIGN_IN = 'sign_in';

    public const CONTEXT_PASSWORD_RESET = 'password_reset';

    public int $tries = 3;

    public function __construct(
        private readonly string $otp,
        private readonly string $context = self::CONTEXT_REGISTRATION,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        [$senderType, $subject, $instruction] = match ($this->context) {
            self::CONTEXT_SIGN_IN => [
                'sign_in',
                'Verify your sign in - '.config('app.name'),
                'Use this one-time code to complete your sign in:',
            ],
            self::CONTEXT_PASSWORD_RESET => [
                'password_reset',
                'Password reset code - '.config('app.name'),
                'Use this one-time code to reset your password:',
            ],
            default => [
                'verification',
                'Verify your registration - '.config('app.name'),
                'Use this one-time code to verify your email address and complete your sign-up:',
            ],
        };

        $mail = MailSender::message($senderType)
            ->subject($subject)
            ->greeting('Hello '.$notifiable->name.',')
            ->line($instruction)
            ->line($this->otp)
            ->line('This code expires in '.config('ecommerce.otp.expires_minutes').' minutes.')
            ->line('If you did not request this code, you can safely ignore this email.');

        if ($this->context === self::CONTEXT_REGISTRATION) {
            $mail->line('After verification, you can sign in and continue to your account.');
        }

        return $mail;
    }
}
