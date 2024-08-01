<?php

namespace MrJohnMain\Nina\Notifications;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class TestEmail extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('Test Email From ' . config('app.name'))
                    ->greeting('Hi There')
                    ->line('This is a test email from ' . config('app.name'))
                    ->action('Thanks', route('home'));
    }
}