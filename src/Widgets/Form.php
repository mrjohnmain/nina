<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Form implements Widget {

    protected $form;

    /**
     * Constructor
     * @param Base $form The form
     */
    public function __construct(?Base $form = null) {
        $this->form = $form;
    }

    /**
     * Process any submission logic
     * @param Request $request Request
     * @return \MrJohnMain\Nina\Models\FormResponse|false
     */
    public function process(Request $request) {

        $message = 'Thank you. Your ' . $this->form->name . ' Submission has been received.';

        //Handle honeypot
        if(request()->hny) {
            return $message;
        }

        $rules = $this->form->requiredFields()->pluck('form_fields.id')->mapWithKeys(function($id) {
            return ['field.' . $id => 'required'];
        });

        if($this->form->captcha && config('app.env') != 'local') {
            $rules->put('g-recaptcha-response', 'required|captcha');
        }

        request()->validate($rules->all());

        if($response = $this->form->responses()->create([])) {
            return $message;
        }

        return false;
    }

    /**
     * Check if we have an uploaded file
     * @return Widget
     */
    public function render() {
        return view('nina::widget.form')
                    ->with('form', $this->form)
                    ->render();
    }

    /**
     * Load by reference or ID
     * @return string
     */
    public static function load($reference) {
        if(is_numeric($reference)) {
            $form = \MrJohnMain\Nina\Models\Form::find($reference);
        }
        else {
            $form = \MrJohnMain\Nina\Models\Form::findByReference($reference);
        }

        if($form) {
            return with(new self($form));
        }

        return false;
    }
}