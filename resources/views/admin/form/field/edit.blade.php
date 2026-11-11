@if($field->exists)

    {!! Form::open(['route' => ['admin.form.field.update', $form->id, $field->id], 'method' => 'put', 'class' => 'form-field-update ajax-form', 'data-load' => '.field-list']) !!}

@else

    {!! Form::open(['route' => ['admin.form.field.store', $form->id], 'method' => 'post', 'class' => 'form-field-update ajax-form', 'data-load' => '.field-list']) !!}

@endif

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $field->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($field->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $field->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($field->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group select-fixed">

            <label>Input Type</label>

            {!! Form::select('type', ['text' => 'Text', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'], $field->type, ['placeholder' => 'Select...', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Placeholder</label>

            {!! Form::text('placeholder', $field->placeholder, ['placeholder' => 'Placeholder', 'class' => 'form-control']) !!}

        </div>

        <div class="row">

            <div class="col-lg-6 form-group">
                <div class="form-check form-switch">
                    {!! Form::hidden('email', 0) !!}
                    {!! Form::checkbox('email', 1, $field->email, ['class' => 'form-check-input', 'title' => 'Email', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Email']) !!}
<label class="form-check-label ms-2">Email</label>
                </div>
            </div>

            <div class="col-lg-6 form-group right">
                <div class="form-check form-switch">
                    {!! Form::hidden('required', 0) !!}
                    {!! Form::checkbox('required', 1, $field->required, ['class' => 'form-check-input', 'title' => 'Required', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Required']) !!}
<label class="form-check-label ms-2">Required</label>
                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-6 form-group">
                <div class="form-check form-switch">
                    {!! Form::hidden('numeric', 0) !!}
                    {!! Form::checkbox('numeric', 1, $field->numeric, ['class' => 'form-check-input', 'title' => 'Numeric', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Numeric']) !!}
<label class="form-check-label ms-2">Numeric</label>
                </div>

            </div>

            <div class="col-lg-6 form-group right">
                <div class="form-check form-switch">
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $field->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($field->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}