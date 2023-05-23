@if($product->activeAttributes()->count())

    <div class="collatoral-attribute-container product-attribute-container">

        <ul>

            @foreach($product->activeAttributes as $attribute)

                <li>

                    <label class="name">{{ $attribute->attributeType->name }}</label> {{ $attribute->content }}

                </li>

            @endforeach

        </ul>

    </div>

@endif