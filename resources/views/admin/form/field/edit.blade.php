@if($field->exists)

    {!! Form::open(['route' => ['admin.form.field.update', $form->id, $field->id], 'method' => 'put', 'class' => 'form-field-update ajax-form', 'data-load' => '.field-list']) !!}

@else

    {!! Form::open(['route' => ['admin.form.field.store', $form->id], 'method' => 'post', 'class' => 'form-field-update ajax-form', 'data-load' => '.field-list']) !!}

@endif

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $field->name, ['placeholder' => 'Name', 'class' => 'form-control' . ($field->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $field->reference, ['placeholder' => 'Reference', 'class' => 'form-control' . ($field->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Input Type</label>

            {!! Form::select('type', ['text' => 'Text', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'], $field->type, ['placeholder' => 'Select...', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Placeholder</label>

            {!! Form::text('placeholder', $field->placeholder, ['placeholder' => 'Placeholder', 'class' => 'form-control']) !!}

        </div>

        <div class="row">

            <div class="col-lg-6 form-group">
                <label>
                    {!! Form::hidden('email', 0) !!}
                    {!! Form::checkbox('email', 1, $field->email, ['title' => 'Email', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Email', 'data-off' => 'Email', 'autocomplete' => 'off']) !!}
                </label>
            </div>

            <div class="col-lg-6 form-group right">
                <label>
                    {!! Form::hidden('required', 0) !!}
                    {!! Form::checkbox('required', 1, $field->required, ['title' => 'Required', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Required', 'data-off' => 'Required', 'autocomplete' => 'off']) !!}
                </label>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-6">

                <div class="form-group">
                    <label>
                        {!! Form::hidden('numeric', 0) !!}
                        {!! Form::checkbox('numeric', 1, $field->numeric, ['title' => 'Numeric', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Numeric', 'data-off' => 'Numeric', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="form-group text-right">
                    <label>
                        {!! Form::hidden('active', 0) !!}
                        {!! Form::checkbox('active', 1, $field->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($field->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}