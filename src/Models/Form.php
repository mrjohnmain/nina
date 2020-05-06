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
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Field relationsip
     */
    public function fields() {
        return $this->hasMany(FormField::class)->sequenced();
    }

    /*
     * Active field relationsip
     */
    public function activeFields() {
        return $this->fields()->active();
    }

    /*
     * Response relationsip
     */
    public function responses() {
        return $this->hasMany(Response::class)->orderBy('id', 'desc');
    }
}
