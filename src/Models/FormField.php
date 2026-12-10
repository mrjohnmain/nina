<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormField extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Scope a query to include only required records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRequired($query)
    {
        return $query->where('form_fields.required', true);
    }

    /**
     * Scope a query to include only required records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNumeric($query)
    {
        return $query->where('form_fields.numeric', true);
    }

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
     * Check if text
     * @return boolean
     */
    public function isText() {
        return $this->type == 'text';
    }

    /*
     * Check if email
     * @return boolean
     */
    public function isEmail() {
        return $this->type == 'text' && $this->email;
    }

    /*
     * Check if numeric
     * @return boolean
     */
    public function isNumeric() {
        return $this->type == 'text' && $this->numeric;
    }

    /*
     * Check if textarea
     * @return boolean
     */
    public function isTextarea() {
        return $this->type == 'textarea';
    }

    /*
     * Check if checkbox
     * @return boolean
     */
    public function isCheckbox() {
        return $this->type == 'checkbox';
    }

    /*
     * Get attributes
     * @return string
     */
    public function getAttributesAttribute() {
        $attributes = ['placeholder' => $this->placeholder, 'class' => 'form-control'];

        if($this->required)
            $attributes['required'] = 'required';

        if($this->isTextarea()) {
            $attributes['rows'] = 1;
            $attributes['cols'] = null;
        }

        return $attributes;
    }
}
