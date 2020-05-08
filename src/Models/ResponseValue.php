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
     * Response relationship
     */
    public function response() {
        return $this->belongsTo(Response::class);
    }

    /*
     * Form field relationship
     */
    public function formField() {
        return $this->belongsTo(FormField::class);
    }
}
