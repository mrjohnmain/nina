@if($product->activeOptionTypes()->count())

    <div class="product-option-type-container">

        @foreach($product->activeOptionTypes as $option_type)

            <h4>{{ $option_type->name }}</h4>

            <div class="product-option-container">

                {!! Form::select('product_option_id', $option_type->activeValuesForProduct($product)->pluck('id', 'name'), ['product-option-id']) !!}

            </div>

        @endforeach

    </div>

@endif