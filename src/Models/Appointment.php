<?php

namespace MrJohnMain\Nina\Models;

class Appointment extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $dates = ['start_at', 'end_at', 'created_at', 'updated_at'];

    /*
     * Calendar relationsip
     */
    public function calendar() {
        return $this->belongsTo(Calendar::class);
    }
}
