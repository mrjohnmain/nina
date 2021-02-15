<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Response;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ResponseObserver
{
    /**
     * Handle the "created" event.
     *
     * @param  \MrJohnMain\Nina\Models\Response  $response
     * @return void
     */
    public function created(Response $response)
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
