<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * Confirms a booking to whoever made it, who has no account
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BookingConfirmation extends \MrJohnMain\Nina\Notifications\Base
{
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $booking = $this->record;

        return (new MailMessage)
                    ->subject(__('nina::booking.subject', ['appointment' => $booking->appointment->name]))
                    ->greeting($this->plain($booking->name))
                    ->line(__('nina::booking.confirmation'))
                    ->line($this->plain($booking->appointment->name))
                    ->line($booking->occurs_at->format('l j F Y, H:i'))
                    ->line($booking->places . ' ' . trans_choice('nina::booking.place', $booking->places))
                    ->action($booking->appointment->name, route('calendar.appointment.show', [$booking->appointment->calendar_id, $booking->appointment_id]));
    }
}
