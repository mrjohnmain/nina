{{-- Only lists them, for a product that is not being sold here --}}
@if(!\MrJohnMain\Nina\Library\Component::use('commerce') && $product->activeOptions()->count())

    <div class="product-option-container">

        <ul>

            @foreach($product->activeOptions as $option)

                <li>

                    <label class="name">{{ $option->optionType?->name }}</label> {{ $option->value?->name }}

                </li>

            @endforeach

        </ul>

    </div>

@endif
