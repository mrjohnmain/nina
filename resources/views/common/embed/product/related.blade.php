<div class="product-attribute-container">

    <ul>

        @foreach($attributes as $attribute)

            <li>

                <label class="name">{{ $attribute->attributeType->name }}</label> {{ $attribute->content }}

            </li>

        @endforeach

    </ul>

</div>