<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Start</th>
                <th>End</th>
                <th class="narrow">Active</th>
                <th class="narrow" data-orderable="false"></th>
            </tr>
        </thead>

        @foreach($calendar->appointments as $appointment)

            <tr class="record-container" href="{{ route('admin.calendar.appointment.edit', [$calendar->id, $appointment->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal-2" title="Edit Appointment" data-type="appointment" data-load=".appointment-list">
                <td>{{ $appointment->name }}</td>
                <td>{{ $appointment->start_at ? $appointment->start_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td>{{ $appointment->end_at ? $appointment->end_at->format('d/m/Y H:i') : 'N/A' }}</td>
                <td data-order="{{ $appointment->active ? 1 : '' }}"><i class="far fa-{{ $appointment->active ? 'check-' : '' }}square" title="{{ $appointment->active ? 'Active' : 'Inactive' }}"></i></td>

                <td class="narrow">
                    <a href="{{ route('admin.calendar.appointment.destroy', [$calendar->id, $appointment->id]) }}" class="delete btn btn-xs btn-danger" title="Delete User" data-type="appointment" data-load=".appointment-list">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Start</th>
                <th>End</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>