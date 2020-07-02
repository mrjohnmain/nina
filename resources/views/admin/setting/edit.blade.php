{!! Form::open(['route' => ['admin.setting.update', $setting->id], 'method' => 'put', 'class' => 'setting-update ajax-form', 'data-load' => '.setting-list']) !!}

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

        <h3>{{ $setting->key }} </h3>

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
    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}