<?php

namespace MrJohnMain\Nina\Notifications\User;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Password extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('New User Account On ' . config('app.name'))
                    ->greeting('Hi There')
                    ->line('You have been registered for an account on ' . config('app.name'))
                    ->line('Before you log in you must set up your password.')
                    ->action('Click Here to Set Your Password and Login', \URL::temporarySignedRoute('password.set', now()->addDays(config('nina.auth.password-link-days', 7)), [$notifiable->id]));
    }
}