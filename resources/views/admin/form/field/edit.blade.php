{!! Form::open(['route' => ['admin.form.field.update', $form->id, $field->id], 'method' => 'put', 'class' => 'form-field-update ajax-form', 'data-load' => '.form-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $field->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', $field->reference, ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::select('type', ['text' => 'Text', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'], $field->type, ['placeholder' => 'Input Type', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('placeholder', $field->placeholder, ['placeholder' => 'Placeholder', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('required', 0) !!}
                {!! Form::checkbox('required', 1, $field->required, ['title' => 'Required', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Required', 'data-off' => 'Required', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $field->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}