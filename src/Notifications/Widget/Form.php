<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Form extends \MrJohnMain\Nina\Notifications\Base
{
    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $message = (new MailMessage)
                    ->subject(config('app.name') . ' Submission for ' . $this->record->form->name)
                    ->line('You have received a new ' . $this->record->form->name . ' submission on ' . config('app.name') . '.');

        foreach($this->record->responseValues as $value) {
            $message->line($value->formField->name . ': ' . $value->value);
        }

        return $message;
    }
}