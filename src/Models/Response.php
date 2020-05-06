<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Response extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Form relationsip
     */
    public function form() {
        return $this->belongsTo(Form::class);
    }

    /*
     * Response value relationsip
     */
    public function responseValues() {
        return $this->hasMany(ResponseValue::class);
    }
}
