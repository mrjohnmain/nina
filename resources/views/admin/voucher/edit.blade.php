{!! Form::open(['route' => $voucher->exists ? ['admin.voucher.update', $voucher->id] : ['admin.voucher.store'], 'method' => ($voucher->exists ? 'put' : 'post'), 'class' => 'voucher-update ajax-form', 'data-load' => '.voucher-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">
            <label for="voucher-name">Name</label>
            {!! Form::text('name', $voucher->name, ['id' => 'voucher-name', 'class' => 'form-control', 'required' => 'required']) !!}
        </div>

        <div class="form-group">
            <label for="voucher-reference">Code <small class="text-muted">(what customers type)</small></label>
            {!! Form::text('reference', $voucher->reference, ['id' => 'voucher-reference', 'class' => 'form-control', 'required' => 'required', 'autocomplete' => 'off']) !!}
        </div>

        <div class="row">

            <div class="col-sm-6 form-group">
                <label for="voucher-value">Discount</label>
                {!! Form::number('value', $voucher->value, ['id' => 'voucher-value', 'class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'min' => '0.01']) !!}
            </div>

            <div class="col-sm-6 form-group">
                <label for="voucher-percentage">Taken as</label>
                {!! Form::select('percentage', [0 => \MrJohnMain\Nina\Localisation\Currency::symbol(), 1 => '%'], (int) $voucher->percentage, ['id' => 'voucher-percentage', 'class' => 'form-control form-select']) !!}
            </div>

        </div>

        <div class="row">

            <div class="col-sm-6 form-group">
                <label for="voucher-start">From <small class="text-muted">(optional)</small></label>
                <input type="datetime-local" id="voucher-start" name="start_at" value="{{ $voucher->start_at?->format('Y-m-d\TH:i') }}" class="form-control">
            </div>

            <div class="col-sm-6 form-group">
                <label for="voucher-end">Until <small class="text-muted">(optional)</small></label>
                <input type="datetime-local" id="voucher-end" name="end_at" value="{{ $voucher->end_at?->format('Y-m-d\TH:i') }}" class="form-control">
            </div>

        </div>

        <div class="form-group">
            <label for="voucher-max-uses">Most orders that can use it <small class="text-muted">(0 for no limit)</small></label>
            {!! Form::number('max_uses', $voucher->max_uses ?? 0, ['id' => 'voucher-max-uses', 'class' => 'form-control', 'required' => 'required', 'min' => 0]) !!}
        </div>

        <div class="form-group mt-2 text-end">
            <div class="form-check form-switch">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $voucher->active ?? true, ['id' => 'voucher-active', 'class' => 'form-check-input', 'role' => 'switch']) !!}
                <label for="voucher-active" class="form-check-label ms-2">Active</label>
            </div>
        </div>


        @include('nina::common.parameter', ['record' => $voucher])

    </div>
    <div class="modal-footer">

        <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal">Close</button>

        {!! Form::submit($voucher->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

    </div>

{!! Form::close() !!}
