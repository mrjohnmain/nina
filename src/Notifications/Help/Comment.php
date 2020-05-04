<?php

namespace MrJohnMain\Nina\Notifications\Help;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Comment extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('You Have a New Response to Your Help Ticket')
                    ->greeting('Hi ' . $notifiable->name)
                    ->line('You have a new response to your help ticket')
                    ->action('View Ticket', route('help.show', $this->record->id))
                    ->line('Thank you for using ' . config('app.name'));
    }
}