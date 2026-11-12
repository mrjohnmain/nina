<?php

namespace MrJohnMain\Nina\Notifications\Admin;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Help extends \MrJohnMain\Nina\Notifications\Base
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
                    ->subject('You Have a New Help Ticket')
                    ->greeting('Hi ' . $notifiable->name)
                    ->line('You have a new help ticket')
                    ->action('View Ticket', route('admin.help.show', $this->record->id))
                    ->line('You have received this email as a you are a designated administrator on ' . config('app.name'));
    }
}