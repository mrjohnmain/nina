<div class="product-attribute">

    {!! Form::hidden('product_attribute_id[]', $product_attribute->id) !!}

    <div class="product-attribute-select-container input-group mb-3">

        {!! Form::select('product_attribute_type_id[' . $product_attribute->id . ']', \MrJohnMain\Nina\Models\ProductAttributeType::active()->ordered()->get()->pluck('name', 'id'), $product_attribute->product_attribute_type_id, ['placeholder' => 'Type', 'class' => 'form-control custom-select', 'required' => 'required']) !!}

        <div class="input-group-append">
            <button class="product-attribute-remove btn btn-outline-secondary bg-danger text-white" data-id="{{ $product_attribute->id }}"><i class="fa fa-trash"></i></button>
        </div>

    </div>

    <div class="row">

        <div class="col-sm-9 form-group">

            {!! Form::textarea('product_attribute_content[' . $product_attribute->id . ']', $product_attribute->content, ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-3 form-group right">

            {!! Form::hidden('product_attribute_active[' . $product_attribute->id . ']', 0) !!}

            <div class="form-check form-switch">
{!! Form::checkbox('product_attribute_active[' . $product_attribute->id . ']', 1, $product_attribute->active, ['class' => 'form-check-input active toggle-switch', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>
        </div>

    </div>

</div>
