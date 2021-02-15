<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormResponseValue extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Response relationship
     */
    public function response() {
        return $this->belongsTo(FormResponse::class);
    }

    /*
     * Form field relationship
     */
    public function formField() {
        return $this->belongsTo(FormField::class);
    }
}
