{!! Form::open(['route' => $product_option_type->exists ? ['admin.product-option-type.update', $product_option_type->id] : ['admin.product-option-type.store'], 'method' => ($product_option_type->exists ? 'put' : 'post'), 'class' => 'product-option-type-update ajax-form', 'data-load' => '.product-option-type-list']) !!}

    {!! Form::hidden('id', $product_option_type->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#product-option-type-details" id="product-option-type-detail-tab" data-bs-toggle="tab" aria-controls="product-option-type-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-option-type-values" id="product-option-type-values-tab" data-bs-toggle="tab" aria-controls="product-option-type-values" aria-selected="true">Values</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="product-option-type-details" role="tabpanel" aria-labelledby="product-option-type-detail-tab">

                    <div class="form-group">

                        <label>Name</label>

                        {!! Form::text('name', $product_option_type->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($product_option_type->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Reference</label>

                        {!! Form::text('reference', $product_option_type->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($product_option_type->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Content</label>

                        {!! Form::textarea('content', $product_option_type->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group float-end">
                        <label>
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, $product_option_type->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                    <div class="form-group">
                        <label>
                            {!! Form::hidden('highlight', 0) !!}
                            {!! Form::checkbox('highlight', 1, $product_option_type->highlight, ['title' => 'Highlight', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '110', 'data-height' => '20', 'data-on' => 'Highlight', 'data-off' => 'Highlight', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                </div>

                <div class="tab-pane fade" id="product-option-type-values" role="tabpanel" aria-labelledby="product-option-type-values-tab">

                    <div class="product-option-type-value-container">

                        <div class="product-option-type-value-list">

                            @foreach($product_option_type->values as $product_option_type_value)

                                @include('nina::admin.product-option-type.value.edit', ['product_option_type_value' => $product_option_type_value])

                            @endforeach

                        </div>

                        <div class="float-end mt-3">

                            <button class="btn btn-secondary btn-sm product-option-type-value-add" data-url="{{ route('admin.product-option-type-value.create') }}">Add New Value</button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="post-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($product_option_type->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}