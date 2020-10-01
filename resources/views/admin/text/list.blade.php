@if($texts->isNotEmpty())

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

                @foreach($texts as $text_item)

                    <tr href="{!! route('admin.text.edit', $text_item->id) !!}" class="modal-toggle" data-toggle="modal" data-target="#remote-modal-wide" title="Click to edit Text">
                        <td>{{ $text_item->name }}</td>
                        <td>{{ $text_item->reference }}</td>
                        <td class="center" data-order="{{ $text_item->active ? 1 : '' }}"><i class="far fa-{{ $text_item->active ? 'check-' : '' }}square" title="{{ $text_item->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                        <td>
                            <a href="{{ route('admin.text.destroy', [$text_item->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Text" data-type="text" data-load=".text-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There is no site text in the system</div>

@endif