<div class="card record-container">
    <div class="card-header">
        <h3 class="mb-0 clickable">
            {!! link_to_route('product.category.index', $product->name, [$product->path], ['title' => $product->name]) !!}
        </h3>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-sm-2 thumbnail-container">

                <a href="{{ $product->category_url }}" title="{{ $product->name }}">
                    {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}
                </a>

            </div>

            <div class="col-sm-10">
        
                <div class="content-container">

                    {!! $product->abstract_parsed !!}

                </div>

                @if($product->highlightedAttributes()->count())

                    @include('nina::common.embed.product.attribute', ['attributes' => $product->highlightedAttributes])

                @endif

            </div>
        </div>
    </div>
</div>