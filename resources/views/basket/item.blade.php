{{-- One line of the basket. Needs $item --}}
{? $product = $item->product?->is_visible ? $item->product : null ?}
{? $image = $product?->image ?}

<li class="row g-3 align-items-center border-bottom py-3 basket-item">

    <div class="col-3 col-sm-2">

        @if($image)
            <img class="img-fluid rounded basket-item-image" src="{{ route('product.image.crop', [$product->id, $image->id, 160, 120]) }}" alt="" width="160" height="120" loading="lazy">
        @endif

    </div>

    <div class="col-9 col-sm-4 basket-item-details">

        @if($product)
            <a class="basket-item-name" href="{{ route('product.show', $product->reference) }}">{{ $product->name }}</a>
        @else
            <span class="basket-item-name">{{ $item->product?->name ?? $item->name }}</span>
        @endif

        @foreach($item->options->sortBy('name') as $option)
            <div class="small basket-item-option">{{ $option->name }}</div>
        @endforeach

        <div class="text-muted small basket-item-price">{{ Prices::display($item->price) }} each</div>

        @if($item->problem)
            <div class="text-danger small" role="alert">{{ $item->problem }}</div>
        @endif

    </div>

    <div class="col-5 offset-3 offset-sm-0 col-sm-3">

        {{-- The last one, such as a second-hand bike, can only be removed --}}
        @if($item->quantity === 1 && $item->options->isEmpty() && $item->product?->stockFor() === 1)
            <span class="visually-hidden">Quantity</span> <span class="basket-item-quantity">1</span>
        @else
            {!! Form::open(['route' => ['basket.item.update', $item->id], 'method' => 'PUT', 'class' => 'd-flex basket-quantity']) !!}
                <label class="visually-hidden" for="quantity-{{ $item->id }}">Quantity of {{ $item->name }}</label>
                <input type="number" id="quantity-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ config('nina.commerce.max-quantity') }}" class="form-control form-control-sm me-2" autocomplete="off" required>
                <button type="submit" class="btn btn-sm btn-outline-secondary">Update</button>
            {!! Form::close() !!}
        @endif

    </div>

    <div class="col-4 col-sm-3 text-end">

        <div class="basket-item-total">{{ Prices::display($item->price * $item->quantity) }}</div>

        {!! Form::open(['route' => ['basket.item.destroy', $item->id], 'method' => 'DELETE']) !!}
            <button type="submit" class="btn btn-sm btn-link p-0 basket-item-remove" aria-label="Remove {{ $item->name }}">Remove</button>
        {!! Form::close() !!}

    </div>

</li>
