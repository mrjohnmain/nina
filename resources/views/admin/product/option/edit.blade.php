<div class="product-option">

    {!! Form::hidden('product_option_id[]', $product_option->id) !!}

    <div class="product-option-select-container input-group mb-3">

        {!! Form::select('product_option_type_value_id[' . $product_option->id . ']', \MrJohnMain\Nina\Helpers\Product::optionTypeValues(), $product_option->product_option_type_value_id, ['placeholder' => 'Select...', 'class' => 'form-control form-select', 'required' => 'required']) !!}

        <div class="input-group-append">
            <button class="product-option-remove btn btn-outline-secondary bg-danger text-white" data-id="{{ $product_option->id }}"><i class="fa fa-trash"></i></button>
        </div>

    </div>

    <div class="row">

        @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

            <div class="col-sm-6 form-group">
                <label>Quantity</label>
                {!! $product_option->exists ? Form::hidden('product_option_quantity_was[' . $product_option->id . ']', $product_option->quantity) : '' !!}
                {!! Form::number('product_option_quantity[' . $product_option->id . ']', $product_option->quantity ?? 0, ['min' => 0, 'class' => 'form-control', 'required' => 'required']) !!}

            </div>

            <div class="col-sm-6 form-group currency">
                <label>Cost <small class="text-muted">(in place of the product's, or 0 for the same)</small></label>
                <div>
                    {!! Form::number('product_option_cost[' . $product_option->id . ']', $product_option->cost ?? 0, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'min' => 0]) !!}
                    <div class="symbol">{{ \MrJohnMain\Nina\Localisation\Currency::symbol() }}</div>
                </div>

            </div>

        @endif

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_content[' . $product_option->id . ']', $product_option->content, ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            <div class="dropzone">
                <div class="file-input file-input-image" data-url="{{ route('admin.product.option.image.store', [$product->id, $product_option->id]) }}" data-type="product-option" data-id="{{ $product_option->id }}" data-existing="{{ ($product->exists && $product_option->exists) ? route('admin.product.option.image.index', [$product->id, $product_option->id]) : '' }}"></div>
            </div>

        </div>

    </div>

    <div class="form-group text-end">

        {!! Form::hidden('product_option_active[' . $product_option->id . ']', 0) !!}

        <div class="form-check form-switch">
{!! Form::checkbox('product_option_active[' . $product_option->id . ']', 1, $product_option->active, ['class' => 'form-check-input active toggle-switch', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>

    </div>

</div>
