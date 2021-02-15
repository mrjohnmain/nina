<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Form;

use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\FormBlacklist;
use MrJohnMain\Nina\Http\Requests\Form\Blacklist as FormBlacklistRequest;
use Illuminate\Http\Request;

class BlacklistController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $form_id)
    {
        //Don't actually need the form ID, but let's keep it restful eh?

        return view('nina::admin.form.blacklist.edit')
                        ->with('blacklist', new FormBlacklist);
    }
}
