@if($appointment->exists)

    {!! Form::open(['route' => ['admin.calendar.appointment.update', $calendar->id, $appointment->id], 'method' => 'put', 'class' => 'calendar-appointment-update ajax-form', 'data-load' => '.calendar-list']) !!}

@else

    {!! Form::open(['route' => ['admin.calendar.appointment.store', $calendar->id], 'method' => 'post', 'class' => 'calendar-appointment-update ajax-form', 'data-load' => '.calendar-list']) !!}


@endif

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $appointment->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', $appointment->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            <div class="input-group date datetimepicker" id="datetimepicker-start-{{ $appointment->id }}">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                {!! Form::text('start_at', ($appointment->start_at ? $appointment->start_at->format('d/m/Y H:i') : ''), ['placeholder' => 'Start At', 'class' => 'form-control datetimepicker-input', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="form-group">

            <div class="input-group date datetimepicker" id="datetimepicker-end-{{ $appointment->id }}">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                {!! Form::text('end_at',  ($appointment->end_at ? $appointment->end_at->format('d/m/Y H:i') : ''), ['placeholder' => 'End At', 'class' => 'form-control datetimepicker-input', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="row">

            <div class="col-sm-4 form-group">
                <div class="form-check form-switch">
                    {!! Form::hidden('recur_weekly', 0) !!}
                    {!! Form::checkbox('recur_weekly', 1, $appointment->recur_weekly, ['class' => 'form-check-input', 'title' => 'Weekly', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Weekly']) !!}
<label class="form-check-label ms-2">Weekly</label>
                </div>
            </div>

            <div class="col-sm-4 form-group center">
                <div class="form-check form-switch">
                    {!! Form::hidden('recur_monthly', 0) !!}
                    {!! Form::checkbox('recur_monthly', 1, $appointment->recur_monthly, ['class' => 'form-check-input', 'title' => 'Monthly', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Monthly']) !!}
<label class="form-check-label ms-2">Monthly</label>
                </div>
            </div>

            <div class="col-sm-4 form-group right">
                <div class="form-check form-switch">
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, $appointment->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                </div>
            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($appointment->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}