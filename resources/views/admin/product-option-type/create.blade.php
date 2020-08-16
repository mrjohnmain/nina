{!! Form::open(['route' => ['admin.product-option-type.store'], 'method' => 'post', 'class' => 'product-option-type-update ajax-form', 'data-load' => '.product-option-type-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#product-option-type-details" id="product-option-type-detail-tab" data-toggle="tab" aria-controls="product-option-type-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#product-option-type-values" id="product-option-type-values-tab" data-toggle="tab" aria-controls="product-option-type-values" aria-selected="true">Values</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="product-option-type-details" role="tabpanel" aria-labelledby="product-option-type-detail-tab">

                    <div class="form-group">

                        {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group float-right">
                        <label>
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                    <div class="form-group">
                        <label>
                            {!! Form::hidden('highlight', 0) !!}
                            {!! Form::checkbox('highlight', 1, false, ['title' => 'Highlight', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Highlight', 'data-off' => 'Highlight', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                </div>

                <div class="tab-pane fade" id="product-option-type-values" role="tabpanel" aria-labelledby="product-option-type-values-tab">

                    <div class="product-option-type-value-container">

                        <div class="product-option-type-value-list">

                        </div>

                        <div class="float-right margin-top">

                            <button class="btn btn-secondary btn-sm product-option-type-value-add" data-url="{{ route('admin.product-option-type-value.create') }}">Add New Value</button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}