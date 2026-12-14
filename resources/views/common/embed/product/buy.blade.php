@if(\MrJohnMain\Nina\Library\Component::use('commerce'))

    {? $groups = $product->optionGroups() ?}
    {? $combinations = $product->combinationsInStock($groups) ?}
    {? $options_sold_out = $product->optionsSoldOut($groups, $combinations) ?}
    {? $sold_out = $groups->isEmpty() ? $product->stockFor() === 0 : $groups->contains(fn($options) => $options->pluck('id')->diff($options_sold_out)->isEmpty()) ?}

    @if($product->priceRange($groups)[0] > 0)

        {{-- The script adds up the chosen options the same way as Product::priceFor() --}}
        <div class="product-buy-container mb-3" data-cost="{{ (float) $product->cost }}" data-multiplier="{{ \MrJohnMain\Nina\Library\OrderTotals::withVat(Prices::currency()->rate, $product->vat_percentage) }}" data-symbol="{{ Prices::currency()->symbol }}" data-decimals="{{ \MrJohnMain\Nina\Localisation\Currency::decimals(Prices::currency()) }}" @if($combinations) data-combinations="{{ $combinations->toJson() }}" @endif>

            @include('nina::common.embed.product.price')

            @if($sold_out)

                <p class="product-sold-out">Sold out</p>

            @else

                {!! Form::open(['route' => 'basket.item.store', 'method' => 'POST', 'class' => 'product-buy']) !!}

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @foreach($groups as $type => $options)

                        @include('nina::common.embed.product.option.select')

                    @endforeach

                    {{-- Nobody is asked how many of the last one, such as a second-hand bike --}}
                    @if($groups->isEmpty() && $product->stockFor() === 1)
                        <input type="hidden" name="quantity" value="1">
                    @else
                        <div class="mb-2">
                            <label for="buy-quantity-{{ $product->id }}" class="form-label">Quantity</label>
                            <input type="number" id="buy-quantity-{{ $product->id }}" name="quantity" value="1" min="1" max="{{ config('nina.commerce.max-quantity') }}" class="form-control" required>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary">Add to basket</button>

                {!! Form::close() !!}

            @endif

        </div>

    @endif

@endif
