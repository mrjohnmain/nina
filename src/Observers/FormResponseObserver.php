<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\FormResponse;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormResponseObserver
{
    /**
     * Handle the "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\FormResponse  $response
     * @return void
     */
    public function created(FormResponse $response)
    {
        $field_ids = $response->form ? $response->form->fields()->pluck('id')->all() : [];

        foreach ((array) request()->field as $id => $value) {
            if(in_array($id, $field_ids)) {
                $response->responseValues()->create(['form_field_id' => $id, 'value' => $value]);
            }
        }

        $response->blacklistOrSend();
    }
}
