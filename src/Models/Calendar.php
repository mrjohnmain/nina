<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Calendar extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Appointment relationsip
     */
    public function appointments() {
        return $this->hasMany(Appointment::class)->ordered();
    }

    /*
     * Active appointment relationsip
     */
    public function activeAppointments() {
        return $this->appointments()->active();
    }
}
