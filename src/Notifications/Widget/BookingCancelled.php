<?php

namespace MrJohnMain\Nina\Notifications\Widget;

use Illuminate\Notifications\Messages\MailMessage;

/**
 * Tells someone who booked that the appointment has been deleted, and their booking with it
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BookingCancelled extends \MrJohnMain\Nina\Notifications\Base
{
    protected $appointment;
    protected $time;
    protected $places;

    public function __construct($record = null)
    {
        parent::__construct($record);

        // Kept now, as the booking will be gone by the time a queue sends this
        $this->appointment = $record->appointment->name;
        $this->time = $record->occurs_at->format('l j F Y, H:i');
        $this->places = $record->places;
        $this->record = null;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject(__('nina::booking.cancelled-subject', ['appointment' => $this->appointment]))
                    ->line(__('nina::booking.cancelled', ['appointment' => $this->plain($this->appointment)]))
                    ->line($this->time)
                    ->line($this->places . ' ' . trans_choice('nina::booking.place', $this->places));
    }
}
