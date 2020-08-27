@if($forms->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-bordered admin-table">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Responses</th>
                    <th class="narrow">Captcha</th>
                    <th class="narrow">Active</th>
                    <th class="narrow" data-orderable="false"></th>
                </tr>
            </thead>

            @foreach($forms as $form)

                <tr class="record-container">
                    <td>{{ $form->name }}</td>
                    <td>{{ $form->responses()->count() }}</td>
                    <td class="center" data-order="{{ $form->captcha ? 1 : '' }}"><i class="far fa-{{ $form->captcha ? 'check-' : '' }}square" title="{{ $form->captcha ? 'Use Captcha' : 'No Captcha' }}"></i></td>
                    <td class="center" data-order="{{ $form->active ? 1 : '' }}"><i class="far fa-{{ $form->active ? 'check-' : '' }}square" title="{{ $form->active ? 'Active' : 'Inactive' }}"></i></td>
                    <td class="narrow">
                        <a href="{{ route('admin.form.response.index', [$form->id]) }}" class="btn btn-xs btn-secondary modal-toggle" data-toggle="modal" data-target="#remote-modal" title="Show Responses">
                            <i class="fa fa-reply-all"></i>
                        </a>
                        <a href="{{ route('admin.form.edit', [$form->id]) }}" class="btn btn-xs btn-primary modal-toggle" data-toggle="modal" data-target="#remote-modal-wide" title="Edit Form" data-type="form" data-load=".form-list">
                            <i class="far fa-edit"></i>
                        </a>
                        <a href="{{ route('admin.form.destroy', [$form->id]) }}" class="delete btn btn-xs btn-danger" title="Delete Form" data-type="form" data-load=".form-list">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            @endforeach

            <tfoot>
                <tr>
                    <th>Name</th>
                    <th>Responses</th>
                    <th>Captcha</th>
                    <th>Active</th>
                    <th class="narrow"></th>
                </tr>
            </tfoot>
        </table>

    </div>

@else

    <div class="form-text text-muted">There are no forms in the system</div>

@endif