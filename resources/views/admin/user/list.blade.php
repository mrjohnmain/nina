{? $users = \MrJohnMain\Nina\Models\User::orderBy($default_sort_column, $default_sort_direction)->get() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th class="narrow">Level</th>
                <th class="narrow">Active</th>
                <th class="narrow" data-orderable="false"></th>
            </tr>
        </thead>

        @foreach($users as $user_record)

            @if($user_record->level <= $user->level)

                <tr class="record-container" href="{{ route('admin.user.edit', [$user_record->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Edit User" data-type="user" data-load=".user-list">

            @else

                <tr>

            @endif

                <td>{{ $user_record->name }}</td>
                <td>{{ $user_record->email }}</td>
                <td>{{ $user_record->text_level }}</td>

                <td class="center" data-order="{{ $user_record->active ? 1 : '' }}"><i class="far fa-{{ $user_record->active ? 'check-' : '' }}square" title="{{ $user_record->active ? 'Active' : 'Inactive' }}"></i></td>

                <td class="narrow">

                    @if($user_record->level <= $user->level)

                        <a href="{{ route('admin.user.destroy', [$user_record->id]) }}" class="delete btn btn-xs btn-danger" title="Delete User" data-type="user" data-load=".user-list">
                            <i class="fa fa-trash"></i>
                        </a>

                    @endif

                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Level</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>