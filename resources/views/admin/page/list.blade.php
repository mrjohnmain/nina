<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th class="narrow">Active</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Title</th>
                <th>Reference</th>
                <th>Edited</th>
                <th>Active</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($pages as $page)

                <tr href="{{ route('admin.page.edit', [$page->id]) }}" title="Click to view page" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                    <td>{{ $page->name }}</td>
                    <td>{{ $page->reference }}</td>
                    <td>{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                    <td class="center"><i class="far fa-{{ $page->active ? 'check-' : '' }}square" title="{{ $page->active ? 'Active' : 'Inactive' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>