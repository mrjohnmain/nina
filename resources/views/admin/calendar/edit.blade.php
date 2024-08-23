{!! Form::open(['route' => $calendar->exists ? ['admin.calendar.update', $calendar->id] : ['admin.calendar.store'], 'method' => ($calendar->exists ? 'put' : 'post'), 'class' => 'calendar-update ajax-form', 'data-load' => '.calendar-list']) !!}

    {!! Form::hidden('id', $calendar->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        @if($calendar->exists)

            <div class="tab-classic" role="tabpanel">

                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-target="#calendar-edit" id="calendar-edit-tab" data-bs-toggle="tab" aria-controls="calendar-edit" aria-selected="true">Edit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-target="#calendar-appointments" id="calendar-appointment-tab" data-bs-toggle="tab" aria-controls="calendar-appointments" aria-selected="true">Appointments</a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane fade show active" id="calendar-edit" role="tabpanel" aria-labelledby="calendar-edit-tab">

            @endif

                        <div class="form-group">

                            <label>Name</label>

                            {!! Form::text('name', $calendar->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($calendar->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            <label>Reference</label>

                            {!! Form::text('reference', $calendar->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($calendar->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            <label>Content</label>

                            {!! Form::textarea('content', $calendar->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

                        </div>

                        <div class="google-container {{ $calendar->google ? '' : 'hidden' }}">

                            <h5>Google</h5>

                            <div class="form-group">

                                {!! Form::text('google_api_key', $calendar->google_api_key, ['placeholder' => 'Google API Key', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group">

                                {!! Form::text('google_calendar_id', $calendar->google_calendar_id, ['placeholder' => 'Google Calendar ID', 'class' => 'form-control']) !!}

                            </div>

                            <div class="form-group text-end mt-2">
                                <label>
                                    {!! Form::hidden('google_show_title', 0) !!}
                                    {!! Form::checkbox('google_show_title', 1, $calendar->google_show_title, ['title' => 'Use Event Titles', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'Use Event Titles', 'data-off' => 'Use Event Titles', 'autocomplete' => 'off']) !!}
                                </label>
                            </div>

                        </div>

                        <div class="clear-container mt-2">

                            <div class="form-group float-end">
                                <label>
                                    {!! Form::hidden('active', 0) !!}
                                    {!! Form::checkbox('active', 1, $calendar->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                                </label>
                            </div>

                            <div class="form-group">
                                <label>
                                    {!! Form::hidden('google', 0) !!}
                                    {!! Form::checkbox('google', 1, $calendar->google, ['title' => 'Google', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Google', 'data-off' => 'Google', 'autocomplete' => 'off', 'class' => 'google-toggle']) !!}
                                </label>
                            </div>

                        </div>

                        @if($calendar->exists)

                            <div class="form-text text-muted text-end">
                                Last updated on {{ $calendar->updated_at_date_formatted }}
                            </div>

                        @endif

            @if($calendar->exists)

                    </div>

                    <div class="tab-pane fade" id="calendar-appointments" role="tabpanel" aria-labelledby="calendar-appointment-tab">

                        <div class="appointment-list" data-url="{{ route('admin.calendar.appointment.list', $calendar->id) }}">

                            @include('nina::admin.calendar.appointment.list')

                        </div>

                        <ul class="text-end">
                            
                            {!! link_to_route('admin.calendar.appointment.create', 'Add New', [$calendar->id], ['title' => 'Click to create new Appointment', 'class' => 'modal-toggle', 'data-bs-toggle' => 'modal']) !!}

                        </ul>

                    </div>

                </div>

            @endif

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($calendar->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}