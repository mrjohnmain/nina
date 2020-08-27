<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th class="narrow">Active</th>
                <th class="narrow" data-orderable="false"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th>Active</th>
                <th></th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($information as $information_item)

                <tr href="{!! route('admin.information.edit', $information_item->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide" title="Click to edit Information">
                    <td>{{ $information_item->name }}</td>
                    <td>{{ $information_item->reference }}</td>
                    <td class="center" data-order="{{ $information_item->active ? 1 : '' }}"><i class="far fa-{{ $information_item->active ? 'check-' : '' }}square" title="{{ $information_item->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                    <td>
                        <a href="{{ route('admin.information.destroy', [$information_item->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Information" data-type="information" data-load=".information-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>