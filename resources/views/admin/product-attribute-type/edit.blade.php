{!! Form::open(['route' => $product_attribute_type->exists ? ['admin.product-attribute-type.update', $product_attribute_type->id] : ['admin.product-attribute-type.store'], 'method' => ($product_attribute_type->exists ? 'put' : 'post'), 'class' => 'product-attribute-type-update ajax-form', 'data-load' => '.product-attribute-type-list']) !!}

    {!! Form::hidden('id', $product_attribute_type->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $product_attribute_type->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($product_attribute_type->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $product_attribute_type->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($product_attribute_type->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', $product_attribute_type->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group float-end">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $product_attribute_type->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('highlight', 0) !!}
                {!! Form::checkbox('highlight', 1, $product_attribute_type->highlight, ['title' => 'Highlight', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Highlight', 'data-off' => 'Highlight', 'autocomplete' => 'off']) !!}
            </label>
        </div>

    </div>
    <div class="modal-footer">

        <div class="post-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($product_attribute_type->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}