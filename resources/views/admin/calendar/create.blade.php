{!! Form::open(['route' => ['admin.calendar.store'], 'method' => 'post', 'class' => 'calendar-update reference-source-container ajax-form', 'data-load' => '.calendar-list']) !!}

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

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="google-container hidden">

            <h4>Google</h4>

            <div class="form-group">

                {!! Form::text('google_api_key', '', ['placeholder' => 'Google API Key', 'class' => 'form-control']) !!}

            </div>

            <div class="form-group">

                {!! Form::text('google_calendar_id', '', ['placeholder' => 'Google Calendar ID', 'class' => 'form-control']) !!}

            </div>

            <div class="form-group text-right">
                <label>
                    {!! Form::hidden('google_show_title', 0) !!}
                    {!! Form::checkbox('google_show_title', 1, false, ['title' => 'Use Event Titles', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'Use Event Titles', 'data-off' => 'Use Event Titles', 'autocomplete' => 'off']) !!}
                </label>
            </div>

        </div>

        <div class="clear-container">

            <div class="form-group float-right">
                <label>
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                </label>
            </div>

            <div class="form-group">
                <label>
                    {!! Form::hidden('google', 0) !!}
                    {!! Form::checkbox('google', 1, false, ['title' => 'Google', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Google', 'data-off' => 'Google', 'autocomplete' => 'off', 'class' => 'google-toggle']) !!}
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