<div class="product-option">

    {!! Form::hidden('product_option_id[]', $product_option->id) !!}

    <div class="row">

        <div class="col-sm-12 form-group">

            <div class="float-right">

                <button class="btn btn-secondary btn-xs product-option-remove" data-id="{{ $product_option->id }}">x</button>

            </div>

            <label>Type</label>
            {!! Form::select('product_option_type_value_id[' . $product_option->id . ']', \App\Helper\Product::optionTypeValues(), $product_option->product_option_type_value_id, ['placeholder' => 'Select...', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-4 form-group">
            <label>Quantity</label>
            {!! Form::selectRange('product_option_quantity[' . $product_option->id . ']', 0, 100, $product_option->quantity, ['placeholder' => 'Select...', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="col-sm-4 form-group currency">
            <label>Cost</label>
            <div>
                {!! Form::number('product_option_cost[' . $product_option->id . ']', $product_option->cost, ['class' => 'form-control', 'required' => 'required', 'step' => 'any']) !!}
                <div class="symbol">£</div>
            </div>

        </div>

        <div class="col-sm-4 form-group right bottom-align-container">
            {!! Form::hidden('product_option_active[' . $product_option->id . ']', 0) !!}

            {!! Form::checkbox('product_option_active[' . $product_option->id . ']', 1, $product_option->active, ['class' => 'active toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_content[' . $product_option->id . ']', $product_option->content, ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            <div class="image-list">

                @foreach($product_option->images->chunk(4) as $chunk)

                    <div class="row">

                        @foreach($chunk as $image)

                            <div class="col-sm-3">

                                {!! Html::image(route('product.option.image.thumbnail', [$product->id, $product_option->id, $image->id]), 'Thumbnail', ['class' => 'product-thumbnail']) !!}

                            </div>

                        @endforeach

                    </div>

                @endforeach

            </div>

            <div class="dropzone">
                <div class="file-input" data-url="{{ route('admin.product.option.image.store', [$product->id, $product_option->id]) }}" data-type="product-option" data-id="{{ $product_option->id }}" data-existing="{{ route('admin.product.option.image.index', [$product->id, $product_option->id]) }}"></div>
            </div>

        </div>

    </div>

</div>
