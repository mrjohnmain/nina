<x-mail::message>
# Your order has been cancelled

Hi {{ $order->plain($order->name) }}, your order {{ $order->reference }} has been cancelled{{ $order->charged_at ? '.' : ', and you have not been charged.' }}

@if($order->refunded > 0)
{{ $order->display($order->refunded) }} is being returned to you, which can take up to ten days to arrive.
@endif

<x-mail::button :url="$order->url">
View Order
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
