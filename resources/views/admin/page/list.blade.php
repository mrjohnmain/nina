@if($pages->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Edited</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Title</th>
                    <th>Reference</th>
                    <th>Edited</th>
                    <th>Active</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($pages as $page)

                    <tr href="{{ route('admin.page.edit', [$page->id]) }}" title="Click to view page" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                        <td>{{ $page->name }}</td>
                        <td>{{ $page->reference }}</td>
                        <td>{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                        <td class="center" data-order="{{ $page->active ? 1 : '' }}"><i class="far fa-{{ $page->active ? 'check-' : '' }}square" title="{{ $page->active ? 'Active' : 'Inactive' }}"></i>
                        </td>
                        <td>
                            <a href="{{ route('admin.page.destroy', [$page->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Page" data-type="page" data-load=".page-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no pages in the system</div>

@endif