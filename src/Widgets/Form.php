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
     * @return \MrJohnMain\Nina\Models\Response|false
     */
    public function process() {

        $message = 'Thank you. Your ' . $this->form->name . ' Submission has been received.';

        //Handle honeypot
        if(request()->hny)
            return $message;

        $rules = $this->form->requiredFields()->pluck('form_fields.id')->mapWithKeys(function($id) {
            return ['field.' . $id => 'required'];
        });

        if($this->form->captcha)
            $rules->put('g-recaptcha-response', 'required|captcha');

        request()->validate($rules->all());

        if($response = $this->form->responses()->create([])) {

            foreach (request()->field as $id => $value) {
                $response->responseValues()->create(['form_field_id' => $id, 'value' => $value]);
            }

            \MrJohnMain\Nina\Helpers\User::admin()->notify(new \MrJohnMain\Nina\Notifications\Widget\Form($response));

            return $message;
        }

        return false;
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
     * Load by reference or ID
     * @return string
     */
    public static function load($reference) {
        if(is_numeric($reference))
            $form = \MrJohnMain\Nina\Models\Form::find($reference);
        else
            $form = \MrJohnMain\Nina\Models\Form::findByReference($reference);

        if($form)
            return with(new self($form));

        return false;
    }
}