{{-- What is being bought, with the button to pay. Needs $basket, $totals and $available --}}
<div class="card">

    <div class="card-header"><h2 class="h5 mb-0">Your order</h2></div>

    <div class="card-body">

        <ul class="list-unstyled">

            @foreach($basket->items as $item)

                <li class="d-flex justify-content-between">
                    <span>{{ $item->quantity }} x {{ $item->name }}</span>
                    <span class="ms-2">{{ Prices::display($item->price * $item->quantity) }}</span>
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
