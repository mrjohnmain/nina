<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Date</th>

                @if($field = $form->activeFields()->first())

                    <th>{{ $field->name }}</th>

                @endif

                <th>IP</th>
                <th class="narrow"></th>
            </tr>
        </thead>

        @foreach($form->responses as $response)

            <tr class="record-container">
                <td>{{ $response->created_at->format('d/m/Y H:i') }}</td>

                @if($field = $form->activeFields()->first())

                    <td>{{ $response->valueFor($field) }}</td>

                @endif

                <td>{{ $response->ip }}</td>

                <td class="narrow">
                    <a href="{{ route('admin.form.response.show', [$form->id, $response->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal-2" title="View response">
                        <i class="fa fa-binoculars"></i>
                    </a>

                    <a href="{{ route('admin.form.response.destroy', [$form->id, $response->id]) }}" class="delete btn btn-xs btn-danger" title="Delete User" data-type="response" data-load=".response-list">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Date</th>
                <th>IP</th>

                @if($field = $form->activeFields()->first())

                    <th>{{ $field->name }}</th>

                @endif

                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>