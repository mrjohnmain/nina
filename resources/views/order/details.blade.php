{{-- What an order was for, shared by the customer's and the admin area's pages. Needs $order --}}
<div class="table-responsive">
    <table class="table order-items">
        <thead>
            <tr>
                <th scope="col">Item</th>
                <th scope="col" class="text-end">Price</th>
                <th scope="col" class="text-end">Quantity</th>
                <th scope="col" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="text-end">{{ $order->display($item->cost) }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">{{ $order->display($item->cost * $item->quantity) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            @if($order->discount > 0)
                <tr>
                    <th scope="row" colspan="3" class="text-end">Discount{{ $order->voucher ? ' (' . $order->voucher->reference . ')' : '' }}</th>
                    <td class="text-end">-{{ $order->display($order->discount) }}</td>
                </tr>
            @endif
            @if($order->delivery_method)
                <tr>
                    <th scope="row" colspan="3" class="text-end">{{ $order->delivery_method }}</th>
                    <td class="text-end">{{ $order->display($order->delivery) }}</td>
                </tr>
            @endif
            <tr>
                <th scope="row" colspan="3" class="text-end">Total</th>
                <td class="text-end"><strong>{{ $order->display($order->cost) }}</strong></td>
            </tr>
            @if($order->vat > 0)
                <tr>
                    <td colspan="3" class="text-end text-muted">Including VAT of</td>
                    <td class="text-end text-muted">{{ $order->display($order->vat) }}</td>
                </tr>
            @endif
            @if($order->refunded > 0)
                <tr>
                    <th scope="row" colspan="3" class="text-end">Refunded</th>
                    <td class="text-end">{{ $order->display($order->refunded) }}</td>
                </tr>
            @endif
        </tfoot>
    </table>
</div>
