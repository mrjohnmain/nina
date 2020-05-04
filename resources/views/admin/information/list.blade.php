<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th class="narrow">Active</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Reference</th>
                <th>Active</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($information as $information_item)

                <tr href="{!! route('admin.information.edit', $information_item->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide" title="Click to edit Text">
                    <td>{{ $information_item->name }}</td>
                    <td>{{ $information_item->reference }}</td>
                    <td class="center"><i class="far fa-{{ $information_item->active ? 'check-' : '' }}square" title="{{ $information_item->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>