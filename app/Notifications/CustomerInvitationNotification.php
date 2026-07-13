<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class CustomerInvitationNotification extends Notification implements ShouldQueue {use Queueable;public function __construct(private readonly string $url){}public function via(object $notifiable):array{return ['mail'];}public function toMail(object $notifiable):MailMessage{return(new MailMessage)->subject('Set your '.config('app.name').' password')->greeting('Hello '.$notifiable->name.',')->line('An administrator created a customer account for you. Set your own password using this secure, single-use link.')->action('Set password',$this->url)->line('The link expires in 60 minutes. No password has been sent by email.');}}
