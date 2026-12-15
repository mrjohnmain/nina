<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * Tells someone who booked that the appointment's time has changed, and their places moved with it
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BookingMoved extends \MrJohnMain\Nina\Notifications\Base
{
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $booking = $this->record;

        return (new MailMessage)
                    ->subject(__('nina::booking.moved-subject', ['appointment' => $booking->appointment->name]))
                    ->greeting($this->plain($booking->name))
                    ->line(__('nina::booking.moved'))
                    ->line($this->plain($booking->appointment->name))
                    ->line($booking->occurs_at->format('l j F Y, H:i'))
                    ->action($booking->appointment->name, route('calendar.appointment.show', [$booking->appointment->calendar_id, $booking->appointment_id]));
    }
}
