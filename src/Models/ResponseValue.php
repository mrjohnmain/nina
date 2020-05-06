<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ResponseValue extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Response relationsip
     */
    public function response() {
        return $this->belongsTo(Response::class);
    }

    /*
     * Form field relationsip
     */
    public function formField() {
        return $this->belongsTo(FormField::class);
    }
}
