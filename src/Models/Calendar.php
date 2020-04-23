<?php

namespace MrJohnMain\Nina\Models;

class Calendar extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Appointment relationsip
     */
    public function appointments() {
        return $this->hasMany(Appointment::class);
    }
}
