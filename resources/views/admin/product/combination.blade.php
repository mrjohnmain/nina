{{-- How many there are of each combination of options. Needs $product --}}
{? $combinations = $product->exists ? $product->combinationList() : null ?}

<div class="clear pt-3 product-combination-container">

    @if($combinations)

        <hr />

        <div class="form-check form-switch">
            {!! Form::hidden('combination_stock', 0) !!}
            {!! Form::checkbox('combination_stock', 1, $product->combination_stock, ['id' => 'combination-stock', 'class' => 'form-check-input', 'role' => 'switch', 'data-bs-toggle' => 'collapse', 'data-bs-target' => '#product-combinations', 'aria-controls' => 'product-combinations']) !!}
            <label for="combination-stock" class="form-check-label ms-2">Count stock for each combination</label>
        </div>

        <div id="product-combinations" class="collapse {{ $product->combination_stock ? 'show' : '' }}">

            <p class="form-text text-muted">These are used in place of each option's own quantity. Save new options first for their combinations to appear.</p>

            @foreach($combinations as $combination)

                <div class="row mb-2 align-items-center">
                    <label for="combination-{{ $combination['key'] }}" class="col-8 mb-0">{{ $combination['name'] }}</label>
                    <div class="col-4">
                        {!! Form::hidden('product_combination_quantity_was[' . $combination['key'] . ']', $combination['quantity']) !!}
                        {!! Form::number('product_combination_quantity[' . $combination['key'] . ']', $combination['quantity'], ['id' => 'combination-' . $combination['key'], 'class' => 'form-control form-control-sm', 'min' => 0, 'required' => 'required']) !!}
                    </div>
                </div>

            @endforeach

        </div>

    @else

        <p class="form-text text-muted">A product with two or more kinds of option, such as a size and a colour, can count stock for each combination of them, up to {{ \MrJohnMain\Nina\Models\Product::MOST_COMBINATIONS }} combinations. Save its options first.</p>

    @endif

</div>
