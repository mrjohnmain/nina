{!! Form::open(['route' => $product->exists ? ['admin.product.update', $product->id] : ['admin.product.store'], 'method' => ($product->exists ? 'put' : 'post'), 'class' => 'product-update ajax-form']) !!}

    {!! Form::hidden('id', $product->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $product->identifier, ['class' => 'identifier']) !!}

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
                    <a class="nav-link active" data-bs-target="#product-details" id="product-detail-tab" data-bs-toggle="tab" aria-controls="product-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-content" id="product-content-tab" data-bs-toggle="tab" aria-controls="product-content" aria-selected="true">Content</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-attributes" id="product-attribute-tab" data-bs-toggle="tab" aria-controls="product-attributes" aria-selected="true">Attributes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-options" id="product-option-tab" data-bs-toggle="tab" aria-controls="product-options" aria-selected="true">Options</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-related" id="product-related-tab" data-bs-toggle="tab" aria-controls="product-related" aria-selected="true">Related</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-images" id="product-image-tab" data-bs-toggle="tab" aria-controls="product-images" aria-selected="true">Images</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#product-files" id="product-file-tab" data-bs-toggle="tab" aria-controls="product-files" aria-selected="true">Files</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="product-details" role="tabpanel" aria-labelledby="product-detail-tab">

                    <div class="form-group">

                        <label>Name</label>

                        {!! Form::text('name', $product->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($product->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Reference</label>

                        {!! Form::text('reference', $product->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($product->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Publish Date</label>

                        <div class="input-group date datepicker">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                            </div>
                            {!! Form::text('published_at', $product->published_at ? $product->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control', 'required' => 'required']) !!}
                        </div>

                    </div>

                    <hr />

                    <div class="form-group category-container">

                        <label>Categories</label>

                        <div class="category-list">

                            @if($product->categories()->count())

                                @foreach($product->categories as $category)

                                    @include('nina::admin.category.select', ['category' => $category, 'type' => 'product'])

                                @endforeach

                            @else

                                @include('nina::admin.category.select', ['category' => null, 'type' => 'product'])

                            @endif

                        </div>

                        <div class="text-end mb-3">

                            <button class="btn btn-secondary btn-sm category-add" type="button" data-url="{{ route('admin.category.select', 'product') }}">Add New Category</button>

                        </div>

                    </div>

                    <hr />

                    <div class="form-group tag-container">

                        <label>Tags</label>

                        <div class="tag-list">

                            @if($product->tags()->count())

                                @foreach($product->tags as $tag)

                                    @include('nina::admin.tag.edit', ['tag' => $tag])

                                @endforeach

                            @else

                                @include('nina::admin.tag.edit', ['tag' => null])

                            @endif

                        </div>

                        <div class="text-end mb-3">

                            <button class="btn btn-secondary btn-sm tag-add" type="button" data-url="{{ route('admin.tag.edit') }}">Add New Tag</button>

                        </div>

                    </div>

                    @include('nina::common.parameter', ['record' => $product])

                    @if(\MrJohnMain\Nina\Library\Component::use('purchase'))

                        <hr />

                        <label>Purchase URLs</label>

                        <div class="purchase-url-container">

                            <div class="purchase-url-list">

                                @foreach($product->purchaseUrls as $purchase_url)

                                    @include('nina::admin.purchase-url.edit', ['purchase_url' => $purchase_url])

                                @endforeach

                            </div>

                            <div class="text-end mb-3">

                                <button class="btn btn-secondary btn-sm purchase-url-add" data-url="{{ route('admin.purchase-url.create', $product->identifier) }}">Add New Purchase URL</button>

                            </div>

                        </div>

                    @endif

                    @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                        <hr />

                        {? $shops = \MrJohnMain\Nina\Models\Shop::orderBy('name')->pluck('name', 'id') ?}

                        @if($shops->isNotEmpty())

                            <div class="form-group">
                                <label>Shop</label>
                                {!! Form::select('shop_id', $shops, $product->shop_id, ['placeholder' => 'None', 'class' => 'form-control form-select']) !!}
                            </div>

                        @endif

                        <div class="row">

                            <div class="col-sm-4 form-group">
                                <label>Quantity</label>
                                {!! $product->exists ? Form::hidden('quantity_was', $product->quantity) : '' !!}
                                {!! Form::number('quantity', $product->quantity ?? 0, ['min' => 0, 'class' => 'form-control', 'required' => 'required']) !!}

                            </div>

                            <div class="col-sm-4 form-group currency">
                                <label>Cost</label>
                                <div>
                                    {!! Form::number('cost', $product->cost ?? 0, ['class' => 'form-control', 'required' => 'required', 'step' => '0.01', 'min' => 0]) !!}
                                    <div class="symbol">{{ \MrJohnMain\Nina\Localisation\Currency::symbol() }}</div>
                                </div>
                            </div>

                            <div class="col-sm-4 form-group">
                                <label>VAT Rate</label>
                                <div>
                                    {!! Form::select('vat_rate_id', \MrJohnMain\Nina\Models\VatRate::orderBy('name', 'asc')->pluck('name', 'id'), $product->vat_rate_id, ['class' => 'form-control', 'required' => 'required']) !!}
                                </div>
                            </div>

                        </div>

                    @endif

                    <div class="row">

                        <div class="form-group col-sm-4">
                            {!! Form::hidden('featured', 0) !!}

                            <div class="form-check form-switch">
{!! Form::checkbox('featured', 1, $product->featured, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Featured']) !!}
<label class="form-check-label ms-2">Featured</label>
</div>

                        </div>

                        <div class="form-group col-sm-4 center">
                            {!! Form::hidden('registered', 0) !!}

                            <div class="form-check form-switch">
{!! Form::checkbox('registered', 1, $product->registered, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered']) !!}
<label class="form-check-label ms-2">Registered</label>
</div>

                        </div>

                        <div class="form-group col-sm-4 right">
                            {!! Form::hidden('active', 0) !!}

                            <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $product->active, ['class' => 'form-check-input active toggle-switch', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-content" role="tabpanel" aria-labelledby="product-content-tab">

                    <div class="form-group">

                        <label>Abstract</label>

                        {!! Form::textarea('abstract', $product->abstract, ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group">

                        <label>Content</label>

                        {!! Form::textarea('content', $product->content, ['placeholder' => 'Content', 'class' => 'form-control editor-image', 'data-url' => route('admin.product.image.media', $product->identifier)]) !!}

                    </div>

                </div>

                <div class="tab-pane fade" id="product-attributes" role="tabpanel" aria-labelledby="product-attribute-tab">

                    <div class="attribute-container">

                        <div class="product-attribute-list">

                            @foreach($product->attributes as $product_attribute)

                                @include('nina::admin.product.attribute.edit', ['product_attribute' => $product_attribute])

                            @endforeach

                        </div>

                        <div class="float-end mt-3">

                            <button class="btn btn-secondary btn-sm product-attribute-add" data-url="{{ route('admin.product.attribute.create', $product->identifier) }}">Add New Attribute</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-options" role="tabpanel" aria-labelledby="product-option-tab">

                    <div class="option-container">

                        <div class="product-option-list">

                            @foreach($product->options as $product_option)

                                @include('nina::admin.product.option.edit', ['product_option' => $product_option])

                            @endforeach

                        </div>

                        <div class="float-end mt-3">

                            <button class="btn btn-secondary btn-sm product-option-add" data-url="{{ route('admin.product.option.create', $product->identifier) }}">Add New Option</button>

                        </div>

                    </div>

                    @includeWhen(\MrJohnMain\Nina\Library\Component::use('commerce'), 'nina::admin.product.combination')

                </div>

                <div class="tab-pane fade" id="product-related" role="tabpanel" aria-labelledby="product-related-tab">

                    <div class="form-group related-product-container">

                        <div class="related-product-list">

                            @if($product->related()->count())

                                @foreach($product->related as $related_product)

                                    @include('nina::admin.product.select', ['related_product' => $related_product])

                                @endforeach

                            @else

                                @include('nina::admin.product.select', ['related_product' => null])

                            @endif

                        </div>

                        <div class="text-end mb-3">

                            <button class="btn btn-secondary btn-sm related-product-add" data-url="{{ route('admin.product.select') }}">Add Related Product</button>

                        </div>

                    </div>

                </div>

                <div class="tab-pane fade" id="product-images" role="tabpanel" aria-labelledby="product-image-tab">

                    <div class="dropzone">
                        <div class="file-input file-input-image" data-url="{{ route('admin.product.image.store', $product->identifier) }}" data-type="product" data-id="{{ $product->identifier }}" data-existing="{{ $product->exists ? route('admin.product.image.index', $product->id) : '' }}"></div>
                    </div>

                </div>

                <div class="tab-pane fade" id="product-files" role="tabpanel" aria-labelledby="product-file-tab">

                    <div class="dropzone">
                        <div class="file-input file-input-file" data-url="{{ route('admin.product.file.store', $product->identifier) }}" data-type="product" data-id="{{ $product->identifier }}" data-existing="{{ $product->exits ? route('admin.product.file.index', $product->id) : '' }}"></div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($product->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}