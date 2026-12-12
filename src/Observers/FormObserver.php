<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Form;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class FormObserver
{
    /**
     * Handle the "saved" event.
     *
     * @param  \MrJohnMain\Nina\Models\Form  $form
     * @return void
     */
    public function saved(Form $form)
    {
        // The edit form always submits this, so anything else saving a form leaves them alone
        if(!request()->has('blacklist_submitted')) {
            return;
        }

        $form->blacklists()->delete();

        if(request()->blacklist_pattern && is_array(request()->blacklist_pattern)) {
            foreach (array_filter(request()->blacklist_pattern) as $pattern) {
                $form->blacklists()->create(['pattern' => $pattern]);
            }
        }

    }
}
