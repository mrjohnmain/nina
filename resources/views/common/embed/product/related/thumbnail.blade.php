@if($product->visibleRelated()->count())

    <div class="product-related-container">

        <h4>Related Products</h4>

        <ul>

            @foreach($product->visibleRelated() as $related)

                <li>

                    <a href="{{ $related->category_url }}" title="{{ $related->name }}">
                        {!! Html::image(route('product.thumbnail', $related->id), $related->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}
                    </a>

                    <h6>{!! link_to($related->category_url, $related->name, ['title' => $related->name]) !!}</h6>

                    @include('nina::common.embed.product.price', ['product' => $related, 'groups' => null])

                </li>

            @endforeach

        </ul>

    </div>

@endif