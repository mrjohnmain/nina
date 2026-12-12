{!! Form::open(['route' => $vat_rate->exists ? ['admin.vat-rate.update', $vat_rate->id] : ['admin.vat-rate.store'], 'method' => ($vat_rate->exists ? 'put' : 'post'), 'class' => 'vat-rate-update ajax-form', 'data-load' => '.vat-rate-list']) !!}

    {!! Form::hidden('id', $vat_rate->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $vat_rate->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Rate</label>

            {!! Form::number('value', $vat_rate->value, ['placeholder' => 'Rate', 'class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'min' => 0, 'max' => 100]) !!}

        </div>

        <div class="form-group text-end">
            <div class="form-check form-switch">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $vat_rate->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
            </div>
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($vat_rate->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}