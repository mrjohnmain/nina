<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Form;

use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\FormField;
use MrJohnMain\Nina\Http\Requests\Form\Field as FormFieldRequest;
use Illuminate\Http\Request;

class FieldController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the field dashboard
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.field.index')
                            ->with('title', $form->title)
                            ->with('form', $form);
        }

        abort(404);
    }

    /**
     * Show the field listing
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.field.list')
                        ->with('form', $form);
        }

        abort(404);
    }

    /**
     * Sort the fields
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function sort(Request $request) {
        if($request->field && is_array($request->field)) {
            foreach($request->field as $index => $field_id) {
                FormField::where('id', $field_id)->update(['sequence' => $index + 1]);
            }

            return $this->sendSuccess('Fields reordered');
        }

        return $this->sendFailure('Invalid data');
    }

    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            return view('nina::admin.form.field.edit')
                            ->with('title', 'Create Field')
                            ->with('form', $form)
                            ->with('field', new FormField());
        }

        abort(404);
    }

    /**
     * Store a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(FormFieldRequest $request, $form_id)
    {
        if($form = Form::find($form_id)) {
            if($field = $form->fields()->create($request->all())) {

                return $this->sendSuccess('The Field has been created');
            }
        }

        abort(404);
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $form_id, $field_id)
    {
        return redirect()->route('admin.form.field.edit', [$form_id, $field_id]);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $form_id, $field_id)
    {
        if($form = Form::find($form_id)) {
            if($field = $form->fields()->where('form_fields.id', $field_id)->first()) {

                return view('nina::admin.form.field.edit')
                                ->with('title', 'Editing ' . $form->title)
                                ->with('form', $form)
                                ->with('field', $field);
            }

        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(FormFieldRequest $request, $form_id, $field_id)
    {
        if($form = Form::find($form_id)) {
            if($field = $form->fields()->where('form_fields.id', $field_id)->first()) {

                if($field->update($request->all()))
                    return $this->sendSuccess('The Field has been updated');

                return $this->sendFailure();
            }

        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $form_id, $field_id)
    {
        if($form = Form::find($form_id)) {
            if($field = $form->fields()->where('form_fields.id', $field_id)->first()) {

                $field->delete();

                return $this->sendSuccess('The field has been deleted');
            }

        }

        abort(404);
    }
}
