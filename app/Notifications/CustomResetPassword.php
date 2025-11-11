<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPassword extends Notification
{
    public string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
        ], false));

        return (new MailMessage)
            ->subject('Új jelszó igénylése') 
            ->view('emails.password-reset', [
                'url' => $resetUrl,
                'winery_name' => $notifiable->winery_name,
            ]);
    }
}
