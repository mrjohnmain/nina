<x-mail::message>
# Thank you, {{ $order->plain($order->name) }}

We have received your payment for order {{ $order->reference }}, and will let you know when it is sent.

@include('nina::email.order.items')

<x-mail::button :url="$order->url">
View Order
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
