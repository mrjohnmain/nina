<div class="product-option-type-value reference-source-container">

    {!! Form::hidden('product_option_type_value_id[]', $product_option_type_value->id) !!}

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::text('product_option_type_value_name[' . $product_option_type_value->id . ']', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::text('product_option_type_value_reference[' . $product_option_type_value->id . ']', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

    </div>

    <!--
    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_type_value_content[' . $product_option_type_value->id . ']', '', ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>
    -->

    <div class="form-group text-right">

        {!! Form::hidden('product_option_type_value_active[' . $product_option_type_value->id . ']', 0) !!}

        {!! Form::checkbox('product_option_type_value_active[' . $product_option_type_value->id . ']', 1, false, ['class' => 'active toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

    </div>

</div>
