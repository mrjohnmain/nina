{{-- One line of the basket. Needs $item --}}
<li class="row align-items-center border-bottom py-3 basket-item">

    <div class="col-12 col-sm-5">

        @if($item->product?->is_visible)
            <a href="{{ route('product.show', $item->product->reference) }}">{{ $item->product->name }}</a>
        @else
            {{ $item->product?->name ?? $item->name }}
        @endif

        @foreach($item->options->sortBy('name') as $option)
            <div class="small basket-item-option">{{ $option->name }}</div>
        @endforeach

        <div class="text-muted small">{{ Prices::display($item->price) }} each</div>

        @if($item->problem)
            <div class="text-danger small" role="alert">{{ $item->problem }}</div>
        @endif

    </div>

    <div class="col-8 col-sm-4">

        {!! Form::open(['route' => ['basket.item.update', $item->id], 'method' => 'PUT', 'class' => 'd-flex basket-quantity']) !!}
            <label class="visually-hidden" for="quantity-{{ $item->id }}">Quantity of {{ $item->name }}</label>
            <input type="number" id="quantity-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ config('nina.commerce.max-quantity') }}" class="form-control form-control-sm me-2" autocomplete="off" required>
            <button type="submit" class="btn btn-sm btn-secondary">Update</button>
        {!! Form::close() !!}

    </div>

    <div class="col-4 col-sm-3 text-end">

        <div>{{ Prices::display($item->price * $item->quantity) }}</div>

        {!! Form::open(['route' => ['basket.item.destroy', $item->id], 'method' => 'DELETE']) !!}
            <button type="submit" class="btn btn-sm btn-link p-0" aria-label="Remove {{ $item->name }}">Remove</button>
        {!! Form::close() !!}

    </div>

</li>
