<div class="table-responsive">
    <table class="table table-bordered">

        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Type</th>
                <th scope="col" class="narrow">Required</th>
                <th scope="col" class="narrow">Email</th>
                <th scope="col" class="narrow">Numeric</th>
                <th scope="col" class="narrow">Active</th>
                <th scope="col" class="narrow"></th>
            </tr>
        </thead>

        <tbody class="sortable" data-url="{{ route('admin.form.field.sort', $form->id) }}">

            @if($form->fields()->count())

                @foreach($form->fields as $field)

                    <tr class="record-container sortable-element" id="field_{{ $field->id }}">
                        <td>{{ $field->name }}</td>
                        <td>{{ $field->type }}</td>
                        <td><i class="far fa-{{ $field->required ? 'check-' : '' }}square" title="{{ $field->required ? 'Active' : 'Inactive' }}"></i></td>
                        <td><i class="far fa-{{ $field->email ? 'check-' : '' }}square" title="{{ $field->email ? 'Email' : 'Not Email' }}"></i></td>
                        <td><i class="far fa-{{ $field->numeric ? 'check-' : '' }}square" title="{{ $field->numeric ? 'Numeric' : 'Not Numeric' }}"></i></td>
                        <td><i class="far fa-{{ $field->active ? 'check-' : '' }}square" title="{{ $field->active ? 'Active' : 'Inactive' }}"></i></td>

                        <td class="narrow">
                            <a href="{{ route('admin.form.field.edit', [$form->id, $field->id]) }}" class="btn btn-xs btn-primary modal-toggle" title="Edit Field" data-type="field" data-load=".field-list">
                                <i class="far fa-edit"></i>
                            </a>
                            <a href="{{ route('admin.form.field.destroy', [$form->id, $field->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Field" data-type="field" data-load=".field-list">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>

                @endforeach

            @else

                <tr><td colspan="7"><div class="center form-text text-muted">No fields have been created</div></td></tr>

            @endif

        </tbody>

        <tfoot>
            <tr>
                <th>Name</th>
                <th>Start</th>
                <th class="narrow">Required</th>
                <th class="narrow">Email</th>
                <th class="narrow">Numeric</th>
                <th class="narrow">Active</th>
                <th class="narrow"></th>
            </tr>
        </tfoot>
    </table>

</div>