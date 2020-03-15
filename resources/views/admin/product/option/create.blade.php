<div class="product-option">

    <div class="row">

        <div class="col-sm-5 form-group">

            {!! Form::select('product_option_type_id_' . $index, \App\ProductOptionType::active()->ordered()->get()->pluck('name', 'id'), '', ['placeholder' => 'Type', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-3 form-group currency">
            <div class="symbol">£</div>
            {!! Form::text('product_option_cost_' . $index, '', ['placeholder' => 'Cost', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-3 form-group centered">
            <label>
                {!! Form::hidden('product_option_active_' . $index, 0) !!}
                {!! Form::checkbox('product_option_active_' . $index, 1, false, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

        <div class="col-sm-1 form-group">

            <button class="btn btn-secondary btn-xs product-option-remove" data-index="{{ $index }}">x</button>

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_option_content_' . $index, '', ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

</div>
