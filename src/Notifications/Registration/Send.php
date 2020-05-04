<?php

namespace MrJohnMain\Nina\Notifications\Registration;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Send extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('You Have Been Invited to Use ' . config('app.name'))
                    ->greeting('Hi There')
                    ->line('You have been invited to join ' . config('app.name'))
                    ->line('Your unique registration code is ' . $notifiable->code)
                    ->action('Click Here to Register', route('register', ['code' => $notifiable->code]));
    }
}