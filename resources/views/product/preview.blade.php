<div class="card record-container product-container">
    <div class="card-header">
        <h4 class="mb-0 clickable">
            {!! link_to_route('product.category.index', $product->name, [$product->path], ['title' => $product->name]) !!}
        </h4>
    </div>

    <div class="card-body">

        <div class="row">
            <div class="col-sm-3">

                {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}

            </div>

            <div class="col-sm-9">

                <div class="content">{!! $product->content_parsed !!}</div>

                @if($product->highlightedAttributes()->count())

                    <ul class="list-unstyled attributes">

                        @foreach($product->highlightedAttributes as $attribute)

                            @if($attribute->attributeType)

                                <li><span class="attribute-name">{{ $attribute->attributeType->name }}:</span> <span type="attribute-value">{{ $attribute->content }}</span></li>

                            @endif

                        @endforeach

                    </ul>

                @endif

            </div>
        </div>
    </div>

</div>
