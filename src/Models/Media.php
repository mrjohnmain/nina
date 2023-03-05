<?php namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Media extends Base {

    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Imageable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $attributes = [
        'active' => true
    ];

    /*
     * Check if visible **compatibility**
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        return $this->active;
    }

    /**
     * Image attribute
     */
    public function getImageAttribute()
    {
        return $this->images()->first();
    }
}
