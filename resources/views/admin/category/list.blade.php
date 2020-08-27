@if($categories->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Reference</th>
                    <th>Parents</th>
                    <th class="narrow">Registered</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Reference</th>
                    <th>Parents</th>
                    <th>Registered</th>
                    <th>Active</th>
                    <th></th>
                </tr>
            </tfoot>
            <tbody>

                @foreach($categories as $category)

                    <tr href="{{ route('admin.category.edit', [$category->id]) }}" title="Click to view category" class="modal-toggle record-container" data-toggle="modal" data-target="#remote-modal-wide">
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->reference }}</td>
                        <td>{{ $category->parents->pluck('name')->implode(' | ') }}</td>
                        <td class="center" data-order="{{ $category->registered ? 1 : '' }}"><i class="far fa-{{ $category->registered ? 'check-' : '' }}square" title="{{ $category->registered ? 'Registered Users' : 'All Users' }}"></i></td>
                        <td class="center" data-order="{{ $category->active ? 1 : '' }}"><i class="far fa-{{ $category->active ? 'check-' : '' }}square" title="{{ $category->active ? 'Active' : 'Inactive' }}"></i></td>
                        <td>
                            <a href="{{ route('admin.category.destroy', [$category->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Post" data-type="category" data-load=".category-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>

@else

    <div class="form-text text-muted">There are no categories in the system</div>

@endif