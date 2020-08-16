<div class="product-option-container">

    <ul>

        @foreach($options as $option)

            <li>

                <label class="name">{{ $option->optionType->name }}</label> {{ $attribute->value->name }}

            </li>

        @endforeach

    </ul>

</div>