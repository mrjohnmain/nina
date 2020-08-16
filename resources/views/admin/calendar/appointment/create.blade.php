{!! Form::open(['route' => ['admin.calendar.appointment.store', $calendar->id], 'method' => 'post', 'class' => 'calendar-appointment-update reference-source-container ajax-form', 'data-load' => '.calendar-list']) !!}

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

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            <div class="input-group date datetimepicker" id="datetimepicker-start-new" data-target-input="nearest">
                <div class="input-group-prepend" data-target="#datetimepicker-start-new" data-toggle="datetimepicker">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('start_at', '', ['placeholder' => 'Start At', 'class' => 'form-control  datetimepicker-input', 'required' => 'required', 'data-target' => '#datetimepicker-start-new', 'data-toggle' => 'datetimepicker']) !!}
            </div>

        </div>

        <div class="form-group">

            <div class="input-group date datetimepicker" id="datetimepicker-end-new" data-target-input="nearest">
                <div class="input-group-prepend" data-target="#datetimepicker-end-new" data-toggle="datetimepicker">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('end_at', '', ['placeholder' => 'End At', 'class' => 'form-control  datetimepicker-input', 'required' => 'required', 'data-target' => '#datetimepicker-end-new', 'data-toggle' => 'datetimepicker']) !!}
            </div>

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('recur_weekly', 0) !!}
                {!! Form::checkbox('recur_weekly', 1, false, ['title' => 'Weekly', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Weekly', 'data-off' => 'Weekly', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('recur_monthly', 0) !!}
                {!! Form::checkbox('recur_monthly', 1, false, ['title' => 'Monthly', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Monthly', 'data-off' => 'Monthly', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}