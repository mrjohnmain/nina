<?php

namespace MrJohnMain\Nina\Notifications\Registration;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Accepted extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject(config('app.name') . ' Registration')
                    ->line($this->record->user->name . ' (' . $this->record->user->email . ') has registered on ' . config('app.name') . '.');
    }
}