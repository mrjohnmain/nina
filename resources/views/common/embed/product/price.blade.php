{{-- What a product costs, or the least it can. Nothing is shown for one that is not for sale --}}
@if(\MrJohnMain\Nina\Library\Component::use('commerce'))

    {? [$least, $most] = $product->priceRange($groups ?? null) ?}

    @if($least > 0)
        <p class="h4 product-price">@if($least < $most)<span class="product-price-from">From </span>@endif<span class="product-price-amount">{{ Prices::display($least) }}</span></p>
    @endif

@endif
