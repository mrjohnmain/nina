{!! Form::open(['route' => $setting->exists ? ['admin.setting.update', $setting->id] : ['admin.setting.store'], 'method' => ($setting->exists ? 'put' : 'post'), 'class' => 'setting-update ajax-form', 'data-load' => '.setting-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        @if($setting->exists)

            <h5>{{ $setting->key }} </h5>

            <div class="form-group">

                @if($setting->textarea)

                    {!! Form::textarea('value', $setting->value, ['class' => 'editor-minimal']) !!}

                @elseif($setting->checkbox)

                    <div class="checkbox">
                        <label>
                            {!! Form::hidden('value', false) !!}
                            {!! Form::checkbox('value', 1, $setting->value) !!}
                        </label>
                    </div>

                @else

                    {!! Form::text('value', $setting->value, ['class' => 'form-control']) !!}

                @endif

            </div>

        @else

            <div class="form-group">

                <label>Key</label>

                {!! Form::text('key', '', ['placeholder' => 'Key', 'class' => 'form-control key', 'required' => 'required']) !!}

            </div>

            <div class="form-group center">
                <div class="btn-group btn-group-toggle" data-bs-toggle="buttons">
                    <label class="btn btn-secondary active">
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

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($setting->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}