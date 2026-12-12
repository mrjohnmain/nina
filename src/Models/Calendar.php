<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Calendar extends Base
{
    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Appointment relationship
     */
    public function appointments() {
        return $this->hasMany(Appointment::class)->ordered();
    }

    /*
     * Active appointment relationship
     */
    public function activeAppointments() {
        return $this->appointments()->active();
    }

    /*
     * Check if authorised
     * @return boolean
     */
    public function getAuthorisedAttribute() {
        return \Auth::check() && (\Auth::id() == $this->user_id || \Auth::user()->isAdmin());
    }
}
