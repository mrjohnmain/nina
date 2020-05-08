<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Base;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Form implements \MrJohnMain\Nina\Interfaces\Widget {

    protected $form;

    /**
     * Constructor
     * @param Base $form The form
     */
    public function __construct(Base $form) {
        $this->form = $form;
    }

    /**
     * Process any submission logic
     * @return boolean
     */
    public function process() {

    }

    /**
     * Check if we have an uploaded file
     * @return string
     */
    public function render() {
        return view('nina::widget.form')
                    ->with('form', $this->form)
                    ->render();
    }

    /**
     * Load by reference
     * @return string
     */
    public static function load($reference) {
        if($form = \MrJohnMain\Nina\Models\Form::findByReference($reference))
            return with(new self($form));

        return false;
    }
}