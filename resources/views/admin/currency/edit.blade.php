{!! Form::open(['route' => $currency->exists ? ['admin.currency.update', $currency->id] : ['admin.currency.store'], 'method' => ($currency->exists ? 'put' : 'post'), 'class' => 'currency-update ajax-form', 'data-load' => '.currency-list']) !!}

    {!! Form::hidden('id', $currency->id) !!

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

            {!! Form::text('name', $currency->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Symbol</label>

            {!! Form::text('symbol', $currency->symbol, ['placeholder' => 'Symbol', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Exchange Rate</label>

            {!! Form::number('exchange_rate', $currency->exchange_rate, ['placeholder' => 'Exchange Rate', 'class' => 'form-control', 'required' => 'required', 'step' => 'any']) !!}

        </div>

        <div class="form-group mt-2 text-end">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $currency->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($currency->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}