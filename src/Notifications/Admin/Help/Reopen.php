<?php

namespace MrJohnMain\Nina\Notifications\Admin\Help;

use Illuminate\Notifications\Messages\MailMessage;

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
                    ->subject('A Help Ticket Has Been Reopened')
                    ->greeting('Hi ' . $notifiable->name)
                    ->line('A help ticket has been reopened')
                    ->action('View Ticket', route('admin.help.show', $this->record->id));
    }
}