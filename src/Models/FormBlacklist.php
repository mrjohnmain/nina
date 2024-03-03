<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormBlacklist extends Base
{
    /*
     * Form relationship
     */
    public function form() {
        return $this->belongsTo(Form::class);
    }

    /*
     * Test if response should be blacklisted against this criteria
     * @param FormResponse $response Response
     * @return boolean
     */
    public function test(FormResponse $response) {

        if(!$this->pattern) {
            return false;
        }

        if(filter_var($this->pattern, FILTER_VALIDATE_IP)) {
            if($response->ip == $this->pattern) {
                return true;
            }
        }
        else {
            foreach ($this->form->textFields as $field) {
                if($value = $response->valueFor($field)) {
                    if(stripos($value, $this->pattern) !== false) {
                        return true;
                    }
                }
            }
            
        }

        return false;
    }
}
