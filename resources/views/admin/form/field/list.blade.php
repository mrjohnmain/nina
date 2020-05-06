<div class="table-responsive">
    <table class="table table-bordered admin-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th class="narrow">Required</th>
                <th class="narrow">Active</th>
                <th class="narrow"></th>
            </tr>
        </thead>

        @foreach($form->fields as $field)

            <tr class="record-container" href="{{ route('admin.form.field.edit', [$form->id, $field->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal-2" title="Edit Field" data-type="field" data-load=".field-list">
                <td>{{ $field->name }}</td>
                <td>{{ $field->type }}</td>
                <td><i class="far fa-{{ $field->required ? 'check-' : '' }}square" title="{{ $field->required ? 'Active' : 'Inactive' }}"></i></td>
                <td><i class="far fa-{{ $field->active ? 'check-' : '' }}square" title="{{ $field->active ? 'Active' : 'Inactive' }}"></i></td>

                <td class="narrow">
                    <a href="{{ route('admin.form.field.destroy', [$form->id, $field->id]) }}" class="delete btn btn-xs btn-danger" title="Delete User" data-type="field" data-load=".field-list">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>

        @endforeach

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Start</th>
                <th>Required</th>
                <th>Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>