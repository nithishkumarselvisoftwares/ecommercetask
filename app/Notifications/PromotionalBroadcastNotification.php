<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

class PromotionalBroadcastNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $subject,
        private readonly string $headline,
        private readonly string $message,
        private readonly ?string $headerImagePath = null,
        private readonly ?string $footerImagePath = null,
        private readonly ?string $buttonText = null,
        private readonly ?string $buttonUrl = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $unsubscribeUrl = URL::signedRoute('marketing.unsubscribe', ['user' => $notifiable->getKey()]);
        $mail = (new MailMessage)
            ->subject($this->subject)
            ->greeting('Hello '.$notifiable->name.',')
            ->markdown('notifications.promotional-broadcast', [
                'headline' => $this->headline,
                'content' => $this->message,
                'headerImageCid' => $this->imageExists($this->headerImagePath) ? 'broadcast-header@bluriz.local' : null,
                'footerImageCid' => $this->imageExists($this->footerImagePath) ? 'broadcast-footer@bluriz.local' : null,
                'buttonText' => $this->buttonText,
                'buttonUrl' => $this->buttonUrl,
                'notifiable' => $notifiable,
                'appName' => config('app.name'),
                'unsubscribeUrl' => $unsubscribeUrl,
            ]);

        $mail->withSymfonyMessage(function (Email $message) use ($unsubscribeUrl): void {
            $message->getHeaders()->addTextHeader('List-Unsubscribe', '<'.$unsubscribeUrl.'>');
            $message->getHeaders()->addTextHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
            $this->embedImage($message, $this->headerImagePath, 'broadcast-header@bluriz.local');
            $this->embedImage($message, $this->footerImagePath, 'broadcast-footer@bluriz.local');
        });

        return $mail;
    }

    private function imageExists(?string $path): bool
    {
        return $path !== null && Storage::disk('public')->exists($path);
    }

    private function embedImage(Email $message, ?string $path, string $contentId): void
    {
        if (! $this->imageExists($path)) {
            return;
        }

        $disk = Storage::disk('public');
        $message->addPart(
            (new DataPart(new File($disk->path($path)), basename($path), $disk->mimeType($path) ?: null))
                ->asInline()
                ->setContentId($contentId),
        );
    }
}
