<?php

namespace MrJohnMain\Nina\Notifications\Registration;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Complete extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject(config('app.name') . ' Registration Complete')
                    ->line('Your registration for ' . config('app.name') . ' is now complete.')
                    ->line('Please keep your <strong>username</strong> and <strong>password</strong> safe as you will need them to access the system.')
                    ->line('Thank you for registering');
    }
}