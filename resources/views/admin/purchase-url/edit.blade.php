<div class="purchase-url">

    {!! Form::hidden('purchase_url_id[]', $purchase_url->id) !!}

    <div class="purchase-url-select-container input-group mb-3">

        {!! Form::text('purchase_url_url[' . $purchase_url->id . ']', $purchase_url->url, ['placeholder' => 'URL', 'class' => 'form-control', 'required' => 'required']) !!}

        <div class="input-group-append">
            <button class="purchase-url-remove btn btn-outline-secondary bg-danger text-white" data-id="{{ $purchase_url->id }}"><i class="fa fa-trash"></i></button>
        </div>

    </div>

    <div class="form-group">
        {!! Form::text('purchase_url_label[' . $purchase_url->id . ']', $purchase_url->getRawOriginal('label'), ['placeholder' => 'Label', 'class' => 'form-control']) !!}
    </div>

    <div class="form-group text-end mb-3">

        {!! Form::hidden('purchase_url_active[' . $purchase_url->id . ']', 0) !!}

        {!! Form::checkbox('purchase_url_active[' . $purchase_url->id . ']', 1, $purchase_url->active, ['class' => 'active toggle-switch', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

    </div>

</div>
