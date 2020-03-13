<div class="product-option">

    <div class="row">

        <div class="col-sm-5 form-group">

            {!! Form::text('product_option_name_' . $index, $product_option->name, ['placeholder' => 'Name', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-5 form-group">

            {!! Form::text('product_option_cost_' . $index, $product_option->cost, ['placeholder' => 'Cost', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-2 form-group">
            <label>
                {!! Form::hidden('product_option_active_' . $index, 0) !!}
                {!! Form::checkbox('product_option_active_' . $index, 1, $product_option->active, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_content_' . $index, $product_option->content, ['placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

</div>
