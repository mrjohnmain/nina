<div class="product-option">

    <div class="row">

        <div class="col-sm-10 form-group">

            {!! Form::text('product_attribute_name_' . $index, $product_attribute->name, ['placeholder' => 'Name', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-2 form-group">
            <label>
                {!! Form::hidden('product_attribute_active_' . $index, 0) !!}
                {!! Form::checkbox('product_attribute_active_' . $index, 1, $product_attribute->active, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_attribute_content_' . $index, $product_attribute->content, ['placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

</div>
