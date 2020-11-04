@if($product->activeOptions()->count())

    <div class="product-option-container">

        <ul>

            @foreach($product->activeOptions as $option)

                <li>

                    <label class="name">{{ $option->optionType->name }}</label> {{ $attribute->value->name }}

                </li>

            @endforeach

        </ul>

    </div>

@endif