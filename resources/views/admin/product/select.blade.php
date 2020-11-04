<div class="margin-bottom related-product-select-container input-group mb-3">

    {!! Form::select('related_product_id[]', \MrJohnMain\Nina\Models\Product::orderBy('name', 'asc')->pluck('name', 'id'), ($related_product ? $related_product->id : null), ['placeholder' => 'Select...', 'class' => 'form-control custom-select']) !!}

    <div class="input-group-append">
        <button class="input-group-text related-product-delete btn btn-outline-secondary bg-danger text-white" type="button" title="Remove this related product"><i class="fa fa-trash"></i></button>
    </div>

</div>