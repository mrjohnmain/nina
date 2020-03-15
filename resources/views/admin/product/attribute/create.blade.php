<div class="product-attribute">

    <div class="row">

        <div class="col-sm-8 form-group">

            {!! Form::select('product_attribute_type_id_' . $index, \App\ProductAttributeType::active()->ordered()->get()->pluck('name', 'id'), '', ['placeholder' => 'Type', 'class' => 'form-control']) !!}

        </div>

        <div class="col-sm-3 form-group centered">
            <label>
                {!! Form::hidden('product_attribute_active_' . $index, 0) !!}
                {!! Form::checkbox('product_attribute_active_' . $index, 1, false, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

        <div class="col-sm-1 form-group">

            <button class="btn btn-secondary btn-xs product-attribute-remove" data-index="{{ $index }}">x</button>

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12 form-group">

            {!! Form::textarea('product_attribute_content_' . $index, '', ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

    </div>

</div>
