<?php

namespace MrJohnMain\Nina\Notifications\Help;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Reopen extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('Your Help Ticket Has Been Reopened')
                    ->greeting('Hi ' . $notifiable->name)
                    ->line('Your help ticket has been reopened')
                    ->action('View Ticket', route('help.show', $this->record->id));
    }
}