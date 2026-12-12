<x-mail::message>
# Your order is on its way

Hi {{ $order->plain($order->name) }}, we have sent your order {{ $order->reference }}.

@include('nina::email.order.items')

<x-mail::button :url="$order->url">
View Order
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
