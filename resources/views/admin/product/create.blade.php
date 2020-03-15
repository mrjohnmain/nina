{!! Form::open(['route' => ['admin.product.store'], 'method' => 'post', 'class' => 'product-update ajax-form', 'data-load' => '.product-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#product-details" id="product-detail-tab" data-toggle="tab" aria-controls="product-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#product-attributes" id="product-attribute-tab" data-toggle="tab" aria-controls="product-attributes" aria-selected="true">Attributes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#product-options" id="product-option-tab" data-toggle="tab" aria-controls="product-options" aria-selected="true">Options</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#product-images" id="product-image-tab" data-toggle="tab" aria-controls="product-images" aria-selected="true">Images</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="product-details" role="tabpanel" aria-labelledby="product-detail-tab">

                    <div class="form-group">

                        {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::textarea('content', '', ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::select('vat_rate_id', \App\VatRate::orderBy('name', 'asc')->pluck('name', 'id'), '', ['placeholder' => 'VAT Rate', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">
                        <label>
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, false, ['title' => 'Active']) !!}
                            Active
                        </label>
                    </div>

                </div>

                <div class="tab-pane fade" id="product-attributes" role="tabpanel" aria-labelledby="product-attribute-tab">

                    <div class="container">

                        <div class="product-attribute-list">

                            @include('admin.product.attribute.create', ['index' => 0])

                        </div>

                        <div class="float-right margin-top">

                            <button class="btn btn-secondary btn-sm product-attribute-add" data-url="{{ route('admin.product.attribute.create', $product->id) }}">Add New Attribute</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-options" role="tabpanel" aria-labelledby="product-option-tab">

                    <div class="container">

                        <div class="product-option-list">

                            @include('admin.product.option.create', ['index' => 0])

                        </div>

                        <div class="float-right margin-top">

                            <button class="btn btn-secondary btn-sm product-option-add" data-url="{{ route('admin.product.option.create', $product->id) }}">Add New Option</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-images" role="tabpanel" aria-labelledby="product-image-tab">

                    <div class="image-list">

                    </div>

                    <div class="dropzone">
                        <div class="file-input" data-url="{{ route('admin.product.image.store', $product->id) }}" data-id="{{ $product->id }}" data-existing="{{ route('admin.product.image.index', $product->id) }}"></div>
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