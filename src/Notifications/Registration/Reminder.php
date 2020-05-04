<?php

namespace MrJohnMain\Nina\Notifications\Registration;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Reminder extends \MrJohnMain\Nina\Notifications\Base
{
    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                        ->subject(config('app.name') . ' Registration Reminder')
                        ->line('We noticed that you haven\'t yet registered for ' . config('app.name') . '.')
                        ->line('This invitation expires on ' . $notifiable->expires_at->format('d/m/Y') . '.')
                        ->action('Click Here to Register', route('register', ['code' => $notifiable->code]));
    }
}