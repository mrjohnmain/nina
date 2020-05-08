<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Form extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Field relationship
     */
    public function fields() {
        return $this->hasMany(FormField::class)->sequenced();
    }

    /*
     * Active field relationship
     */
    public function activeFields() {
        return $this->fields()->active();
    }

    /*
     * Response relationship
     */
    public function responses() {
        return $this->hasMany(Response::class)->orderBy('id', 'desc');
    }
}
