<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * A new booking, for whoever is notified of the site's submissions
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Booking extends \MrJohnMain\Nina\Notifications\Base
{
    public function toMail($notifiable)
    {
        $booking = $this->record;

        return (new MailMessage)
                    ->subject(__('nina::booking.admin-subject', ['appointment' => $booking->appointment->name]))
                    ->line(__('nina::booking.admin-line', [
                        'name' => $this->plain($booking->name),
                        'email' => $this->plain($booking->email),
                        'places' => $booking->places . ' ' . trans_choice('nina::booking.place', $booking->places),
                        'appointment' => $this->plain($booking->appointment->name),
                    ]))
                    ->line($booking->occurs_at->format('l j F Y, H:i'));
    }
}
