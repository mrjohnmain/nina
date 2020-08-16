<div class="product-option-type-value">

    {!! Form::hidden('product_option_type_value_id[]', $product_option_type_value->id) !!}

    <div class="row">

        <div class="col-sm-12 form-group">

            <div class="float-right">

                <button class="btn btn-secondary btn-xs product-option-type-value-remove" data-id="{{ $product_option_type_value->id }}">x</button>

            </div>

            {!! Form::text('product_option_type_value_name[' . $product_option_type_value->id . ']', $product_option_type_value->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::text('product_option_type_value_reference[' . $product_option_type_value->id . ']', $product_option_type_value->reference, ['placeholder' => 'Reference', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

    </div>

    <!--
    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_type_value_content[' . $product_option_type_value->id . ']', $product_option_type_value->content, ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>
    -->

    <div class="form-group text-right">

        {!! Form::hidden('product_option_type_value_active[' . $product_option_type_value->id . ']', 0) !!}

        {!! Form::checkbox('product_option_type_value_active[' . $product_option_type_value->id . ']', 1, $product_option_type_value->active, ['class' => 'active toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

    </div>

</div>
