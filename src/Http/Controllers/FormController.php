<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Form;
use Illuminate\Support\Facades\Validator;

class FormController extends Controller
{
    /**
     * Show a form
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $id)
    {
        if($form = Form::find($id)) {

            if(!$form->active)
                abort(403);

            $view = view()->exists('form.show') ? view('form.show') : view('nina::form.show');

            return $view->with('title', $form->name)
                        ->with('form', $form));
        }

        abort(404);
    }
}
