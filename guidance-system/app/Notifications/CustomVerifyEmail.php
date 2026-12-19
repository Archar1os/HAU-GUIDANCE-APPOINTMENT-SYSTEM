<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomVerifyEmail extends Notification
{
    use Queueable;

    public $password;
    public $url;

    public function __construct($password, $url)
    {
        $this->password = $password;
        $this->url = $url;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to HAU Guidance - Verify Your Email')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your account has been successfully created.')
            ->line('Here is your temporary password:')
            ->line('**' . $this->password . '**')
            ->action('Verify Email Address', $this->url)
            ->line('Please log in using this temporary password. You will be prompted to change it immediately for your security.')
            ->salutation('Regards, HAU Guidance and Counseling Office');
    }
}