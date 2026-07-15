<?php

namespace App\Support;

use Illuminate\Notifications\Messages\MailMessage;

final class MailSender
{
    public static function message(string $type): MailMessage
    {
        return (new MailMessage)->from(self::address(), self::name($type));
    }

    public static function address(): string
    {
        return (string) config('mail.from.address');
    }

    public static function name(string $type): string
    {
        return (string) config('mail.sender_names.'.$type, config('mail.from.name'));
    }
}
