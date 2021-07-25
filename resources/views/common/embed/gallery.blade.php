<div class="card record-container">
    <div class="card-header">
        <h3 class="mb-0 clickable">
            {!! link_to_route('product.category.index', $product->name, [$product->path], ['title' => $product->name]) !!}
        </h3>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-md-2 col-sm-12 thumbnail-container">

                <a href="{{ $product->category_url }}" title="{{ $product->name }}">
                    {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}
                </a>

            </div>

        </div>
    </div>
</div>