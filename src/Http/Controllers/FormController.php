<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Form;

class FormController extends Controller
{
    /**
     * Show a form, by its ID or reference. A request from a modal gets it without the page's layout
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $form)
    {
        $form = Form::findByReference($form);

        abort_unless($form && $form->active, 404);

        $name = $request->ajax() ? 'form.modal' : 'form.show';
        $view = view()->exists($name) ? view($name) : view('nina::' . $name);

        return $view->with('title', $form->name)
                    ->with('form', $form);
    }
}
