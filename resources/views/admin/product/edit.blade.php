{!! Form::model($product, ['route' => ['admin.product.update', $product->id], 'method' => 'put', 'class' => 'product-update ajax-form', 'data-load' => '.product-list']) !!}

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

                        {!! Form::text('name', $product->name, ['placeholder' => 'Name', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::textarea('content', $product->content, ['rows' => 1, 'cols' => null, 'placeholder' => 'Content', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::select('vat_rate_id', \App\VatRate::orderBy('name', 'asc')->pluck('name', 'id'), $product->vat_rate_id, ['placeholder' => 'VAT Rate', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">
                        <label>
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, $product->active, ['title' => 'Active']) !!}
                            Active
                        </label>
                    </div>

                </div>

                <div class="tab-pane fade" id="product-attributes" role="tabpanel" aria-labelledby="product-attribute-tab">

                    <div class="container">

                        <div class="product-attribute-list">

                            @foreach($product->attributes as $index => $attribute)

                                @include('admin.product.attribute.edit', ['attribute' => $attribute, 'index' => $index])

                            @endforeach

                        </div>

                        <div class="float-right margin-top">

                            <button class="btn btn-secondary btn-sm product-attribute-add" data-url="{{ route('admin.product.attribute.create', $product->id) }}">Add New Attribute</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-options" role="tabpanel" aria-labelledby="product-option-tab">

                    <div class="container">

                        <div class="product-option-list">

                            @foreach($product->options as $index => $option)

                                @include('admin.product.option.edit', ['option' => $option, 'index' => $index])

                            @endforeach

                        </div>

                        <div class="float-right margin-top">

                            <button class="btn btn-secondary btn-sm product-option-add" data-url="{{ route('admin.product.option.create', $product->id) }}">Add New Option</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-images" role="tabpanel" aria-labelledby="product-image-tab">

                    <div class="image-list">

                        @foreach($product->images->chunk(4) as $chunk)

                            <div class="row">

                                @foreach($chunk as $image)

                                    <div class="col-sm-3">

                                        {!! Html::image(route('product.image.thumbnail', $product->id), 'Thumbnail', ['class' => 'product-thumbnail']) !!}

                                    </div>

                                @endforeach

                            </div>

                        @endforeach

                    </div>

                    <div class="dropzone">
                        <label>Upload</label>
                        <div class="file-input" href="{{ route('admin.product.image.store', $product->id) }}" data-id="{{ $product->id }}">Drop files here or click to browse</div>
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