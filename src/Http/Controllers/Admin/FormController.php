<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Http\Requests\Form as FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FormController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the form dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.form.index')
                    ->with('title', 'Forms')
                    ->with('forms', Form::orderBy('name', 'asc')->get());
    }

    /**
     * Show the form list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.form.list')
                    ->with('forms', Form::orderBy('name', 'asc')->get());
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.form.create')
                    ->with('title', 'Create New Form');
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(FormRequest $request)
    {
        if($form = Form::create($request->all()))
            return $this->sendSuccess('The Form has been created');

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.show')
                        ->with('title', 'Editing ' . $form->name)
                        ->with('form', $form);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.edit')
                        ->with('title', 'Editing ' . $form->name)
                        ->with('form', $form);
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(FormRequest $request, $form_id)
    {
        if($form = Form::find($form_id)) {

            if($form->update($request->all()))
                return $this->sendSuccess('The Form has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            $form->delete();

            return $this->sendSuccess('The Form has been deleted');
        }

        abort(404);
    }
}
