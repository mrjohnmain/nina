<x-mail::message>
# A refund is on its way

Hi {{ $order->plain($order->name) }}, {{ $order->display($amount) }} is being returned to you for order {{ $order->reference }}. It can take up to ten days to arrive.

<x-mail::button :url="$order->url">
View Order
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
