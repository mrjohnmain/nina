@if($product->visibleRelated()->count())

    <div class="product-related-container">

        <ul>

            @foreach($product->visibleRelated() as $related)

                <li>

                    {!! link_to($related->category_url, $related->name, ['title' => $related->name]) !!}

                </li>

            @endforeach

        </ul>

    </div>

@endif