<div class="product-option">

    {!! Form::hidden('product_option_id[]', $product_option->id) !!}

    <div class="margin-bottom product-option-select-container input-group mb-3">

        {!! Form::select('product_option_type_value_id[' . $product_option->id . ']', \MrJohnMain\Nina\Helpers\Product::optionTypeValues(), $product_option->product_option_type_value_id, ['placeholder' => 'Select...', 'class' => 'form-control custom-select', 'required' => 'required']) !!}

        <div class="input-group-append">
            <button class="product-option-remove btn btn-outline-secondary bg-danger text-white" data-id="{{ $product_option->id }}"><i class="fa fa-trash"></i></button>
        </div>

    </div>

    <div class="row">

        @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

            <div class="col-sm-6 form-group">
                <label>Quantity</label>
                {!! Form::selectRange('product_option_quantity[' . $product_option->id . ']', 0, 100, $product_option->quantity, ['placeholder' => 'Select...', 'class' => 'form-control', 'required' => 'required']) !!}

            </div>

            <div class="col-sm-6 form-group currency">
                <label>Cost</label>
                <div>
                    {!! Form::number('product_option_cost[' . $product_option->id . ']', $product_option->cost, ['class' => 'form-control', 'required' => 'required', 'step' => 'any']) !!}
                    <div class="symbol">£</div>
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

    <div class="form-group text-right">

        {!! Form::hidden('product_option_active[' . $product_option->id . ']', 0) !!}

        {!! Form::checkbox('product_option_active[' . $product_option->id . ']', 1, $product_option->active, ['class' => 'active toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

    </div>

</div>
