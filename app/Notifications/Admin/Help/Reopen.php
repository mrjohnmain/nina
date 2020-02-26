<?php

namespace App\Notifications\Admin\Help;

use Illuminate\Notifications\Messages\MailMessage;

class Reopen extends \App\Notifications\Base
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