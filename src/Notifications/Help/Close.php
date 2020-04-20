<?php

namespace MrJohnMain\Nina\Notifications\Help;

use Illuminate\Notifications\Messages\MailMessage;

class Close extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('Your Help Ticket Has Been Closed')
                    ->greeting('Hi ' . $notifiable->name)
                    ->line('Your help ticket has been closed')
                    ->line('Please don\'t hesitate to contact us if you have any further questions')
                    ->action('View Ticket', route('help.show', $this->record->id));
    }
}