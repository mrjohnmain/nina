<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Name</th>
                <th class="narrow">Active</th>
                <th class="narrow"></th>
            </tr>
        </thead>

        @foreach($forms as $form)

            <tr class="record-container" href="{{ route('admin.form.edit', [$form->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Edit Calendar" data-type="form" data-load=".form-list">
                <td>{{ $form->name }}</td>
                <td class="center"><i class="far fa-{{ $form->active ? 'check-' : '' }}square" title="{{ $form->active ? 'Active' : 'Inactive' }}"></i></td>

                <td>
                    <a href="{{ route('admin.form.destroy', [$form->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Form" data-type="form" data-load=".form-list">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>