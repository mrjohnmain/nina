<?php

namespace MrJohnMain\Nina\Notifications\Order;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * An email to whoever placed an order, who may have no account. Its words are in
 * email/order/{template}, which a site can replace.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class Base extends \MrJohnMain\Nina\Notifications\Base
{
    protected $template;

    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $view = 'email.order.' . $this->template;

        return (new MailMessage)
                    ->subject($this->subject())
                    ->markdown(view()->exists($view) ? $view : 'nina::' . $view, ['order' => $this->record] + $this->details());
    }

    /**
     * @return string
     */
    abstract protected function subject();

    /**
     * More for the template than the order
     * @return array
     */
    protected function details()
    {
        return [];
    }
}
