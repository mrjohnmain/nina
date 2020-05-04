<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th class="narrow">Author</th>
                <th class="narrow">Admin</th>
                <th class="narrow">Active</th>
                <th class="narrow"></th>
            </tr>
        </thead>

        @foreach($users as $user)

            <tr class="record-container" href="{{ route('admin.user.edit', [$user->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Edit User" data-type="user" data-load=".user-list">
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="center"><i class="far fa-{{ $user->author ? 'check-' : '' }}square" title="{{ $user->author ? 'Author' : 'Not Author' }}"></i></td>
                <td class="center"><i class="far fa-{{ $user->admin ? 'check-' : '' }}square" title="{{ $user->admin ? 'Active' : 'Inactive' }}"></i></td>
                <td class="center"><i class="far fa-{{ $user->active ? 'check-' : '' }}square" title="{{ $user->active ? 'Active' : 'Inactive' }}"></i></td>

                <td class="narrow">
                    <a href="{{ route('admin.user.destroy', [$user->id]) }}" class="delete btn btn-xs btn-danger" title="Delete User" data-type="user" data-load=".user-list">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Author</th>
                <th>Admin</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>