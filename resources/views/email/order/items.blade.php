{{-- What an order was for, shared by its emails. Needs $order --}}
<x-mail::table>
| Item | Quantity | Total |
| :--- | :------: | ----: |
@foreach($order->items as $item)
| {{ $order->plain($item->name) }} | {{ $item->quantity }} | {{ $order->display($item->cost * $item->quantity) }} |
@endforeach
@if($order->discount > 0)
| Discount | | -{{ $order->display($order->discount) }} |
@endif
@if($order->delivery_method)
| {{ $order->plain($order->delivery_method) }} | | {{ $order->display($order->delivery) }} |
@endif
| **Total** | | **{{ $order->display($order->cost) }}** |
@if($order->vat > 0)
| Including VAT of | | {{ $order->display($order->vat) }} |
@endif
</x-mail::table>

@if($order->delivery_address)
**Delivering to**<br>
{{ $order->plain($order->name) }}<br>
@foreach($order->addressLines($order->delivery_address) as $line)
{{ $order->plain($line) }}<br>
@endforeach
@endif

@foreach($order->customerParameters() as $name => $value)

**{{ $order->plain($name) }}**<br>
{{ $order->plain($value) }}
@endforeach
