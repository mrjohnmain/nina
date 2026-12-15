<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * Asks someone who signed up to a newsletter to confirm it was them
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class NewsletterConfirmation extends \MrJohnMain\Nina\Notifications\Base
{
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject(__('nina::newsletter.subject', ['site' => config('app.name')]))
                    ->line(__('nina::newsletter.confirm-line', ['site' => config('app.name')]))
                    ->action(__('nina::newsletter.confirm'), route('newsletter.confirm', $this->record->token))
                    ->line(__('nina::newsletter.ignore'));
    }
}
