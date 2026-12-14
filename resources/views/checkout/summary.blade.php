{{-- What is being bought, with the button to pay. Needs $basket, $totals and $available --}}
<div class="card">

    <div class="card-header"><h2 class="h5 mb-0">Your order</h2></div>

    <div class="card-body">

        <ul class="list-unstyled checkout-summary-items">

            @foreach($basket->items as $item)

                {? $product = $item->product?->is_visible ? $item->product : null ?}
                {? $image = $product?->image ?}

                <li class="d-flex align-items-center gap-3 py-2 checkout-summary-item">

                    @if($image)
                        <img class="rounded checkout-summary-image" src="{{ route('product.image.crop', [$product->id, $image->id, 80, 60]) }}" alt="" width="80" height="60" loading="lazy">
                    @endif

                    <span class="flex-grow-1">
                        <span class="d-block checkout-summary-name">{{ $item->product?->name ?? $item->name }}</span>
                        @foreach($item->options->sortBy('name') as $option)
                            <span class="d-block small text-muted">{{ $option->name }}</span>
                        @endforeach
                        @if($item->quantity > 1)
                            <span class="d-block small text-muted">{{ $item->quantity }} × {{ Prices::display($item->price) }}</span>
                        @endif
                    </span>

                    <span class="checkout-summary-price">{{ Prices::display($item->price * $item->quantity) }}</span>

                </li>

            @endforeach

        </ul>

        @include('nina::checkout.totals')

        @if(!$totals->total)
            <button type="submit" class="btn btn-primary w-100 mt-3 checkout-submit">Place order</button>
        @elseif($available)
            <button type="submit" class="btn btn-primary w-100 mt-3 checkout-submit">Place order and pay</button>
            <p class="text-muted small mt-2 mb-0">You will pay in {{ $totals->currency->code }} on a secure page from Stripe.</p>
        @else
            <p class="alert alert-warning mt-3 mb-0">We cannot take payments just yet.</p>
        @endif

        <p class="mt-2 mb-0"><a href="{{ route('basket.index') }}">Change your basket</a></p>

    </div>

</div>
