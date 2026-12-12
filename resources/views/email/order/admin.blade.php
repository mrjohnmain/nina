<x-mail::message>
# You have a new order

Hi {{ $order->plain($admin->name) }}, {{ $order->plain($order->name) }} ({{ $order->plain($order->email) }}) has placed and paid for order {{ $order->reference }}.

@include('nina::email.order.items')

<x-mail::button :url="route('admin.order.show', $order->id)">
View Order
</x-mail::button>

You have received this email as you are a designated administrator on {{ config('app.name') }}
</x-mail::message>
