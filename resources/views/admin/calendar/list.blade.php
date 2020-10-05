{? $calendars = \MrJohnMain\Nina\Models\Calendar::all() ?}

@if($calendars->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">

            <thead>
                <tr>
                    <th>Name</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>

            @foreach($calendars as $calendar)

                <tr class="record-container" href="{{ route('admin.calendar.edit', [$calendar->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Edit Calendar" data-type="calendar" data-load=".calendar-list">
                    <td>{{ $calendar->name }}</td>
                    <td class="center" data-order="{{ $calendar->active ? 1 : '' }}"><i class="far fa-{{ $calendar->active ? 'check-' : '' }}square" title="{{ $calendar->active ? 'Active' : 'Inactive' }}"></i></td>

                    <td>
                        <a href="{{ route('admin.calendar.destroy', [$calendar->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Calendar" data-type="calendar" data-load=".calendar-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Active</th>
                    <th class="narrow"></th>
                </tr>
            </tfoot>
        </table>

    </div>

@else

    <div class="form-text text-muted">There are no calendars in the system</div>

@endif