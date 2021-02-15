<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormResponse extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Form relationship
     */
    public function form() {
        return $this->belongsTo(Form::class);
    }

    /*
     * Response value relationship
     */
    public function responseValues() {
        return $this->hasMany(FormResponseValue::class);
    }

    /*
     * Value for field
     * @param \MrJohnMain\Nina\Models\FormField $field Field
     * @return string
     */
    public function valueFor($field) {
        if($response_value = $this->responseValues()->where('form_response_values.form_field_id', $field->id)->first())
            return $response_value->value;

        return '';
    }

    /*
     * Check if should blacklist
     * @return boolean
     */
    public function shouldBlacklist() {

        foreach ($this->form->blacklists as $blacklist) {
            if(!$blacklist->test($this))
                return true;
        }

        return false;
    }
}
