{!! Form::open(['route' => ['admin.setting.store'], 'method' => 'post', 'class' => 'setting-update ajax-form', 'data-load' => '.setting-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('key', '', ['placeholder' => 'Key', 'class' => 'form-control key', 'required' => 'required']) !!}

        </div>

        <div class="form-group">
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                <label class="btn btn-secondary">
                    {!! Form::radio('type', 'text', true, ['autocomplete' => 'off']) !!} Text
                </label>
                <label class="btn btn-secondary">
                    {!! Form::radio('type', 'textarea', false, ['autocomplete' => 'off']) !!} Rich Text
                </label>
                <label class="btn btn-secondary">
                    {!! Form::radio('type', 'checkbox', false, ['autocomplete' => 'off']) !!} Checkbox
                </label>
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