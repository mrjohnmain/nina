<?php

namespace MrJohnMain\Nina\Notifications\Admin;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Order extends \MrJohnMain\Nina\Notifications\Base
{
    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $view = view()->exists('email.order.admin') ? 'email.order.admin' : 'nina::email.order.admin';

        return (new MailMessage)
                    ->subject('You Have a New Order')
                    ->markdown($view, ['order' => $this->record, 'admin' => $notifiable]);
    }

    /**
     * Only what finds the order, as closing an account does not clear an administrator's notifications
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return ['id' => $this->record->id, 'reference' => $this->record->reference];
    }
}
