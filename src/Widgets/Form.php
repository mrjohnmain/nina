<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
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
            Log::info('Form widget honeypot triggered', $this->logContext());

            return $message;
        }

        $rules = $this->form->requiredFields()->pluck('form_fields.id')->mapWithKeys(function($id) {
            return ['field.' . $id => 'required'];
        });

        if($this->form->captcha && config('app.env') != 'local') {
            $rules->put('g-recaptcha-response', 'required|captcha');
        }

        try {
            request()->validate($rules->all());
        }
        catch(ValidationException $e) {
            Log::warning('Form widget validation failed', $this->logContext() + ['fields' => array_keys($e->errors())]);

            //Rethrow so the visitor still gets the standard validation redirect
            throw $e;
        }

        if($response = $this->form->responses()->create([])) {
            Log::info('Form widget response stored', $this->logContext() + [
                'response_id' => $response->id,
                'blacklisted' => (bool) $response->blacklist,
                'notified' => (bool) $response->sent_at,
            ]);

            return $message;
        }

        Log::error('Form widget could not store response', $this->logContext());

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
        if(!\MrJohnMain\Nina\Library\Component::enabled('form')) {
            return false;
        }

        $form = is_numeric($reference) ? \MrJohnMain\Nina\Models\Form::find($reference) : \MrJohnMain\Nina\Models\Form::findByReference($reference);

        // An inactive form neither shows nor takes submissions, as on its own page
        if($form?->active) {
            return new self($form);
        }

        Log::warning('Form widget reference not found', ['form' => $reference]);

        return false;
    }

    /**
     * Shared log context identifying the form
     * @return array
     */
    protected function logContext() {
        return ['form_id' => $this->form->id, 'form' => $this->form->reference];
    }
}
