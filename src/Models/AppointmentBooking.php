<?php

namespace MrJohnMain\Nina\Models;

/**
 * Someone's places at one time an appointment happens
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AppointmentBooking extends Base
{
    protected $casts = ['occurs_at' => 'datetime', 'places' => 'integer'];

    /*
     * Appointment relationship
     */
    public function appointment() {
        return $this->belongsTo(Appointment::class);
    }
}
