<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\Response;
use Illuminate\Support\Facades\Validator;

class WidgetController extends Controller
{
    /**
     * Store a response
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $reference, $id)
    {
        if($form = Form::find($id)) {

            if(!$form->active)
                abort(403);

            if($response = Response::create($request->all())) {
                return $this->sendSuccess();
            }
        }

        abort(404);
    }
}
