<x-mail::message>
# Thank you, {{ $order->plain($order->name) }}

We have your order {{ $order->reference }}. Your payment can take a few days to reach us, and we will email you again when it does.

@include('nina::email.order.items')

<x-mail::button :url="$order->url">
View Order
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
