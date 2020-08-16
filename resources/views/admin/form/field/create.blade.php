{!! Form::open(['route' => ['admin.form.field.store', $form->id], 'method' => 'post', 'class' => 'form-field-update reference-source-container ajax-form', 'data-load' => '.field-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::select('type', ['text' => 'Text', 'textarea' => 'Textarea', 'checkbox' => 'Checkbox'], '', ['placeholder' => 'Input Type', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('placeholder', '', ['placeholder' => 'Placeholder', 'class' => 'form-control']) !!}

        </div>

        <div class="row">

            <div class="col-lg-6">

                <div class="form-group">
                    <label>
                        {!! Form::hidden('email', 0) !!}
                        {!! Form::checkbox('email', 1, false, ['title' => 'Email', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Email', 'data-off' => 'Email', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="form-group text-right">
                    <label>
                        {!! Form::hidden('required', 0) !!}
                        {!! Form::checkbox('required', 1, false, ['title' => 'Required', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Required', 'data-off' => 'Required', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-lg-6">

                <div class="form-group">
                    <label>
                        {!! Form::hidden('numeric', 0) !!}
                        {!! Form::checkbox('numeric', 1, false, ['title' => 'Numeric', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Numeric', 'data-off' => 'Numeric', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="form-group text-right">
                    <label>
                        {!! Form::hidden('active', 0) !!}
                        {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}