{{-- How an order is getting on, for its customer. Needs $order --}}
<p>{{ ($order->ordered_at ?: $order->created_at)->format('d/m/Y H:i') }}. <strong>{{ $order->status }}</strong></p>

@switch($order->status)

    @case('Awaiting payment')
        <p class="alert alert-info">We are confirming your payment. We will email {{ $order->email }} once it has arrived.</p>
        @break

    @case('Processing payment')
        <p class="alert alert-info">We have your order, and your payment is on its way to us. We will email {{ $order->email }} once it has arrived.</p>
        @break

    @case('Paid')
        <p class="alert alert-success">Thank you for your order. We have emailed the details to {{ $order->email }}.</p>
        @break

    @case('Shipped')
        <p class="alert alert-success">Your order was sent on {{ $order->shipped_at->format('d/m/Y') }}.</p>
        @break

    @case('Refunded')
        <p class="alert alert-info">This order was refunded, and {{ $order->display($order->refunded) }} returned to you.</p>
        @break

    @case('Cancelled')
        <p class="alert alert-warning">This order was cancelled{{ $order->refunded > 0 ? ', and ' . $order->display($order->refunded) . ' returned to you' : ($order->charged_at ? '' : ', and you were not charged') }}.</p>
        @break

@endswitch
