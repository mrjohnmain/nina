{{-- What the site's nina.json adds to an order, for its customer. Needs $order --}}
@foreach($order->customerParameters() as $name => $value)
    <h2 class="h6">{{ $name }}</h2>
    <p>{!! nl2br(e($value)) !!}</p>
@endforeach
