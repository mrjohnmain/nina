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
        foreach (request()->field as $id => $value) {
            $response->responseValues()->create(['form_field_id' => $id, 'value' => $value]);
        }

        if($response->shouldBlacklist()) {
            $response->update(['blacklist' => true]);
            $response->delete();
        }
    }
}
